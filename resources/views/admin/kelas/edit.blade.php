<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kelas - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
<div class="flex min-h-screen flex-col md:flex-row">
    @include('layouts.admin.sidebar')
    <main class="flex-1 min-w-0 p-5 md:p-8">
        <div class="max-w-3xl mx-auto">
            <div class="mb-8">
                <a href="{{ route('admin.kelas.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">&larr; Kembali ke Data Kelas</a>
                <h1 class="text-2xl font-bold text-slate-800 mt-3">Edit Kelas</h1>
                <p class="text-slate-500 mt-1">Perbarui nama kelas dan guru wali kelas.</p>
            </div>
            @if($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5" role="alert">
                    <p class="font-semibold">Data belum dapat disimpan.</p>
                    <ul class="list-disc pl-5 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            <form action="{{ route('admin.kelas.update', $kelas->id) }}" method="POST" class="bg-white rounded-xl shadow-sm p-5 md:p-7 space-y-5">
                @csrf
                @method('PUT')
                <div>
                    <label for="nama_kelas" class="block text-sm font-semibold text-slate-700 mb-2">Nama kelas</label>
                    <input id="nama_kelas" name="nama_kelas" type="text" value="{{ old('nama_kelas', $kelas->nama_kelas) }}" maxlength="50" required autofocus
                           class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_kelas') border-red-500 @enderror">
                    @error('nama_kelas')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="guru_id" class="block text-sm font-semibold text-slate-700 mb-2">Guru wali kelas <span class="font-normal text-slate-500">(opsional)</span></label>
                    <select id="guru_id" name="guru_id" class="w-full border border-slate-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('guru_id') border-red-500 @enderror">
                        <option value="">Belum ditentukan</option>
                        @foreach($guru as $item)
                            <option value="{{ $item->id }}" @selected((string) old('guru_id', $kelas->guru_id) === (string) $item->id)>{{ $item->nama }} ({{ $item->nip }})</option>
                        @endforeach
                    </select>
                    @error('guru_id')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    @if($guru->isEmpty())<p class="text-sm text-slate-500 mt-1">Belum ada data guru. Anda dapat menetapkan wali kelas nanti.</p>@endif
                </div>
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-2">
                    <a href="{{ route('admin.kelas.index') }}" class="border border-slate-300 text-slate-700 px-5 py-3 rounded-lg font-semibold text-center hover:bg-slate-50">Batal</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </main>
</div>
</body>
</html>
