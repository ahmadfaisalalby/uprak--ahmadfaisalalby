<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password - E-Absensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-5">
    <main class="w-full max-w-lg bg-white rounded-2xl shadow-sm p-6 md:p-8">
        <a href="{{ match(auth()->user()->role) { 'admin' => route('admin.dashboard'), 'guru' => route('guru.dashboard'), 'orang_tua' => route('orangtua.dashboard'), default => route('absensi.mapel') } }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">
            &larr; Kembali
        </a>

        <h1 class="text-2xl font-bold text-slate-800 mt-5">Ganti Password</h1>
        <p class="text-slate-500 mt-2">
            Akun ini dibuat oleh admin. Password hanya dapat diganti satu kali.
            Pastikan password baru tersimpan dengan aman.
        </p>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mt-5" role="alert">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="mt-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-2">Password saat ini</label>
                <input id="current_password" name="current_password" type="password" required autocomplete="current-password"
                       class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('current_password') border-red-500 @enderror">
                @error('current_password')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Password baru</label>
                <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"
                       class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('password') border-red-500 @enderror">
                <p class="text-xs text-slate-500 mt-1">Minimal 8 karakter.</p>
                @error('password')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-2">Konfirmasi password baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password"
                       class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold">
                Ganti Password (Kesempatan Sekali)
            </button>
        </form>
    </main>
</body>
</html>
