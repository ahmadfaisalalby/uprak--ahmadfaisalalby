<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Orang Tua</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100">
    <div class="min-h-screen md:flex">
        @include('layouts.orangtua.sidebar')

        <main class="mx-auto w-full max-w-6xl flex-1 space-y-6 p-5 md:p-8">
            <header class="flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-semibold text-blue-600">PORTAL ORANG TUA</p>
                    <h1 class="mt-1 text-2xl font-bold text-slate-900">Dashboard Kehadiran Anak</h1>
                    <p class="mt-1 text-slate-500">Ringkasan absensi siswa yang terhubung ke akun ini.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('password.change') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Ganti Password</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Keluar</button>
                    </form>
                </div>
            </header>

            @if(session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" role="status">{{ session('success') }}</div>
            @endif

            @if($anak->isEmpty())
                <section class="rounded-2xl border border-amber-200 bg-amber-50 p-6 text-amber-900">
                    Akun ini belum terhubung dengan data siswa. Hubungi administrator sekolah.
                </section>
            @else
                <section class="space-y-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Ringkasan Absensi Bulan Ini</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ $tanggalAwalBulan->format('d/m/Y') }} – {{ $tanggalHariIni->format('d/m/Y') }} · Gabungan siswa yang terhubung ke akun ini</p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
                        <article class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
                            <p class="text-sm font-semibold text-emerald-800">Hadir tepat waktu</p>
                            <p class="mt-2 text-3xl font-bold text-emerald-900">{{ $ringkasanAbsensi['hadir'] }}</p>
                        </article>
                        <article class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                            <p class="text-sm font-semibold text-amber-800">Terlambat</p>
                            <p class="mt-2 text-3xl font-bold text-amber-900">{{ $ringkasanAbsensi['terlambat'] }}</p>
                        </article>
                        <article class="rounded-2xl border border-blue-200 bg-blue-50 p-5">
                            <p class="text-sm font-semibold text-blue-800">Izin</p>
                            <p class="mt-2 text-3xl font-bold text-blue-900">{{ $ringkasanAbsensi['izin'] }}</p>
                        </article>
                        <article class="rounded-2xl border border-violet-200 bg-violet-50 p-5">
                            <p class="text-sm font-semibold text-violet-800">Sakit</p>
                            <p class="mt-2 text-3xl font-bold text-violet-900">{{ $ringkasanAbsensi['sakit'] }}</p>
                        </article>
                        <article class="rounded-2xl border border-rose-200 bg-rose-50 p-5">
                            <p class="text-sm font-semibold text-rose-800">Alpa</p>
                            <p class="mt-2 text-3xl font-bold text-rose-900">{{ $ringkasanAbsensi['alpa'] }}</p>
                        </article>
                    </div>
                </section>
            @endif
        </main>
    </div>
</body>
</html>
