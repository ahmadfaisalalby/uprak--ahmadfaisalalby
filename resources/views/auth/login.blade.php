
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Absensi Sekolah</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-slate-50">

    <main class="min-h-screen flex items-center justify-center p-5">

        <div class="w-full max-w-5xl bg-white rounded-3xl shadow-xl overflow-hidden grid md:grid-cols-2">

            <!-- PANEL KIRI -->
            <section class="hidden md:flex flex-col justify-between bg-slate-900 text-white p-12">

                <div>
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl bg-blue-600 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="17" rx="2"/>
                                <path d="M16 2v4M8 2v4M3 10h18"/>
                                <path d="m9 16 2 2 4-4"/>
                            </svg>
                        </div>

                        <div>
                            <h1 class="font-bold text-lg">ABSENSI SEKOLAH</h1>
                            <p class="text-slate-400 text-xs">Digital Attendance System</p>
                        </div>
                    </div>

                    <div class="mt-24">
                        <span class="text-blue-400 text-sm font-semibold tracking-widest uppercase">
                            Sistem Informasi Sekolah
                        </span>

                        <h2 class="text-4xl font-extrabold leading-tight mt-4">
                            Kehadiran lebih mudah, sekolah lebih terorganisir.
                        </h2>

                        <p class="text-slate-400 leading-relaxed mt-6">
                            Sistem absensi digital berbasis pengenalan wajah
                            untuk membantu pengelolaan kehadiran
                            siswa secara praktis dan terintegrasi.
                        </p>
                    </div>
                </div>

                <div class="border-t border-slate-700 pt-6">
                    <p class="text-slate-500 text-xs">
                        © {{ date('Y') }} Sistem Absensi Sekolah.
                        All rights reserved.
                    </p>
                </div>

            </section>

            <!-- PANEL KANAN -->
            <section class="relative p-8 sm:p-12 lg:p-14 flex flex-col justify-center">
                <a href="{{ route('login.siswa') }}" class="absolute right-5 top-5 rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100 sm:right-8 sm:top-8">
                    Login Siswa
                </a>

                <div class="max-w-sm w-full mx-auto">

                    <div class="mb-10">
                        <div class="md:hidden w-12 h-12 rounded-xl bg-blue-600 text-white flex items-center justify-center mb-6">
                            <span class="font-bold text-xl">A</span>
                        </div>

                        <p class="text-blue-600 font-semibold text-sm">
                            SELAMAT DATANG
                        </p>

                        <h2 class="text-3xl font-bold text-slate-900 mt-2">
                            Masuk ke akun
                        </h2>

                        <p class="text-slate-500 mt-2 text-sm">
                            Masukkan username dan password untuk melanjutkan.
                        </p>
                    </div>

                    <!-- Pesan sukses -->
                    @if (session('success'))
                        <div class="mb-5 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Pesan error -->
                    @if ($errors->any())
                        <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('login.process') }}" method="POST" class="space-y-5">

                        @csrf

                        <div>
                            <label for="username" class="block text-sm font-semibold text-slate-700 mb-2">
                                Username
                            </label>

                            <input
                                type="text"
                                name="username"
                                id="username"
                                value="{{ old('username') }}"
                                placeholder="Masukkan username"
                                required
                                autofocus
                                autocomplete="username"
                                class="w-full px-4 py-3.5 rounded-xl border border-slate-200 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm"
                            >
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Masukkan password"
                                required
                                autocomplete="current-password"
                                class="w-full px-4 py-3.5 rounded-xl border border-slate-200 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-sm"
                            >
                        </div>

                        <button
                            type="submit"
                            class="w-full py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm transition shadow-lg shadow-blue-100"
                        >
                            Masuk ke Sistem
                        </button>

                    </form>

                    <p class="text-center text-xs text-slate-400 mt-10">
                        Gunakan akun yang telah diberikan oleh administrator sekolah.
                    </p>

                </div>

            </section>

        </div>

    </main>

</body>
</html>
