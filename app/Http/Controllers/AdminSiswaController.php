<?php

namespace App\Http\Controllers;

use App\Models\AttendanceSetting;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminSiswaController extends Controller
{
    /**
     * Memastikan hanya admin yang dapat mengakses.
     */
    private function authorizeAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403,
            'Akses hanya untuk administrator.'
        );
    }

    /**
     * Menampilkan seluruh data siswa.
     */
    public function index(Request $request): View
    {
        $this->authorizeAdmin();

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'kelas_id' => ['nullable', 'integer', 'exists:kelas,id'],
        ]);

        $query = Siswa::with([
            'kelas',
            'orangTuaUser',
            'absensiHarian' => fn ($attendanceQuery) => $attendanceQuery->whereDate('tanggal', today()),
        ])->withExists('deskripsiWajah');

        if (! empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('nis', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('nama_ortu', 'like', "%{$search}%")
                    ->orWhere('no_ortu', 'like', "%{$search}%")
                    ->orWhere('kode_ortu', 'like', "%{$search}%")
                    ->orWhereHas('kelas', function ($kelasQuery) use ($search) {
                        $kelasQuery->where(
                            'nama_kelas',
                            'like',
                            "%{$search}%"
                        );
                    });
            });
        }

        if (! empty($filters['kelas_id'])) {
            $query->where('kelas_id', $filters['kelas_id']);
        }

        $siswa = $query->latest()->paginate(10)->withQueryString();
        $kelas = Kelas::query()->orderBy('nama_kelas')->get(['id', 'nama_kelas']);
        $holidayName = AttendanceSetting::holidayLabelFor(today()->toDateString());

        return view('admin.siswa.index', compact('siswa', 'kelas', 'holidayName'));
    }

    public function importTemplate(): StreamedResponse
    {
        $this->authorizeAdmin();

        return response()->streamDownload(function (): void {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['nis', 'nama', 'nama_ortu', 'no_ortu', 'jenis_kelamin', 'nama_kelas'], ';', '"', '');
            fputcsv($output, ['12345', 'Nama Siswa', 'Nama Orang Tua', '081234567890', 'L', 'X-A'], ';', '"', '');
            fclose($output);
        }, 'template-impor-siswa.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function import(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:5120'],
        ]);

        $spreadsheetRows = $this->readSpreadsheetRows($validated['file']);
        if ($spreadsheetRows === []) {
            return back()->with('error', 'File Excel/CSV kosong, rusak, atau tidak memiliki judul kolom.');
        }

        $headers = array_shift($spreadsheetRows);
        $headers = array_map(static function ($header): string {
            return strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $header)));
        }, $headers);
        $requiredHeaders = ['nis', 'nama', 'nama_ortu', 'no_ortu', 'jenis_kelamin', 'nama_kelas'];

        if (array_diff($requiredHeaders, $headers) !== []) {
            return back()->with('error', 'Kolom file harus mengikuti template: nis, nama, nama_ortu, no_ortu, jenis_kelamin, nama_kelas.');
        }

        $classIds = Kelas::query()->get(['id', 'nama_kelas'])
            ->mapWithKeys(fn (Kelas $class): array => [mb_strtolower(trim($class->nama_kelas)) => $class->id]);
        $rows = [];
        $errors = [];
        $seenNis = [];
        foreach ($spreadsheetRows as $rowIndex => $columns) {
            $lineNumber = $rowIndex + 2;
            if (count(array_filter($columns, fn ($value): bool => trim((string) $value) !== '')) === 0) {
                continue;
            }

            $columns = array_slice(array_pad($columns, count($headers), null), 0, count($headers));
            $row = array_combine($headers, $columns);
            $row['jenis_kelamin'] = strtoupper(trim((string) $row['jenis_kelamin']));

            $validator = Validator::make($row, [
                'nis' => ['required', 'string', 'max:30'],
                'nama' => ['required', 'string', 'max:100'],
                'nama_ortu' => ['required', 'string', 'max:60'],
                'no_ortu' => ['required', 'string', 'max:20'],
                'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
                'nama_kelas' => ['required', 'string', 'max:50'],
            ]);

            if ($validator->fails()) {
                $errors[] = 'Baris '.$lineNumber.': '.$validator->errors()->first();

                continue;
            }

            $nis = trim($row['nis']);
            if (isset($seenNis[$nis]) || Siswa::query()->where('nis', $nis)->exists()) {
                $errors[] = 'Baris '.$lineNumber.': NIS '.$nis.' sudah terdaftar atau muncul lebih dari sekali.';

                continue;
            }

            $classId = $classIds->get(mb_strtolower(trim($row['nama_kelas'])));
            if ($classId === null) {
                $errors[] = 'Baris '.$lineNumber.': kelas "'.$row['nama_kelas'].'" tidak ditemukan.';

                continue;
            }

            $seenNis[$nis] = true;
            $rows[] = [
                'nis' => $nis,
                'nama' => trim($row['nama']),
                'nama_ortu' => trim($row['nama_ortu']),
                'no_ortu' => trim($row['no_ortu']),
                'jenis_kelamin' => $row['jenis_kelamin'],
                'kelas_id' => $classId,
            ];

            if (count($rows) > 1000) {
                $errors[] = 'Impor dibatasi maksimal 1.000 siswa per file.';

                break;
            }
        }

        if ($errors !== []) {
            return back()->with('error', implode(' ', array_slice($errors, 0, 10)));
        }

        if ($rows === []) {
            return back()->with('error', 'Tidak ada baris siswa yang dapat diimpor.');
        }

        DB::transaction(function () use ($rows): void {
            foreach ($rows as $row) {
                $parentCode = $this->generateParentLoginCode();
                $parent = User::create([
                    'username' => $parentCode,
                    'password' => $parentCode,
                    'role' => 'orang_tua',
                    'password_changed_at' => null,
                ]);

                Siswa::create([
                    ...$row,
                    'orang_tua_user_id' => $parent->id,
                    'kode_ortu' => $parentCode,
                ]);
            }
        });

        return redirect()->route('admin.siswa.index')
            ->with('success', count($rows).' data siswa berhasil diimpor beserta akun portal orang tua.');
    }

    public function facePhoto(Siswa $siswa): BinaryFileResponse
    {
        $this->authorizeAdmin();

        abort_unless($siswa->foto_wajah, 404);

        $path = Storage::disk('local')->path($siswa->foto_wajah);
        abort_unless(is_file($path), 404);

        return response()->file($path, [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'private, max-age=300',
        ]);
    }

    /**
     * Menampilkan formulir tambah siswa.
     */
    public function create(): View
    {
        $this->authorizeAdmin();

        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('admin.siswa.create', compact('kelas'));
    }

    /**
     * Menyimpan siswa dan membuat akun login.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'nis' => [
                'required',
                'string',
                'max:30',
                'unique:siswa,nis',
            ],
            'nama' => [
                'required',
                'string',
                'max:100',
            ],
            'nama_ortu' => ['required', 'string', 'max:60'],
            'no_ortu' => ['required', 'string', 'max:20'],
            'jenis_kelamin' => [
                'required',
                Rule::in(['L', 'P']),
            ],
            'kelas_id' => [
                'required',
                'exists:kelas,id',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            $kodeOrtu = $this->generateParentLoginCode();
            $orangTuaUser = User::create([
                'username' => $kodeOrtu,
                'password' => $kodeOrtu,
                'role' => 'orang_tua',
                'password_changed_at' => null,
            ]);

            Siswa::create([
                'orang_tua_user_id' => $orangTuaUser->id,
                'nis' => $validated['nis'],
                'nama' => $validated['nama'],
                'nama_ortu' => $validated['nama_ortu'],
                'no_ortu' => $validated['no_ortu'],
                'kode_ortu' => $kodeOrtu,
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'kelas_id' => $validated['kelas_id'],
            ]);
        });

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa dan akun orang tua berhasil dibuat. Username dan password awal menggunakan kode orang tua; password wajib diganti saat pertama masuk.');
    }

    /**
     * Menampilkan formulir edit siswa.
     */
    public function edit(Siswa $siswa): View
    {
        $this->authorizeAdmin();

        $siswa->load('orangTuaUser', 'kelas');

        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('admin.siswa.edit', compact('siswa', 'kelas'));
    }

    /**
     * Memperbarui data siswa.
     */
    public function update(Request $request, Siswa $siswa): RedirectResponse
    {
        $this->authorizeAdmin();

        $siswa->load('user');

        $validated = $request->validate([
            'nis' => [
                'required',
                'string',
                'max:30',
                Rule::unique('siswa', 'nis')
                    ->ignore($siswa->id),
            ],
            'nama' => [
                'required',
                'string',
                'max:100',
            ],
            'nama_ortu' => ['required', 'string', 'max:60'],
            'no_ortu' => ['required', 'string', 'max:20'],
            'jenis_kelamin' => [
                'required',
                Rule::in(['L', 'P']),
            ],
            'kelas_id' => [
                'required',
                'exists:kelas,id',
            ],
        ]);

        DB::transaction(function () use ($validated, $siswa) {
            $orangTuaUser = $siswa->orangTuaUser;

            if (! $orangTuaUser) {
                $kodeOrtu = $this->generateParentLoginCode();
                $orangTuaUser = User::create([
                    'username' => $kodeOrtu,
                    'password' => $kodeOrtu,
                    'role' => 'orang_tua',
                    'password_changed_at' => null,
                ]);
                $siswa->orang_tua_user_id = $orangTuaUser->id;
                $siswa->kode_ortu = $kodeOrtu;
            }

            $siswa->fill([
                'nis' => $validated['nis'],
                'nama' => $validated['nama'],
                'nama_ortu' => $validated['nama_ortu'],
                'no_ortu' => $validated['no_ortu'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'kelas_id' => $validated['kelas_id'],
            ]);
            $siswa->save();
        });

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    /**
     * Menghapus siswa.
     */
    public function destroy(Siswa $siswa): RedirectResponse
    {
        $this->authorizeAdmin();

        // Jangan menghapus siswa jika sudah memiliki riwayat absensi.
        if ($siswa->absensi()->exists()) {
            return redirect()
                ->route('admin.siswa.index')
                ->with('error', 'Siswa tidak dapat dihapus karena sudah memiliki riwayat absensi.');
        }

        DB::transaction(function () use ($siswa) {
            $legacyStudentUser = $siswa->user;
            $orangTuaUser = $siswa->orangTuaUser;

            $siswa->delete();

            if ($legacyStudentUser) {
                $legacyStudentUser->delete();
            }

            if ($orangTuaUser && ! $orangTuaUser->anak()->exists()) {
                $orangTuaUser->delete();
            }
        });

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

    private function generateParentLoginCode(): string
    {
        do {
            $kodeOrtu = Str::upper(Str::random(10));
        } while (
            User::query()->where('username', $kodeOrtu)->exists()
            || Siswa::query()->where('kode_ortu', $kodeOrtu)->exists()
        );

        return $kodeOrtu;
    }

    /** @return array<int, array<int, string|null>> */
    private function readSpreadsheetRows(UploadedFile $file): array
    {
        if (strtolower($file->getClientOriginalExtension()) !== 'xlsx') {
            $handle = fopen($file->getRealPath(), 'r');
            if ($handle === false) {
                return [];
            }

            $firstLine = fgets($handle);
            $delimiter = $firstLine !== false && substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
            rewind($handle);
            $rows = [];

            while (($row = fgetcsv($handle, null, $delimiter, '"', '')) !== false) {
                $rows[] = $row;
            }

            fclose($handle);

            return $rows;
        }

        $archive = new \ZipArchive;
        if ($archive->open($file->getRealPath()) !== true) {
            return [];
        }

        $worksheetContents = $archive->getFromName('xl/worksheets/sheet1.xml');
        if ($worksheetContents === false) {
            $archive->close();

            return [];
        }

        $namespace = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        $sharedStrings = [];
        $sharedStringsContents = $archive->getFromName('xl/sharedStrings.xml');

        if ($sharedStringsContents !== false) {
            $sharedStringXml = simplexml_load_string($sharedStringsContents, \SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOCDATA);
            if ($sharedStringXml !== false) {
                $sharedStringXml->registerXPathNamespace('x', $namespace);
                foreach ($sharedStringXml->xpath('/x:sst/x:si') ?: [] as $sharedString) {
                    $textParts = $sharedString->xpath('.//x:t') ?: [];
                    $sharedStrings[] = implode('', array_map(static fn ($part): string => (string) $part, $textParts));
                }
            }
        }

        $worksheetXml = simplexml_load_string($worksheetContents, \SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOCDATA);
        $archive->close();

        if ($worksheetXml === false) {
            return [];
        }

        $worksheetXml->registerXPathNamespace('x', $namespace);
        $rows = [];

        foreach ($worksheetXml->xpath('/x:worksheet/x:sheetData/x:row') ?: [] as $row) {
            $values = [];

            foreach ($row->xpath('./x:c') ?: [] as $cell) {
                $reference = (string) $cell['r'];
                if (! preg_match('/^([A-Z]+)/', $reference, $columnMatch)) {
                    continue;
                }

                $columnIndex = 0;
                foreach (str_split($columnMatch[1]) as $letter) {
                    $columnIndex = ($columnIndex * 26) + ord($letter) - 64;
                }

                $cellType = (string) $cell['t'];
                if ($cellType === 'inlineStr') {
                    $textParts = $cell->xpath('./x:is//x:t') ?: [];
                    $value = implode('', array_map(static fn ($part): string => (string) $part, $textParts));
                } else {
                    $cellValue = $cell->xpath('./x:v')[0] ?? '';
                    $value = (string) $cellValue;
                    if ($cellType === 's') {
                        $value = $sharedStrings[(int) $value] ?? '';
                    }
                }

                $values[$columnIndex - 1] = $value;
            }

            if ($values !== []) {
                ksort($values);
                $lastColumn = max(array_keys($values));
                for ($column = 0; $column <= $lastColumn; $column++) {
                    $values[$column] ??= '';
                }
                ksort($values);
                $rows[] = array_values($values);
            } else {
                $rows[] = [];
            }
        }

        return $rows;
    }
}
