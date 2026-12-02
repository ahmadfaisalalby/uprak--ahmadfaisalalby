
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Absensi - Guru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100">

<div class="flex min-h-screen flex-col md:flex-row">

    {{-- SIDEBAR GURU --}}
    @include('layouts.guru.sidebar')

    {{-- KONTEN UTAMA --}}
    <main class="flex-1 min-w-0 p-5 md:p-8">

        <div class="max-w-7xl mx-auto">

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-slate-800">
                    Verifikasi Absensi
                </h1>

                <p class="text-slate-500 mt-1">
                    Pengajuan izin dan sakit siswa kelas Anda.
                </p>
            </div>

            {{-- NOTIFIKASI --}}
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                    {{ session('error') }}
                </div>
            @endif

            {{-- FILTER --}}
            <form method="GET"
                  action="{{ route('guru.verifikasi.index') }}"
                  class="bg-white p-5 rounded-xl shadow-sm mb-6 grid grid-cols-1 md:grid-cols-3 gap-3">

                <select name="status_verifikasi"
                        class="border rounded-lg px-4 py-3">

                    <option value="">Semua Verifikasi</option>

                    <option value="menunggu"
                        @selected(request('status_verifikasi') === 'menunggu')>
                        Menunggu
                    </option>

                    <option value="diterima"
                        @selected(request('status_verifikasi') === 'diterima')>
                        Diterima
                    </option>

                    <option value="ditolak"
                        @selected(request('status_verifikasi') === 'ditolak')>
                        Ditolak
                    </option>

                </select>

                <input type="date"
                       name="tanggal"
                       value="{{ request('tanggal') }}"
                       class="border rounded-lg px-4 py-3">

                <div class="flex gap-2">
                    <button type="submit"
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-5 py-3">
                        Filter
                    </button>

                    <a href="{{ route('guru.verifikasi.index') }}"
                       class="bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg px-4 py-3">
                        Reset
                    </a>
                </div>

            </form>

            {{-- TABEL PENGAJUAN --}}
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">

                <div class="p-5 border-b">
                    <h2 class="font-semibold text-slate-700">
                        Daftar Pengajuan Absensi
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Total pengajuan: {{ $pengajuan->total() }} catatan
                    </p>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="p-4">No</th>
                                <th class="p-4">Tanggal</th>
                                <th class="p-4">Nama Siswa</th>
                                <th class="p-4">Kelas</th>
                                <th class="p-4">Jenis</th>
                                <th class="p-4">Verifikasi</th>
                                <th class="p-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">

                            @forelse($pengajuan as $index => $item)

                                <tr class="hover:bg-slate-50">

                                    <td class="p-4">
                                        {{ $pengajuan->firstItem() + $index }}
                                    </td>

                                    <td class="p-4">
                                        {{ $item->tanggal?->format('d-m-Y') }}
                                    </td>

                                    <td class="p-4 font-semibold text-slate-800">
                                        {{ $item->siswa->nama ?? '-' }}
                                    </td>

                                    <td class="p-4">
                                        {{ $item->siswa->kelas->nama_kelas ?? '-' }}
                                    </td>

                                    <td class="p-4 capitalize">
                                        {{ $item->status }}
                                    </td>

                                    <td class="p-4">

                                        @if($item->status_verifikasi === 'menunggu')

                                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-semibold">
                                                Menunggu
                                            </span>

                                        @elseif($item->status_verifikasi === 'diterima')

                                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                                Diterima
                                            </span>

                                        @else

                                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">
                                                Ditolak
                                            </span>

                                        @endif

                                    </td>

                                    <td class="p-4">

                                        <a href="{{ route('guru.verifikasi.detail', $item->id) }}"
                                           class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg inline-block">
                                            Detail
                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7"
                                        class="p-10 text-center text-slate-500">
                                        Belum ada pengajuan absensi.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="p-5 border-t">
                    {{ $pengajuan->links() }}
                </div>

            </div>

        </div>

    </main>

</div>

</body>
</html>
