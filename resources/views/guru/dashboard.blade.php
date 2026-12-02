<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
<div class="flex min-h-screen flex-col md:flex-row">
    @include('layouts.guru.sidebar')
    <main class="min-w-0 flex-1 p-5 md:p-8">
        <header class="mb-6 flex flex-wrap items-start justify-between gap-4 rounded-2xl bg-white p-6 shadow-sm">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Panel guru</p>
                <h1 class="mt-1 text-2xl font-bold">Halo, {{ $guru->nama }}</h1>
                <p class="mt-1 text-sm text-slate-600">Kelola sesi mapel, perekaman wajah, dan absensi siswa kelas yang Anda ajar.</p>
            </div>
            <a href="{{ route('guru.settings.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold hover:bg-slate-50">Pengaturan akun</a>
        </header>

        <section class="mb-6 grid gap-4 sm:grid-cols-3">
            <article class="rounded-xl bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Siswa di kelas Anda</p><p class="mt-2 text-3xl font-bold">{{ $totalSiswa }}</p></article>
            <article class="rounded-xl bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Pengajuan izin/sakit</p><p class="mt-2 text-3xl font-bold">{{ $totalPengajuan }}</p></article>
            <article class="rounded-xl bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Menunggu verifikasi</p><p class="mt-2 text-3xl font-bold text-amber-600">{{ $menunggu }}</p></article>
        </section>

        <section class="mb-6 flex flex-wrap gap-3">
            <a href="{{ route('guru.face-attendance') }}" class="rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">Absensi wajah</a>
            <a href="{{ route('sesi-mapel.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold hover:bg-slate-50">Kelola sesi mapel</a>
            <a href="{{ route('guru.perizinan.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold hover:bg-slate-50">Perizinan siswa</a>
        </section>

        <section class="mb-6 rounded-2xl bg-white p-5 shadow-sm">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2"><div><h2 class="font-bold">Kelas yang Anda ajar</h2><p class="mt-1 text-sm text-slate-500">Facecam mengenali siswa dan kelasnya otomatis.</p></div><div class="flex flex-wrap gap-3"><a href="{{ route('guru.face-enrollment') }}" class="text-sm font-semibold text-blue-700 hover:underline">Pendaftaran wajah</a><a href="{{ route('guru.absensi-wajah.scan') }}" class="rounded-lg bg-emerald-700 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Buka absensi wajah</a></div></div>
            <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                @forelse($kelas as $item)
                    <article class="rounded-xl border border-slate-200 p-4">
                        <div class="flex items-center justify-between gap-3"><h3 class="font-bold">{{ $item->nama_kelas }}</h3><span class="text-sm text-slate-500">{{ $item->siswa_count }} siswa</span></div>
                    </article>
                @empty
                    <p class="rounded-lg bg-slate-50 p-4 text-sm text-slate-500">Belum ada kelas yang ditugaskan ke akun Anda.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-2xl bg-white p-5 shadow-sm">
            <h2 class="font-bold">Sesi aktif hari ini</h2>
            <div class="mt-3 divide-y divide-slate-100">
                @forelse($sesiAktif as $sesi)
                    <div class="flex flex-wrap items-center justify-between gap-2 py-3">
                        <div><p class="font-semibold">{{ $sesi->mapel ?: 'Sesi absensi' }} · {{ $sesi->kelas?->nama_kelas }}</p><p class="text-sm text-slate-500">Dibuka {{ $sesi->mulai_sesi?->format('H:i') }}</p></div>
                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">Aktif</span>
                    </div>
                @empty
                    <p class="py-3 text-sm text-slate-500">Belum ada sesi yang dibuka hari ini.</p>
                @endforelse
            </div>
        </section>
    </main>
</div>
</body>
</html>
