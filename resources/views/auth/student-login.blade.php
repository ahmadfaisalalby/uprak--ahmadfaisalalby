<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa | Sistem Absensi Sekolah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-50">
    <main class="flex min-h-screen items-center justify-center p-5">
        <div class="grid w-full max-w-5xl overflow-hidden rounded-3xl bg-white shadow-xl md:grid-cols-2">
            <section class="hidden flex-col justify-between bg-slate-900 p-12 text-white md:flex">
                <div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-xl font-bold">A</div>
                        <div>
                            <h1 class="text-lg font-bold">ABSENSI SEKOLAH</h1>
                            <p class="text-xs text-slate-400">Portal Siswa</p>
                        </div>
                    </div>
                    <div class="mt-24">
                        <span class="text-sm font-semibold uppercase tracking-widest text-blue-400">Absensi mata pelajaran</span>
                        <h2 class="mt-4 text-4xl font-extrabold leading-tight">Masuk kelas, absen dengan wajah.</h2>
                        <p class="mt-6 leading-relaxed text-slate-400">Gunakan nama dan NIS yang terdaftar di sekolah untuk melanjutkan ke sesi mapel.</p>
                    </div>
                </div>
                <p class="border-t border-slate-700 pt-6 text-xs text-slate-500">© {{ date('Y') }} Sistem Absensi Sekolah.</p>
            </section>

            <section class="relative flex flex-col justify-center p-8 sm:p-12 lg:p-14">
                <a href="{{ route('login') }}" class="absolute right-5 top-5 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 sm:right-8 sm:top-8">
                    Login Pengguna Lain
                </a>

                <div class="mx-auto w-full max-w-sm">
                    <div class="mb-10">
                        <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-blue-600 text-xl font-bold text-white md:hidden">A</div>
                        <p class="text-sm font-semibold text-blue-600">PORTAL SISWA</p>
                        <h2 class="mt-2 text-3xl font-bold text-slate-900">Login Siswa</h2>
                        <p class="mt-2 text-sm text-slate-500">Masukkan nama dan NIS sesuai data siswa di sekolah.</p>
                    </div>

                    @if (session('success'))
                        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('login.process') }}" method="POST" class="space-y-5">
                        @csrf
                        <div>
                            <label for="nama_siswa" class="mb-2 block text-sm font-semibold text-slate-700">Nama siswa</label>
                            <input type="text" name="nama_siswa" id="nama_siswa" value="{{ old('nama_siswa') }}" placeholder="Nama sesuai data sekolah" required autofocus autocomplete="name" class="w-full rounded-xl border border-slate-200 px-4 py-3.5 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                        </div>
                        <div>
                            <label for="nis" class="mb-2 block text-sm font-semibold text-slate-700">NIS</label>
                            <input type="text" name="nis" id="nis" value="{{ old('nis') }}" placeholder="NIS terdaftar" required autocomplete="username" class="w-full rounded-xl border border-slate-200 px-4 py-3.5 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                        </div>
                        <button type="submit" class="w-full rounded-xl bg-blue-600 py-3.5 text-sm font-semibold text-white shadow-lg shadow-blue-100 transition hover:bg-blue-700">
                            Masuk sebagai siswa
                        </button>
                    </form>

                    <p class="mt-10 text-center text-xs text-slate-400">Data login dicocokkan dengan nama dan NIS yang sudah terdaftar.</p>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
