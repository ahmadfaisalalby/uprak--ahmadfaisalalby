<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Guru - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
<div class="flex min-h-screen flex-col md:flex-row">
    @include('layouts.admin.sidebar')
    <main class="flex-1 min-w-0 p-5 md:p-8">
        <div class="max-w-3xl mx-auto">
            <div class="mb-8">
                <a href="{{ route('admin.guru.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">&larr; Kembali ke Data Guru</a>
                <h1 class="text-2xl font-bold text-slate-800 mt-3">Edit Guru</h1>
                <p class="text-slate-500 mt-1">Perbarui data dan username akun guru.</p>
            </div>
            @if($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5" role="alert">
                    <p class="font-semibold">Data belum dapat disimpan.</p>
                    <ul class="list-disc pl-5 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            <form action="{{ route('admin.guru.update', $guru->id) }}" method="POST" class="bg-white rounded-xl shadow-sm p-5 md:p-7 space-y-5">
                @csrf
                @method('PUT')
                <div>
                    <label for="nama" class="block text-sm font-semibold text-slate-700 mb-2">Nama guru</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama', $guru->nama) }}" maxlength="60" required autocomplete="name" class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama') border-red-500 @enderror">
                    @error('nama')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="nip" class="block text-sm font-semibold text-slate-700 mb-2">NIP</label>
                        <input id="nip" name="nip" type="text" value="{{ old('nip', $guru->nip) }}" maxlength="18" required autocomplete="off" class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nip') border-red-500 @enderror">
                        @error('nip')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="username" class="block text-sm font-semibold text-slate-700 mb-2">Username</label>
                        <input id="username" name="username" type="text" value="{{ old('username', $guru->user->username) }}" maxlength="60" required autocomplete="username" class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('username') border-red-500 @enderror">
                        @error('username')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="jenis_kelamin" class="block text-sm font-semibold text-slate-700 mb-2">Jenis kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required class="w-full border border-slate-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('jenis_kelamin') border-red-500 @enderror">
                            <option value="">Pilih jenis kelamin</option>
                            <option value="L" @selected(old('jenis_kelamin', $guru->jenis_kelamin) === 'L')>Laki-laki</option>
                            <option value="P" @selected(old('jenis_kelamin', $guru->jenis_kelamin) === 'P')>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="no_telp" class="block text-sm font-semibold text-slate-700 mb-2">No. telepon</label>
                        <input id="no_telp" name="no_telp" type="tel" value="{{ old('no_telp', $guru->no_telp) }}" maxlength="20" required autocomplete="tel" class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('no_telp') border-red-500 @enderror">
                        @error('no_telp')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label for="alamat" class="block text-sm font-semibold text-slate-700 mb-2">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3" maxlength="255" required autocomplete="street-address" class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('alamat') border-red-500 @enderror">{{ old('alamat', $guru->alamat) }}</textarea>
                    @error('alamat')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-2">
                    <a href="{{ route('admin.guru.index') }}" class="border border-slate-300 text-slate-700 px-5 py-3 rounded-lg font-semibold text-center hover:bg-slate-50">Batal</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </main>
</div>
</body>
</html>
