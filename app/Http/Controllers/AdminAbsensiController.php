<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\AbsensiHarian;
use App\Models\AttendanceSetting;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AdminAbsensiController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
            'status' => ['nullable', Rule::in(['hadir', 'terlambat', 'izin', 'sakit'])],
            'status_verifikasi' => ['nullable', Rule::in(['menunggu', 'diterima', 'ditolak'])],
        ]);

        $query = Absensi::with(['siswa.kelas', 'sesiAbsensi.guru']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];

            $query->whereHas('siswa', function ($siswaQuery) use ($search) {
                $siswaQuery->where('nis', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhereHas('kelas', function ($kelasQuery) use ($search) {
                        $kelasQuery->where('nama_kelas', 'like', "%{$search}%");
                    });
            });
        }

        if (! empty($filters['tanggal'])) {
            $query->whereDate('tanggal', $filters['tanggal']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['status_verifikasi'])) {
            $query->where('status_verifikasi', $filters['status_verifikasi']);
        }

        $absensi = $query->orderByDesc('tanggal')
            ->orderByDesc('waktu_absensi')
            ->paginate(15)
            ->withQueryString();

        return view('admin.absensi.index', compact('absensi'));
    }

    public function show(Absensi $absensi): View
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $absensi->load(['siswa.kelas', 'sesiAbsensi.guru']);

        return view('admin.absensi.show', compact('absensi'));
    }

    public function dailyIndex(Request $request): View
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $filters = $this->validatedDailyFilters($request);
        $tanggal = $filters['tanggal'] ?? today()->toDateString();
        $holidayName = AttendanceSetting::holidayLabelFor($tanggal);
        $absensiHarian = $this->dailyStudentsQuery($filters, $tanggal)
            ->orderBy('nama')->paginate(20)->withQueryString();
        $kelas = Kelas::query()->orderBy('nama_kelas')->get(['id', 'nama_kelas']);

        return view('admin.absensi.harian', compact('absensiHarian', 'kelas', 'tanggal', 'holidayName'));
    }

    public function dailyPrint(Request $request): View
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $filters = $this->validatedDailyFilters($request);
        $tanggal = $filters['tanggal'] ?? today()->toDateString();
        $holidayName = AttendanceSetting::holidayLabelFor($tanggal);
        $absensiHarian = $this->dailyStudentsQuery($filters, $tanggal)
            ->orderBy('nama')->get();
        $namaKelas = ! empty($filters['kelas_id'])
            ? Kelas::query()->whereKey($filters['kelas_id'])->value('nama_kelas')
            : null;

        return view('admin.absensi.print', compact('absensiHarian', 'tanggal', 'filters', 'namaKelas', 'holidayName'));
    }

    public function dailyExport(Request $request): BinaryFileResponse
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $filters = $this->validatedDailyFilters($request);
        $tanggal = $filters['tanggal'] ?? today()->toDateString();
        $holidayName = AttendanceSetting::holidayLabelFor($tanggal);
        $query = $this->dailyStudentsQuery($filters, $tanggal);

        $rows = [['NIS', 'Nama Siswa', 'Kelas', 'Masuk', 'Pulang', 'Status', 'Metode']];
        $query->chunkById(500, function ($students) use (&$rows, $holidayName): void {
            foreach ($students as $student) {
                $attendance = $student->absensiHarian->first();
                $rows[] = [
                    $student->nis,
                    $student->nama,
                    $student->kelas?->nama_kelas ?? '-',
                    $attendance?->waktu_masuk?->format('H:i:s') ?? '-',
                    $attendance?->waktu_pulang?->format('H:i:s') ?? '-',
                    $attendance?->status ?? ($holidayName ? 'Hari Libur: '.$holidayName : 'alpa'),
                    $attendance?->metode === 'manual' ? 'Manual' : ($attendance ? 'Wajah' : '-'),
                ];
            }
        });

        $temporaryPath = tempnam(storage_path('app'), 'laporan-absensi-');
        abort_if($temporaryPath === false, 500, 'File laporan tidak dapat dibuat.');

        $workbook = new \ZipArchive;
        if ($workbook->open($temporaryPath, \ZipArchive::OVERWRITE) !== true) {
            @unlink($temporaryPath);

            abort(500, 'File Excel tidak dapat dibuat.');
        }

        $workbook->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>');
        $workbook->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $workbook->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Laporan Absensi" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $workbook->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>');

        $sheetRows = '';
        foreach ($rows as $rowIndex => $row) {
            $excelRow = $rowIndex + 1;
            $sheetRows .= '<row r="'.$excelRow.'">';

            foreach ($row as $columnIndex => $value) {
                $cell = $this->excelColumnName($columnIndex + 1).$excelRow;
                $text = htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $sheetRows .= '<c r="'.$cell.'" t="inlineStr"><is><t xml:space="preserve">'.$text.'</t></is></c>';
            }

            $sheetRows .= '</row>';
        }

        $workbook->addFromString('xl/worksheets/sheet1.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>'.$sheetRows.'</sheetData></worksheet>');
        $workbook->close();

        return response()->download($temporaryPath, 'laporan-absensi-'.$tanggal.'.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function updateDailyStatus(Request $request, Siswa $siswa): RedirectResponse
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $validated = $request->validate([
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'status' => ['required', Rule::in(['hadir', 'sakit', 'izin', 'terlambat', 'alpa'])],
            'kelas_id' => ['nullable', 'integer', 'exists:kelas,id'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $existingAttendance = AbsensiHarian::query()
            ->where('siswa_id', $siswa->id)
            ->whereDate('tanggal', $validated['tanggal'])
            ->exists();

        if (AttendanceSetting::holidayLabelFor($validated['tanggal']) && ! $existingAttendance) {
            return redirect()->route('admin.absensi.daily', [
                'tanggal' => $validated['tanggal'],
                'kelas_id' => $validated['kelas_id'] ?? null,
                'search' => $validated['search'] ?? null,
            ])->with('error', 'Tanggal tersebut merupakan hari libur. Tidak perlu menetapkan status alpa.');
        }

        $attendance = AbsensiHarian::firstOrNew([
            'siswa_id' => $siswa->id,
            'tanggal' => $validated['tanggal'],
        ]);

        $attendance->status = $validated['status'];
        $attendance->metode = 'manual';
        $attendance->dicatat_oleh = Auth::id();

        if (in_array($validated['status'], ['hadir', 'terlambat'], true) && ! $attendance->waktu_masuk) {
            $attendance->waktu_masuk = now();
        }

        $attendance->save();

        return redirect()->route('admin.absensi.daily', array_filter([
            'tanggal' => $validated['tanggal'],
            'kelas_id' => $validated['kelas_id'] ?? null,
            'search' => $validated['search'] ?? null,
        ]))->with('success', 'Status kehadiran '.$siswa->nama.' berhasil diperbarui.');
    }

    /** @return array{search?: string|null, tanggal?: string|null, kelas_id?: int|null} */
    private function validatedDailyFilters(Request $request): array
    {
        return $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
            'kelas_id' => ['nullable', 'integer', 'exists:kelas,id'],
        ]);
    }

    /** @param array{search?: string|null, tanggal?: string|null, kelas_id?: int|null} $filters */
    private function dailyStudentsQuery(array $filters, string $tanggal): Builder
    {
        $query = Siswa::query()->with([
            'kelas',
            'absensiHarian' => fn ($attendanceQuery) => $attendanceQuery->whereDate('tanggal', $tanggal),
        ]);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $studentQuery) use ($search): void {
                $studentQuery->where('nama', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['kelas_id'])) {
            $query->where('kelas_id', $filters['kelas_id']);
        }

        return $query;
    }

    private function excelColumnName(int $columnNumber): string
    {
        $columnName = '';

        while ($columnNumber > 0) {
            $remainder = ($columnNumber - 1) % 26;
            $columnName = chr(65 + $remainder).$columnName;
            $columnNumber = intdiv($columnNumber - 1, 26);
        }

        return $columnName;
    }
}
