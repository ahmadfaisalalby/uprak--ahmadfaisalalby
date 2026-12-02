<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\AbsensiHarian;
use App\Models\AttendanceSetting;
use App\Models\DeskripsiWajah;
use App\Models\Kelas;
use App\Models\SesiAbsensi;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AttendanceScanController extends Controller
{
    public function teacherFaceAttendance(): View
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless($user->role === 'guru' && $user->guru, 403);

        return $this->allClassFaceAttendance($user->guru->kelas()->pluck('kelas.id')->all());
    }

    public function adminFaceAttendance(): View
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless($user->role === 'admin', 403);

        return $this->allClassFaceAttendance(null);
    }

    /** @param array<int, int>|null $kelasIds */
    private function allClassFaceAttendance(?array $kelasIds): View
    {
        $siswa = Siswa::query()
            ->when($kelasIds !== null, fn ($query) => $query->whereIn('kelas_id', $kelasIds))
            ->whereHas('deskripsiWajah')
            ->with(['kelas', 'deskripsiWajah'])
            ->orderBy('kelas_id')
            ->orderBy('nama')
            ->get();
        $attendanceSettings = AttendanceSetting::current();
        $rekapHarian = AbsensiHarian::with(['siswa.kelas'])
            ->whereDate('tanggal', today())
            ->whereHas('siswa', function ($query) use ($kelasIds): void {
                if ($kelasIds !== null) {
                    $query->whereIn('kelas_id', $kelasIds);
                }
            })
            ->latest('updated_at')
            ->limit(12)
            ->get();
        $jumlahHadirHariIni = AbsensiHarian::whereDate('tanggal', today())
            ->whereHas('siswa', function ($query) use ($kelasIds): void {
                if ($kelasIds !== null) {
                    $query->whereIn('kelas_id', $kelasIds);
                }
            })
            ->count();

        return view('absensi.face-attendance', compact('siswa', 'attendanceSettings', 'rekapHarian', 'jumlahHadirHariIni'));
    }

    public function subjectPage(): View
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless($user->role === 'siswa', 403);

        $siswa = $user->siswa()->with(['kelas', 'deskripsiWajah'])->firstOrFail();
        $sesiAktif = SesiAbsensi::with('kelas')
            ->where('kelas_id', $siswa->kelas_id)
            ->where('status', 'aktif')->whereNotNull('mapel')
            ->whereDate('mulai_sesi', today())
            ->orderBy('mulai_sesi')->get();
        $absensiHarianTerdaftar = $siswa->absensiHarian()
            ->whereDate('tanggal', today())
            ->whereNotNull('waktu_masuk')
            ->exists();
        $wajahTerdaftar = $siswa->deskripsiWajah->isNotEmpty();

        return view('absensi.mapel', compact('siswa', 'sesiAktif', 'absensiHarianTerdaftar', 'wajahTerdaftar'));
    }

    public function enroll(Siswa $siswa): View
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless(in_array($user->role, ['admin', 'guru'], true), 403);
        $this->authorizeClass($user, $siswa->kelas()->firstOrFail());

        return view('absensi.enroll', compact('siswa'));
    }

    public function storeEnrollment(Request $request, Siswa $siswa): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless(in_array($user->role, ['admin', 'guru'], true), 403);
        $this->authorizeClass($user, $siswa->kelas()->firstOrFail());
        $data = $request->validate([
            'samples' => ['required', 'array', 'size:5'],
            'samples.*' => ['required', 'array', 'size:128'],
            'samples.*.*' => ['required', 'numeric', 'between:-1,1'],
            'photo' => ['required', 'string', 'max:1500000'],
        ]);

        if (! preg_match('/\Adata:image\/jpeg;base64,([A-Za-z0-9+\/=]+)\z/', $data['photo'], $photoMatch)) {
            throw ValidationException::withMessages(['photo' => 'Foto wajah tidak valid. Silakan ambil ulang foto pendaftaran.']);
        }

        $photoContents = base64_decode($photoMatch[1], true);
        $photoInformation = $photoContents === false ? false : getimagesizefromstring($photoContents);

        if ($photoContents === false || $photoInformation === false || $photoInformation[2] !== IMAGETYPE_JPEG) {
            throw ValidationException::withMessages(['photo' => 'Foto pendaftaran harus berupa gambar JPEG yang valid.']);
        }

        $photoPath = 'foto-wajah/'.$siswa->id.'.jpg';
        if (! Storage::disk('local')->put($photoPath, $photoContents)) {
            throw ValidationException::withMessages(['photo' => 'Foto wajah gagal disimpan. Silakan coba lagi.']);
        }

        DB::transaction(function () use ($data, $siswa, $user, $photoPath): void {
            $siswa->update(['foto_wajah' => $photoPath]);
            $siswa->deskripsiWajah()->delete();
            foreach ($data['samples'] as $index => $descriptor) {
                $siswa->deskripsiWajah()->create([
                    'nomor_sampel' => $index + 1,
                    'descriptor' => $descriptor,
                    'direkam_oleh' => $user->id,
                ]);
            }
        });

        return response()->json(['success' => true, 'message' => 'Lima sampel wajah berhasil disimpan terenkripsi.']);
    }

    public function saveTeacherDaily(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless($user->role === 'guru' && $user->guru, 403);

        $data = $request->validate([
            'siswa_id' => ['required', 'integer', 'exists:siswa,id'],
            'descriptor' => ['required', 'array', 'size:128'],
            'descriptor.*' => ['required', 'numeric', 'between:-1,1'],
            'liveness_type' => ['required', 'in:blink,turn'],
            'jenis_absensi' => ['required', 'in:otomatis,masuk,pulang'],
        ]);

        $kelasIds = $user->guru->kelas()->pluck('kelas.id');
        $siswa = Siswa::query()
            ->whereIn('kelas_id', $kelasIds)
            ->with(['kelas', 'deskripsiWajah'])
            ->findOrFail($data['siswa_id']);

        return $this->recordDailyAttendance($user, $siswa, $data);
    }

    public function saveAdminDaily(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless($user->role === 'admin', 403);

        $data = $request->validate([
            'siswa_id' => ['required', 'integer', 'exists:siswa,id'],
            'descriptor' => ['required', 'array', 'size:128'],
            'descriptor.*' => ['required', 'numeric', 'between:-1,1'],
            'liveness_type' => ['required', 'in:blink,turn'],
            'jenis_absensi' => ['required', 'in:otomatis,masuk,pulang'],
        ]);

        $siswa = Siswa::query()
            ->with(['kelas', 'deskripsiWajah'])
            ->findOrFail($data['siswa_id']);

        return $this->recordDailyAttendance($user, $siswa, $data);
    }

    /** @param array{siswa_id: int, descriptor: array<int, int|float|string>, liveness_type: string, jenis_absensi: string} $data */
    private function recordDailyAttendance(User $user, Siswa $siswa, array $data): JsonResponse
    {
        $confidence = $this->matchDescriptor($siswa, $data['descriptor']);
        if ($confidence === null || $confidence > 0.48) {
            throw ValidationException::withMessages(['wajah' => 'Wajah tidak cocok dengan data siswa.']);
        }

        $attendanceSettings = AttendanceSetting::current();
        $jenisAbsensi = $data['jenis_absensi'] === 'otomatis'
            ? (now()->format('H:i:s') >= $attendanceSettings->jam_pulang ? 'pulang' : 'masuk')
            : $data['jenis_absensi'];

        $daily = DB::transaction(function () use ($siswa, $data, $confidence, $user, $jenisAbsensi, $attendanceSettings) {
            $daily = AbsensiHarian::where('siswa_id', $siswa->id)
                ->whereDate('tanggal', today())->lockForUpdate()->first();

            if ($jenisAbsensi === 'masuk') {
                if ($daily) {
                    throw ValidationException::withMessages(['absensi' => 'Absensi masuk hari ini sudah tercatat.']);
                }

                return AbsensiHarian::create([
                    'siswa_id' => $siswa->id,
                    'tanggal' => today(),
                    'waktu_masuk' => now(),
                    'status' => now()->format('H:i:s') > $attendanceSettings->batas_terlambat ? 'terlambat' : 'hadir',
                    'keakuratan' => $confidence,
                    'jenis_liveness' => $data['liveness_type'],
                    'dicatat_oleh' => $user->id,
                ]);
            }

            if (! $daily || ! $daily->waktu_masuk) {
                throw ValidationException::withMessages(['absensi' => 'Absensi masuk belum tercatat.']);
            }

            if ($daily->waktu_pulang) {
                throw ValidationException::withMessages(['absensi' => 'Absensi masuk dan pulang hari ini sudah tercatat.']);
            }

            $daily->update([
                'waktu_pulang' => now(),
                'keakuratan' => $confidence,
                'jenis_liveness' => $data['liveness_type'],
                'dicatat_oleh' => $user->id,
            ]);

            return $daily->refresh();
        });

        return response()->json([
            'success' => true,
            'siswa' => $siswa->nama,
            'status' => $jenisAbsensi,
            'status_absensi' => $daily->status,
            'waktu' => ($daily->waktu_pulang ?? $daily->waktu_masuk)?->format('H:i:s'),
            'keakuratan' => (float) $daily->keakuratan,
            'kelas' => $siswa->kelas?->nama_kelas,
        ]);
    }

    public function saveSubject(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless($user->role === 'siswa', 403);

        $siswa = $user->siswa()->with('deskripsiWajah')->firstOrFail();
        $data = $request->validate([
            'sesi_id' => ['required', 'integer', 'exists:sesi_absensi,id'],
            'descriptor' => ['required', 'array', 'size:128'],
            'descriptor.*' => ['required', 'numeric', 'between:-1,1'],
            'liveness_type' => ['required', 'in:blink,turn'],
        ]);

        $sesi = SesiAbsensi::whereKey($data['sesi_id'])
            ->where('kelas_id', $siswa->kelas_id)
            ->where('status', 'aktif')->whereNotNull('mapel')
            ->whereDate('mulai_sesi', today())->firstOrFail();

        abort_unless(AbsensiHarian::where('siswa_id', $siswa->id)->whereDate('tanggal', today())->whereNotNull('waktu_masuk')->exists(), 403, 'Absensi masuk harian belum tercatat.');
        $confidence = $this->matchDescriptor($siswa, $data['descriptor']);
        if ($confidence === null || $confidence > 0.48) {
            throw ValidationException::withMessages(['wajah' => 'Wajah tidak cocok dengan data siswa.']);
        }

        $absensi = Absensi::firstOrCreate(
            ['siswa_id' => $siswa->id, 'sesi_absensi_id' => $sesi->id],
            [
                'tanggal' => today(),
                'waktu_absensi' => now()->format('H:i:s'),
                'status' => 'hadir',
                'status_verifikasi' => 'diterima',
                'keakuratan_wajah' => $confidence,
                'jenis_liveness' => $data['liveness_type'],
            ]
        );
        abort_if(! $absensi->wasRecentlyCreated, 409, 'Absensi mapel ini sudah tercatat.');

        return response()->json(['success' => true, 'message' => 'Absensi '.$sesi->mapel.' berhasil dicatat.']);
    }

    /** @param array<int, int|float|string> $descriptor */
    private function matchDescriptor(Siswa $siswa, array $descriptor): ?float
    {
        $distances = $siswa->deskripsiWajah->map(function (DeskripsiWajah $sample) use ($descriptor): ?float {
            $stored = $sample->descriptor;
            if (! is_array($stored) || count($stored) !== 128) {
                return null;
            }

            $sum = 0.0;
            foreach ($descriptor as $index => $value) {
                $sum += ((float) $value - (float) $stored[$index]) ** 2;
            }

            return sqrt($sum);
        })->filter(fn (?float $distance): bool => $distance !== null);

        return $distances->isEmpty() ? null : $distances->min();
    }

    private function authorizeClass(object $user, Kelas $kelas): void
    {
        if ($user->role === 'guru') {
            abort_unless($user->guru && $kelas->guru_id === $user->guru->id, 403);
        }
    }
}
