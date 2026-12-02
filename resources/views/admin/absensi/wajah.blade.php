<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Wajah | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
<div class="flex min-h-screen flex-col md:flex-row">
    @include('layouts.admin.sidebar')
    <main class="min-w-0 flex-1 p-5 md:p-8">
        <header class="mb-6 flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Panel admin</p>
                <h1 class="mt-1 text-2xl font-bold">Absensi Wajah</h1>
                <p class="mt-1 max-w-2xl text-sm text-slate-600">Kelola halaman absensi wajah untuk absensi masuk/pulang dan pantau kesiapan verifikasi wajah per kelas.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.absensi-wajah.scan') }}" class="rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">Buka halaman absensi wajah</a>
                <a href="{{ route('sesi-mapel.index') }}" class="rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">Sesi mapel</a>
                <a href="{{ route('admin.absensi.daily') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold hover:bg-slate-50">Laporan Absensi</a>
            </div>
        </header>

        <section class="mb-6 grid gap-4 sm:grid-cols-2">
            <article class="rounded-xl bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Total siswa</p><p class="mt-2 text-3xl font-bold">{{ $jumlahSiswa }}</p></article>
            <article class="rounded-xl bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Siap dipindai</p><p class="mt-2 text-3xl font-bold text-emerald-700">{{ $jumlahSampelSiap }}<span class="ml-1 text-base font-medium text-slate-400">/ {{ $jumlahSiswa }}</span></p></article>
        </section>

        <section class="mb-6 rounded-xl border border-blue-200 bg-blue-50 p-5">
            <h2 class="font-bold text-blue-950">Cara menggunakan</h2>
            <ol class="mt-2 grid gap-2 text-sm text-blue-900 md:grid-cols-3">
                <li><span class="font-bold">1.</span> Buka Data Siswa lalu rekam lima sampel wajah.</li>
                <li><span class="font-bold">2.</span> Guru juga dapat mendaftarkan wajah siswanya dari panel guru.</li>
                <li><span class="font-bold">3.</span> Buka halaman absensi wajah. Sistem mengenali kelas siswa secara otomatis.</li>
            </ol>
            <a href="{{ route('admin.siswa.index') }}" class="mt-4 inline-flex rounded-lg border border-blue-300 bg-white px-3 py-2 text-sm font-semibold text-blue-800 hover:bg-blue-100">Kelola data dan perekaman wajah siswa</a>
        </section>

        <section class="overflow-hidden rounded-xl bg-white shadow-sm">
            <div class="border-b border-slate-200 p-5">
                <h2 class="font-bold">Kesiapan wajah siswa per kelas</h2>
                <p class="mt-1 text-sm text-slate-500">Sistem absensi mengenali siswa yang sudah memiliki sampel wajah dari seluruh kelas.</p>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($kelas as $item)
                    <article class="flex flex-col gap-4 p-5 lg:flex-row lg:items-center lg:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-bold">{{ $item->nama_kelas }}</h3>
                                @if($item->sesiAbsensi->isNotEmpty())
                                    <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-800">Sesi aktif: {{ $item->sesiAbsensi->pluck('mapel')->join(', ') }}</span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">Belum ada sesi mapel</span>
                                @endif
                            </div>
                            <p class="mt-1 text-sm text-slate-500">Wali kelas: {{ $item->guru?->nama ?? '-' }}</p>
                            <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-sm">
                                <span>{{ $item->face_ready_count }} dari {{ $item->siswa_count }} siap dipindai</span>
                            </div>
                        </div>
                        <div class="flex shrink-0 flex-wrap gap-2">
                            <a href="{{ route('admin.siswa.index', ['search' => $item->nama_kelas]) }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold hover:bg-slate-50">Lihat siswa</a>
                        </div>
                    </article>
                @empty
                    <p class="p-8 text-center text-slate-500">Belum ada kelas yang terdaftar.</p>
                @endforelse
            </div>
        </section>
    </main>
</div>
</body>
</html>
