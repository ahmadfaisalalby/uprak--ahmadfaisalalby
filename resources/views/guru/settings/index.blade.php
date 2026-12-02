<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Guru</title><script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100">
<div class="flex min-h-screen flex-col md:flex-row">
    @include('layouts.guru.sidebar')
    <main class="min-w-0 flex-1 space-y-6 p-5 md:p-8">
        <header>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Panel guru</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">Pengaturan</h1>
            <p class="mt-1 text-sm text-slate-600">Informasi akun, keamanan password, kelas, dan jadwal absensi sekolah.</p>
        </header>

        <section class="grid gap-5 lg:grid-cols-2">
            <article class="rounded-2xl bg-white p-5 shadow-sm md:p-7">
                <h2 class="text-lg font-bold">Akun guru</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Nama</dt><dd class="text-right font-semibold">{{ $guru->nama }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">NIP</dt><dd class="text-right font-semibold">{{ $guru->nip }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Username</dt><dd class="text-right font-semibold">{{ auth()->user()->username }}</dd></div>
                </dl>
                <div class="mt-5 border-t border-slate-200 pt-4">
                    @if(auth()->user()->password_changed_at)
                        <p class="text-sm text-amber-800">Kesempatan ganti password satu kali sudah digunakan.</p>
                    @else
                        <p class="text-sm text-slate-600">Password awal dapat diganti satu kali.</p>
                        <a href="{{ route('password.change') }}" class="mt-3 inline-flex rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">Ganti password</a>
                    @endif
                </div>
            </article>

            <article class="rounded-2xl bg-white p-5 shadow-sm md:p-7">
                <h2 class="text-lg font-bold">Jadwal sekolah</h2>
                <p class="mt-1 text-sm text-slate-500">Jadwal ini diatur admin dan berlaku untuk semua kelas.</p>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Jam masuk</dt><dd class="font-semibold">{{ substr($settings->jam_masuk, 0, 5) }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Batas terlambat</dt><dd class="font-semibold">{{ substr($settings->batas_terlambat, 0, 5) }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Jam pulang</dt><dd class="font-semibold">{{ substr($settings->jam_pulang, 0, 5) }}</dd></div>
                </dl>
            </article>
        </section>

        <section class="rounded-2xl bg-white p-5 shadow-sm md:p-7">
            <h2 class="text-lg font-bold">Kelas yang diajar</h2>
            <div class="mt-4 flex flex-wrap gap-2">
                @forelse($guru->kelas as $kelas)
                    <span class="rounded-full bg-blue-50 px-3 py-2 text-sm font-semibold text-blue-800">{{ $kelas->nama_kelas }}</span>
                @empty
                    <p class="text-sm text-slate-500">Belum ada kelas yang ditugaskan ke akun ini.</p>
                @endforelse
            </div>
        </section>
    </main>
</div>
</body>
</html>
