<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Guru;
use App\Models\LeaveRequest;
use App\Models\SesiAbsensi;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GuruController extends Controller
{
    private function guruLogin(): Guru
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'guru',
            403,
            'Akses hanya untuk guru.'
        );

        $guru = Auth::user()->guru;

        abort_if(! $guru, 403, 'Data guru tidak ditemukan.');

        return $guru;
    }

    public function dashboard(): View
    {
        $guru = $this->guruLogin();

        $kelas = $guru->kelas()
            ->withCount('siswa')
            ->orderBy('nama_kelas')
            ->get();

        $kelasIds = $guru->kelas()->pluck('id');

        $totalSiswa = Siswa::whereIn('kelas_id', $kelasIds)
            ->count();

        $totalPengajuan = LeaveRequest::whereHas('siswa', function ($query) use ($kelasIds) {
            $query->whereIn('kelas_id', $kelasIds);
        })
            ->count();

        $menunggu = LeaveRequest::whereHas('siswa', function ($query) use ($kelasIds) {
            $query->whereIn('kelas_id', $kelasIds);
        })
            ->where('status', 'menunggu')
            ->count();

        $sesiAktif = $guru->sesiAbsensi()
            ->with('kelas')
            ->where('status', 'aktif')
            ->whereDate('mulai_sesi', today())
            ->latest('mulai_sesi')
            ->get();

        return view('guru.dashboard', compact(
            'guru',
            'kelas',
            'sesiAktif',
            'totalSiswa',
            'totalPengajuan',
            'menunggu'
        ));
    }

    public function faceAttendance(): RedirectResponse
    {
        $this->guruLogin();

        return redirect()->route('guru.absensi-wajah.scan');
    }

    public function faceEnrollment(Request $request): View
    {
        $guru = $this->guruLogin();
        $kelasIds = $guru->kelas()->pluck('id');
        $kelas = $guru->kelas()->withCount('siswa')->orderBy('nama_kelas')->get();

        $query = Siswa::query()
            ->with('kelas')
            ->withExists('deskripsiWajah')
            ->whereIn('kelas_id', $kelasIds);

        if ($request->filled('search')) {
            $search = $request->string('search')->trim()->toString();
            $query->where(function ($studentQuery) use ($search): void {
                $studentQuery->where('nama', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        $siswa = $query->orderBy('kelas_id')->orderBy('nama')->paginate(20)->withQueryString();

        return view('guru.absensi-wajah.index', compact('guru', 'kelas', 'siswa'));
    }

    public function laporanAbsensiMapel(Request $request): View
    {
        $guru = $this->guruLogin();
        $kelas = $guru->kelas()->orderBy('nama_kelas')->get(['id', 'nama_kelas']);

        $filters = $request->validate([
            'tanggal_mulai' => ['nullable', 'date_format:Y-m-d'],
            'tanggal_selesai' => [
                'nullable',
                'date_format:Y-m-d',
                Rule::when($request->filled('tanggal_mulai'), ['after_or_equal:tanggal_mulai']),
            ],
            'kelas_id' => ['nullable', 'integer', 'exists:kelas,id'],
            'mapel' => ['nullable', 'string', 'max:100'],
        ]);

        $query = SesiAbsensi::query()
            ->with(['kelas' => fn ($kelasQuery) => $kelasQuery->withCount('siswa')])
            ->withCount([
                'absensi',
                'absensi as hadir_count' => fn ($absensiQuery) => $absensiQuery->where('status', 'hadir'),
                'absensi as izin_count' => fn ($absensiQuery) => $absensiQuery->where('status', 'izin'),
                'absensi as sakit_count' => fn ($absensiQuery) => $absensiQuery->where('status', 'sakit'),
            ])
            ->where('guru_id', $guru->id)
            ->whereNotNull('mapel');

        if (! empty($filters['tanggal_mulai'])) {
            $query->whereDate('mulai_sesi', '>=', $filters['tanggal_mulai']);
        }

        if (! empty($filters['tanggal_selesai'])) {
            $query->whereDate('mulai_sesi', '<=', $filters['tanggal_selesai']);
        }

        if (! empty($filters['kelas_id'])) {
            $query->where('kelas_id', $filters['kelas_id']);
        }

        if (! empty($filters['mapel'])) {
            $query->where('mapel', $filters['mapel']);
        }

        $mapelList = SesiAbsensi::query()
            ->where('guru_id', $guru->id)
            ->whereNotNull('mapel')
            ->distinct()
            ->orderBy('mapel')
            ->pluck('mapel');

        $sesi = $query->latest('mulai_sesi')->paginate(15)->withQueryString();

        return view('guru.laporan-absensi-mapel.index', compact('kelas', 'mapelList', 'sesi', 'filters'));
    }

    public function detailLaporanAbsensiMapel(Request $request, SesiAbsensi $sesiAbsensi): View
    {
        $guru = $this->guruLogin();

        abort_unless($sesiAbsensi->guru_id === $guru->id && filled($sesiAbsensi->mapel), 404);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $siswaQuery = Siswa::query()
            ->where('kelas_id', $sesiAbsensi->kelas_id)
            ->with(['absensi' => fn ($absensiQuery) => $absensiQuery->where('sesi_absensi_id', $sesiAbsensi->id)]);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $siswaQuery->where(function ($query) use ($search): void {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        $siswa = $siswaQuery->orderBy('nama')->paginate(20)->withQueryString();
        $sesiAbsensi->load(['kelas' => fn ($kelasQuery) => $kelasQuery->withCount('siswa')])->loadCount([
            'absensi',
            'absensi as hadir_count' => fn ($absensiQuery) => $absensiQuery->where('status', 'hadir'),
            'absensi as izin_count' => fn ($absensiQuery) => $absensiQuery->where('status', 'izin'),
            'absensi as sakit_count' => fn ($absensiQuery) => $absensiQuery->where('status', 'sakit'),
        ]);

        return view('guru.laporan-absensi-mapel.detail', compact('sesiAbsensi', 'siswa'));
    }

    public function verifikasi(Request $request): View
    {
        $guru = $this->guruLogin();

        $kelasIds = $guru->kelas()->pluck('id');

        $query = Absensi::with(['siswa.kelas'])
            ->whereHas('siswa', function ($query) use ($kelasIds) {
                $query->whereIn('kelas_id', $kelasIds);
            })
            ->whereIn('status', ['izin', 'sakit']);

        if ($request->filled('status_verifikasi')) {
            $query->where(
                'status_verifikasi',
                $request->status_verifikasi
            );
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $pengajuan = $query
            ->latest('tanggal')
            ->latest('waktu_absensi')
            ->paginate(10)
            ->withQueryString();

        return view('guru.verifikasi.index', compact('pengajuan'));
    }

    public function detailVerifikasi(int $id): View
    {
        $guru = $this->guruLogin();

        $kelasIds = $guru->kelas()->pluck('id');

        $absensi = Absensi::with(['siswa.kelas'])
            ->whereIn('status', ['izin', 'sakit'])
            ->whereHas('siswa', function ($query) use ($kelasIds) {
                $query->whereIn('kelas_id', $kelasIds);
            })
            ->findOrFail($id);

        return view('guru.verifikasi.detail', compact('absensi'));
    }

    public function prosesVerifikasi(Request $request, int $id): RedirectResponse
    {
        $guru = $this->guruLogin();

        $request->validate([
            'status_verifikasi' => 'required|in:diterima,ditolak',
            'catatan_wali_kelas' => 'nullable|string|max:1000',
        ]);

        if (
            $request->status_verifikasi === 'ditolak' &&
            blank($request->catatan_wali_kelas)
        ) {
            return back()->withErrors([
                'catatan_wali_kelas' => 'Catatan wajib diisi jika pengajuan ditolak.',
            ])->withInput();
        }

        $kelasIds = $guru->kelas()->pluck('id');

        $absensi = Absensi::whereIn('status', ['izin', 'sakit'])
            ->whereHas('siswa', function ($query) use ($kelasIds) {
                $query->whereIn('kelas_id', $kelasIds);
            })
            ->findOrFail($id);

        if ($absensi->status_verifikasi !== 'menunggu') {
            return back()->with('error', 'Pengajuan ini sudah diverifikasi.');
        }

        $absensi->update([
            'status_verifikasi' => $request->status_verifikasi,
            'catatan_wali_kelas' => $request->catatan_wali_kelas,
            'diverifikasi_pada' => now(),
        ]);

        return redirect()
            ->route('guru.verifikasi.index')
            ->with('success', 'Pengajuan absensi berhasil diverifikasi.');
    }
}
