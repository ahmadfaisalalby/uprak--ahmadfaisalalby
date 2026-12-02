<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Absensi - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
<div class="flex min-h-screen flex-col md:flex-row">
    @include('layouts.admin.sidebar')

    <main class="flex-1 min-w-0 p-5 md:p-8">
        <div class="max-w-7xl mx-auto">
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-slate-800">Laporan Absensi Mapel</h1>
                <p class="text-slate-500 mt-1">Cari dan tinjau catatan absensi siswa beserta bukti dan status verifikasinya.</p>
            </div>

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5" role="status">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5" role="alert">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5" role="alert">
                    <ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <form method="GET" action="{{ route('admin.absensi.index') }}"
                  class="bg-white p-5 rounded-xl shadow-sm mb-6 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-3">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama, NIS, atau kelas"
                       class="border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                       class="border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <select name="status" class="border border-slate-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua status</option>
                    <option value="hadir" @selected(request('status') === 'hadir')>Hadir</option>
                    <option value="terlambat" @selected(request('status') === 'terlambat')>Terlambat</option>
                    <option value="izin" @selected(request('status') === 'izin')>Izin</option>
                    <option value="sakit" @selected(request('status') === 'sakit')>Sakit</option>
                </select>
                <select name="status_verifikasi" class="border border-slate-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua verifikasi</option>
                    <option value="menunggu" @selected(request('status_verifikasi') === 'menunggu')>Menunggu</option>
                    <option value="diterima" @selected(request('status_verifikasi') === 'diterima')>Diterima</option>
                    <option value="ditolak" @selected(request('status_verifikasi') === 'ditolak')>Ditolak</option>
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-4 py-3 font-semibold">Filter</button>
                    <a href="{{ route('admin.absensi.index') }}" class="border border-slate-300 hover:bg-slate-50 rounded-lg px-4 py-3 text-center">Reset</a>
                </div>
            </form>

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-200">
                    <h2 class="font-bold text-slate-800">Riwayat Absensi</h2>
                    <p class="text-sm text-slate-500 mt-1">Total hasil: {{ $absensi->total() }} catatan</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="px-5 py-4">Tanggal / Waktu</th>
                                <th class="px-5 py-4">Siswa</th>
                                <th class="px-5 py-4">Kelas</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4">Verifikasi</th>
                                <th class="px-5 py-4 text-center">Detail</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($absensi as $item)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <p class="font-medium text-slate-800">{{ $item->tanggal?->format('d-m-Y') ?? '-' }}</p>
                                        <p class="text-xs text-slate-500 mt-1">{{ $item->waktu_absensi?->format('H:i:s') ?? '-' }}</p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-slate-800">{{ $item->siswa->nama ?? '-' }}</p>
                                        <p class="text-xs text-slate-500 mt-1">NIS: {{ $item->siswa->nis ?? '-' }}</p>
                                    </td>
                                    <td class="px-5 py-4">{{ $item->siswa->kelas->nama_kelas ?? '-' }}</td>
                                    <td class="px-5 py-4 capitalize">{{ $item->status }}</td>
                                    <td class="px-5 py-4">
                                        @php
                                            $verificationClasses = match ($item->status_verifikasi) {
                                                'diterima' => 'bg-green-100 text-green-700',
                                                'ditolak' => 'bg-red-100 text-red-700',
                                                default => 'bg-amber-100 text-amber-700',
                                            };
                                        @endphp
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $verificationClasses }}">
                                            {{ ucfirst($item->status_verifikasi ?? 'menunggu') }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <a href="{{ route('admin.absensi.show', $item->id) }}" class="inline-flex bg-blue-50 text-blue-700 hover:bg-blue-100 px-3 py-2 rounded-lg font-semibold">
                                            Lihat Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-12 text-center text-slate-500">Tidak ada catatan absensi yang cocok dengan filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-5 border-t border-slate-200">{{ $absensi->links() }}</div>
            </div>
        </div>
    </main>
</div>
</body>
</html>
