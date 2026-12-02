<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">

<div class="flex min-h-screen flex-col md:flex-row">

    @include('layouts.admin.sidebar')

    <main class="flex-1 min-w-0 p-5 md:p-8">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">Data Guru</h1>
                    <p class="text-slate-500 mt-1">Kelola data guru dan akun login sekolah.</p>
                </div>

                <a href="{{ route('admin.guru.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold text-center">
                    + Tambah Guru
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5" role="alert">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm p-5 mb-6">
                <form action="{{ route('admin.guru.index') }}" method="GET"
                      class="flex flex-col sm:flex-row gap-3">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari NIP, nama, atau username..."
                           class="flex-1 border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="submit"
                            class="bg-slate-800 hover:bg-slate-900 text-white px-6 py-3 rounded-lg">
                        Cari
                    </button>
                    <a href="{{ route('admin.guru.index') }}"
                       class="border border-slate-300 px-6 py-3 rounded-lg text-center hover:bg-slate-50">
                        Reset
                    </a>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-200">
                    <h2 class="font-bold text-slate-800">Daftar Guru</h2>
                    <p class="text-sm text-slate-500 mt-1">Total hasil: {{ $guru->total() }} guru</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="px-5 py-4">No</th>
                                <th class="px-5 py-4">NIP</th>
                                <th class="px-5 py-4">Nama Guru</th>
                                <th class="px-5 py-4">Username</th>
                                <th class="px-5 py-4">Jenis Kelamin</th>
                                <th class="px-5 py-4">No. Telepon</th>
                                <th class="px-5 py-4">Alamat</th>
                                <th class="px-5 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($guru as $index => $item)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-4">{{ $guru->firstItem() + $index }}</td>
                                    <td class="px-5 py-4 font-medium">{{ $item->nip }}</td>
                                    <td class="px-5 py-4 font-semibold text-slate-800">{{ $item->nama }}</td>
                                    <td class="px-5 py-4">{{ $item->user->username ?? '-' }}</td>
                                    <td class="px-5 py-4">
                                        {{ $item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </td>
                                    <td class="px-5 py-4">{{ $item->no_telp ?? '-' }}</td>
                                    <td class="px-5 py-4 max-w-xs truncate" title="{{ $item->alamat }}">
                                        {{ $item->alamat ?: '-' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('admin.guru.edit', $item->id) }}"
                                               class="bg-amber-100 text-amber-700 px-3 py-2 rounded-lg hover:bg-amber-200">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.guru.destroy', $item->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus guru ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="bg-red-100 text-red-700 px-3 py-2 rounded-lg hover:bg-red-200">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-5 py-12 text-center text-slate-500">
                                        Belum ada data guru.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-5 border-t border-slate-200">
                    {{ $guru->links() }}
                </div>
            </div>
        </div>
    </main>

</div>

</body>
</html>
