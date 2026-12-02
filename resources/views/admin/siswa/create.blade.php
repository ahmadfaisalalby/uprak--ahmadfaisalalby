<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">

<div class="flex min-h-screen flex-col md:flex-row">

    @include('layouts.admin.sidebar')

    <main class="flex-1 min-w-0 p-5 md:p-8">
        <div class="max-w-3xl mx-auto">
            <div class="mb-8">
                <a href="{{ route('admin.siswa.index') }}"
                   class="text-sm font-medium text-blue-600 hover:text-blue-700">
                    &larr; Kembali ke Data Siswa
                </a>
                <h1 class="text-2xl font-bold text-slate-800 mt-3">
                    Tambah Siswa
                </h1>
                <p class="text-slate-500 mt-1">
                    Isi data siswa dan orang tua yang akan menerima akun portal.
                </p>
            </div>

            @if($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5" role="alert">
                    <p class="font-semibold">Data belum dapat disimpan.</p>
                    <ul class="list-disc pl-5 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.siswa.store') }}" method="POST"
                  class="bg-white rounded-xl shadow-sm p-5 md:p-7 space-y-5">
                @csrf

                <div>
                    <label for="nama" class="block text-sm font-semibold text-slate-700 mb-2">
                        Nama siswa
                    </label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama') }}"
                           maxlength="100" required autocomplete="name"
                           class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama') border-red-500 @enderror">
                    @error('nama')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="nis" class="block text-sm font-semibold text-slate-700 mb-2">
                            NIS
                        </label>
                        <input id="nis" name="nis" type="text" value="{{ old('nis') }}"
                               maxlength="30" required autocomplete="off"
                               class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nis') border-red-500 @enderror">
                        @error('nis')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="nama_ortu" class="block text-sm font-semibold text-slate-700 mb-2">Nama orang tua</label>
                        <input id="nama_ortu" name="nama_ortu" type="text" value="{{ old('nama_ortu') }}" maxlength="60" required autocomplete="name"
                               class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_ortu') border-red-500 @enderror">
                        @error('nama_ortu')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="no_ortu" class="block text-sm font-semibold text-slate-700 mb-2">Nomor WhatsApp orang tua</label>
                        <input id="no_ortu" name="no_ortu" type="tel" value="{{ old('no_ortu') }}" maxlength="20" required autocomplete="tel"
                               class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('no_ortu') border-red-500 @enderror">
                        @error('no_ortu')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="jenis_kelamin" class="block text-sm font-semibold text-slate-700 mb-2">
                            Jenis kelamin
                        </label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required
                                class="w-full border border-slate-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('jenis_kelamin') border-red-500 @enderror">
                            <option value="">Pilih jenis kelamin</option>
                            <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                            <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kelas_id" class="block text-sm font-semibold text-slate-700 mb-2">
                            Kelas
                        </label>
                        <select id="kelas_id" name="kelas_id" required
                                class="w-full border border-slate-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kelas_id') border-red-500 @enderror">
                            <option value="">Pilih kelas</option>
                            @foreach($kelas as $item)
                                <option value="{{ $item->id }}" @selected((string) old('kelas_id') === (string) $item->id)>
                                    {{ $item->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                        @error('kelas_id')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <p class="text-sm text-slate-500">
                    Sistem membuat kode login orang tua otomatis. Kode tersebut juga menjadi password awal dan wajib diganti saat pertama masuk.
                </p>

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-2">
                    <a href="{{ route('admin.siswa.index') }}"
                       class="border border-slate-300 text-slate-700 px-5 py-3 rounded-lg font-semibold text-center hover:bg-slate-50">
                        Batal
                    </a>
                    <button type="submit"
                            @disabled($kelas->isEmpty())
                            class="bg-blue-600 hover:bg-blue-700 disabled:bg-slate-400 disabled:cursor-not-allowed text-white px-5 py-3 rounded-lg font-semibold">
                        Simpan Siswa
                    </button>
                </div>
            </form>

            @if($kelas->isEmpty())
                <p class="bg-amber-100 text-amber-800 p-4 rounded-lg mt-5">
                    Belum ada kelas. Tambahkan data kelas terlebih dahulu sebelum menyimpan siswa.
                </p>
            @endif
        </div>
    </main>

</div>

</body>
</html>
