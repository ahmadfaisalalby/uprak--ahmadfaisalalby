<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-900">
<div class="flex min-h-screen flex-col md:flex-row">
    @include('layouts.admin.sidebar')

    <main class="min-w-0 flex-1 p-5 md:p-8">
        <div class="mx-auto max-w-[1500px]">
            <header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Manajemen data</p>
                    <h1 class="mt-1 text-2xl font-bold text-slate-900">Data Siswa</h1>
                    <p class="mt-1 text-sm text-slate-500">Cari siswa, lihat kehadiran hari ini, dan hubungi orang tua.</p>
                </div>
                <a href="{{ route('admin.siswa.create') }}" class="rounded-lg bg-blue-700 px-5 py-3 text-center font-semibold text-white hover:bg-blue-800">+ Tambah Siswa</a>
            </header>

            @if(session('success'))
                <div class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-green-800">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-red-800">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-red-800">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <section class="mb-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <form action="{{ route('admin.siswa.index') }}" method="GET" class="grid gap-3 lg:grid-cols-[minmax(240px,1fr)_220px_auto_auto]">
                    <label class="sr-only" for="student-search">Cari siswa</label>
                    <input id="student-search" type="search" name="search" value="{{ request('search') }}" placeholder="Cari NIS, nama siswa, atau orang tua" class="min-w-0 rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                    <label class="sr-only" for="class-filter">Filter kelas</label>
                    <select id="class-filter" name="kelas_id" class="rounded-lg border border-slate-300 bg-white px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                        <option value="">Semua kelas</option>
                        @foreach($kelas as $itemKelas)
                            <option value="{{ $itemKelas->id }}" @selected((string) request('kelas_id') === (string) $itemKelas->id)>{{ $itemKelas->nama_kelas }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800">Cari / Filter</button>
                    <a href="{{ route('admin.siswa.index') }}" class="rounded-lg border border-slate-300 px-5 py-3 text-center font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
                </form>
            </section>

            <section class="mb-5 flex flex-col gap-4 rounded-xl border border-blue-100 bg-blue-50 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-bold text-blue-950">Impor siswa dari Excel</h2>
                    <p class="mt-1 text-sm text-blue-900">Unggah file .xlsx atau CSV UTF-8 dari Excel. Kolom harus mengikuti template.</p>
                    <a href="{{ route('admin.siswa.import-template') }}" class="mt-2 inline-flex text-sm font-semibold text-blue-700 underline hover:text-blue-900">Unduh template CSV impor</a>
                </div>
                <form action="{{ route('admin.siswa.import') }}" method="POST" enctype="multipart/form-data" class="flex w-full flex-col gap-2 sm:max-w-xl sm:flex-row">
                    @csrf
                    <label class="sr-only" for="student-import-file">File CSV siswa</label>
                    <input id="student-import-file" type="file" name="file" accept=".xlsx,.csv,.txt,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,text/csv" required class="min-w-0 flex-1 rounded-lg border border-blue-200 bg-white px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-blue-100 file:px-3 file:py-2 file:font-semibold file:text-blue-800">
                    <button type="submit" class="rounded-lg bg-blue-700 px-5 py-2.5 font-semibold text-white hover:bg-blue-800">Impor Excel</button>
                </form>
            </section>

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 p-5">
                    <h2 class="font-bold text-slate-900">Daftar Siswa</h2>
                    <p class="mt-1 text-sm text-slate-500">Hasil pencarian: {{ $siswa->total() }} siswa · Status absensi hari ini</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1200px] text-left text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="px-4 py-3">No</th>
                                <th class="px-4 py-3">NIS</th>
                                <th class="px-4 py-3">Nama Siswa</th>
                                <th class="px-4 py-3">Data Orang Tua</th>
                                <th class="px-4 py-3">Jenis Kelamin</th>
                                <th class="px-4 py-3">Kelas</th>
                                <th class="px-4 py-3">Status Kehadiran</th>
                                <th class="px-4 py-3">Masuk</th>
                                <th class="px-4 py-3">Pulang</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($siswa as $index => $item)
                                @php
                                    $attendance = $item->absensiHarian->first();
                                    $whatsappNumber = preg_replace('/\D+/', '', (string) $item->no_ortu);
                                    if (str_starts_with($whatsappNumber, '0')) {
                                        $whatsappNumber = '62'.substr($whatsappNumber, 1);
                                    } elseif (str_starts_with($whatsappNumber, '8')) {
                                        $whatsappNumber = '62'.$whatsappNumber;
                                    }
                                @endphp
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 text-slate-500">{{ $siswa->firstItem() + $index }}</td>
                                    <td class="px-4 py-3 font-medium">{{ $item->nis }}</td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">{{ $item->nama }}</td>
                                    <td class="px-4 py-3">
                                        <div class="font-medium">{{ $item->nama_ortu ?? '-' }}</div>
                                        <div class="text-xs text-slate-500">{{ $item->no_ortu ?? '-' }}</div>
                                        @if($whatsappNumber !== '')
                                            <a href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode('Halo, saya menghubungi terkait data siswa '.$item->nama.'.') }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex rounded-md bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700 hover:bg-green-100">WhatsApp</a>
                                        @endif
                                        <div class="mt-2 text-xs text-slate-700">
                                            Username orang tua: <strong class="font-mono">{{ $item->kode_ortu ?? 'Belum tersedia' }}</strong>
                                        </div>
                                        @if($item->orangTuaUser && $item->orangTuaUser->password_changed_at === null)
                                            <div class="mt-1 text-xs text-amber-700">Password awal sama dengan username; wajib diganti saat masuk.</div>
                                        @elseif($item->orangTuaUser)
                                            <div class="mt-1 text-xs text-green-700">Password sudah diganti; gunakan password baru.</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">{{ $item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                    <td class="px-4 py-3">{{ $item->kelas?->nama_kelas ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        @if($attendance)
                                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $attendance->status === 'alpa' ? 'bg-red-50 text-red-700' : ($attendance->status === 'terlambat' ? 'bg-amber-50 text-amber-700' : 'bg-green-50 text-green-700') }}">{{ ucfirst($attendance->status) }}</span>
                                        @elseif($holidayName)
                                            <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-800">Hari Libur</span>
                                            <div class="mt-1 text-xs text-slate-500">{{ $holidayName }}</div>
                                        @else
                                            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">Belum absen</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">{{ $attendance?->waktu_masuk?->format('H:i') ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $attendance?->waktu_pulang?->format('H:i') ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('siswa.face-enroll', $item) }}" class="rounded-lg bg-blue-100 px-3 py-2 font-semibold text-blue-700 hover:bg-blue-200">{{ $item->deskripsi_wajah_exists ? 'Perbarui Wajah' : 'Rekam Wajah' }}</a>
                                            <a href="{{ route('admin.siswa.edit', $item) }}" class="rounded-lg bg-amber-100 px-3 py-2 font-semibold text-amber-700 hover:bg-amber-200">Edit</a>
                                            <form action="{{ route('admin.siswa.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus siswa ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg bg-red-100 px-3 py-2 font-semibold text-red-700 hover:bg-red-200">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="10" class="px-5 py-12 text-center text-slate-500">Belum ada data siswa.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-slate-200 p-5">{{ $siswa->links() }}</div>
            </section>
        </div>
    </main>
</div>
</body>
</html>

