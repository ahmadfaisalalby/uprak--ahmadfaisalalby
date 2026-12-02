<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Wajah Siswa | Guru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100">
<div class="flex min-h-screen flex-col md:flex-row">
    @include('layouts.guru.sidebar')
    <main class="min-w-0 flex-1 p-5 md:p-8">
        <header class="mb-6 flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Panel guru</p>
                <h1 class="mt-1 text-2xl font-bold text-slate-900">Absensi Wajah</h1>
                <p class="mt-1 text-sm text-slate-600">Gunakan halaman absensi wajah untuk semua kelas yang Anda ajar. Kelas siswa dikenali otomatis dari wajah.</p>
            </div>
        </header>

        @if(session('success'))<div class="mb-5 rounded-lg bg-emerald-50 p-4 text-emerald-800">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="mb-5 rounded-lg bg-amber-50 p-4 text-amber-800">{{ session('error') }}</div>@endif

        <section class="mb-5 rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-950">
            Template wajah disimpan terenkripsi. Guru hanya dapat merekam siswa di kelas yang menjadi tanggung jawabnya.
        </section>

        

        <form method="GET" class="mb-5 flex flex-wrap gap-3 rounded-xl bg-white p-4 shadow-sm">
            <label class="sr-only" for="search-student">Cari siswa</label>
            <input id="search-student" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIS" class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2">
            <button class="rounded-lg bg-blue-700 px-4 py-2 font-semibold text-white">Cari</button>
            <a href="{{ route('guru.face-enrollment') }}" class="rounded-lg border border-slate-300 px-4 py-2">Reset</a>
        </form>

        <section class="overflow-hidden rounded-xl bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600"><tr><th class="px-4 py-3">Nama</th><th class="px-4 py-3">NIS</th><th class="px-4 py-3">Kelas</th><th class="px-4 py-3">Template</th><th class="px-4 py-3 text-right">Aksi</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                    @forelse($siswa as $item)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $item->nama }}</td>
                            <td class="px-4 py-3">{{ $item->nis }}</td>
                            <td class="px-4 py-3">{{ $item->kelas?->nama_kelas ?? '-' }}</td>
                            <td class="px-4 py-3">
                                @if($item->deskripsi_wajah_exists)
                                    <span class="font-medium text-emerald-700">Terekam</span>
                                @else
                                    <span class="text-slate-500">Belum direkam</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('siswa.face-enroll', $item) }}" class="inline-flex rounded-lg bg-blue-700 px-3 py-2 font-semibold text-white hover:bg-blue-800">
                                    {{ $item->deskripsi_wajah_exists ? 'Rekam ulang' : 'Daftarkan wajah' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">Tidak ada siswa pada kelas yang Anda ajar.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-200 p-4">{{ $siswa->links() }}</div>
        </section>
    </main>
</div>
</body>
</html>
