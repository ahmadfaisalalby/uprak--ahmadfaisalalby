
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Absensi Sekolah</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-100">

<div class="min-h-screen flex flex-col md:flex-row">

    @include('layouts.admin.sidebar')

    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0">

        <!-- TOPBAR -->
        <header class="bg-white border-b border-slate-200 px-5 md:px-8 py-5 flex justify-between items-center">

            <div>
                <h2 class="text-xl font-bold text-slate-800">
                    Dashboard Admin
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Ringkasan aktivitas sistem absensi sekolah
                </p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    onclick="return confirm('Yakin ingin keluar dari akun?')"
                    class="bg-red-50 text-red-600 hover:bg-red-100 px-4 py-2 rounded-lg text-sm font-semibold">
                    Keluar
                </button>
            </form>

        </header>

        <div class="p-5 md:p-8">

            <!-- NOTIFICATION -->
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <!-- WELCOME -->
            <div class="bg-gradient-to-r from-blue-700 to-indigo-700 rounded-2xl p-6 md:p-8 text-white mb-8">
                <p class="text-blue-100 text-sm">Selamat datang, Administrator</p>

                <h3 class="text-2xl md:text-3xl font-bold mt-2">
                    {{ Auth::user()->username }}
                </h3>

                <p class="text-blue-100 text-sm mt-3">
                    Pantau dan kelola aktivitas absensi sekolah melalui dashboard ini.
                </p>

                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ route('admin.face-attendance') }}"
                       class="inline-flex items-center rounded-lg bg-white px-4 py-2.5 text-sm font-bold text-blue-800 hover:bg-blue-50">
                        Buka Halaman Absensi Wajah
                    </a>
                    <a href="{{ route('admin.settings.index') }}"
                       class="inline-flex items-center rounded-lg border border-blue-300 px-4 py-2.5 text-sm font-bold text-white hover:bg-blue-600">
                        Pengaturan
                    </a>
                </div>
            </div>

            <!-- STATISTICS -->
            <div class="mb-4">
                <h3 class="text-lg font-bold text-slate-800">Statistik Sistem</h3>
                <p class="text-sm text-slate-500">Ringkasan data yang tersimpan</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

                <div class="bg-white p-6 rounded-xl border border-slate-200">
                    <div class="flex justify-between items-center">
                        <p class="text-sm text-slate-500">Total Siswa</p>
                        <span class="text-2xl">♙</span>
                    </div>
                    <h4 class="text-3xl font-extrabold text-slate-800 mt-4">
                        {{ $jumlahSiswa }}
                    </h4>
                    <p class="text-xs text-slate-400 mt-2">Siswa terdaftar</p>
                </div>

                <div class="bg-white p-6 rounded-xl border border-slate-200">
                    <div class="flex justify-between items-center">
                        <p class="text-sm text-slate-500">Total Guru</p>
                        <span class="text-2xl">♟</span>
                    </div>
                    <h4 class="text-3xl font-extrabold text-slate-800 mt-4">
                        {{ $jumlahGuru }}
                    </h4>
                    <p class="text-xs text-slate-400 mt-2">Guru terdaftar</p>
                </div>

                <div class="bg-white p-6 rounded-xl border border-slate-200">
                    <div class="flex justify-between items-center">
                        <p class="text-sm text-slate-500">Total Kelas</p>
                        <span class="text-2xl">▤</span>
                    </div>
                    <h4 class="text-3xl font-extrabold text-slate-800 mt-4">
                        {{ $jumlahKelas }}
                    </h4>
                    <p class="text-xs text-slate-400 mt-2">Kelas terdaftar</p>
                </div>

                <div class="bg-white p-6 rounded-xl border border-slate-200">
                    <div class="flex justify-between items-center">
                        <p class="text-sm text-slate-500">Total Admin</p>
                        <span class="text-2xl">⚙</span>
                    </div>
                    <h4 class="text-3xl font-extrabold text-slate-800 mt-4">
                        {{ $jumlahAdmin }}
                    </h4>
                    <p class="text-xs text-slate-400 mt-2">Administrator sistem</p>
                </div>

            </div>

            <!-- ATTENDANCE ACTIVITY -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

                <div class="bg-white p-6 rounded-xl border border-slate-200">
                    <p class="text-sm text-slate-500">Sesi Absensi Hari Ini</p>

                    <h4 class="text-4xl font-extrabold text-blue-700 mt-3">
                        {{ $jumlahSesiHariIni }}
                    </h4>

                    <p class="text-xs text-slate-400 mt-2">
                        Total sesi yang dibuat hari ini
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl border border-slate-200 lg:col-span-2">

                    <div class="flex justify-between items-center mb-5">
                        <div>
                            <h3 class="font-bold text-slate-800">Sesi Absensi Aktif</h3>
                            <p class="text-xs text-slate-500 mt-1">
                                Sesi yang sedang berlangsung
                            </p>
                        </div>

                        <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full font-semibold">
                            {{ $sesiAktif->count() }} Aktif
                        </span>
                    </div>

                    @forelse($sesiAktif as $sesi)

                        <div class="border border-slate-100 rounded-lg p-4 mb-3">

                            <div class="flex justify-between items-start gap-3">

                                <div>
                                    <h4 class="font-semibold text-slate-800">
                                        {{ $sesi->kelas->nama_kelas }}
                                    </h4>

                                    <p class="text-sm text-slate-500 mt-1">
                                        Guru: {{ $sesi->guru->nama }}
                                    </p>

                                    <p class="text-xs text-slate-400 mt-2">
                                        Mulai:
                                        {{ $sesi->mulai_sesi->format('d M Y, H:i') }}
                                    </p>
                                </div>

                                <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                    Aktif
                                </span>

                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10">
                            <p class="text-slate-400 text-sm">
                                Belum ada sesi absensi yang aktif.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>
            <footer class="text-center text-xs text-slate-400 mt-10">
                Sistem Absensi Sekolah &copy; {{ date('Y') }}
            </footer>
        </div>
    </main>
</div>

</body>
</html>
