<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Absensi Mapel | Guru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100">
<div class="flex min-h-screen flex-col md:flex-row">
    @include('layouts.guru.sidebar')

    <main class="min-w-0 flex-1 p-5 md:p-8">
        <div class="mx-auto max-w-7xl">
            <header class="mb-6">
                <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Panel guru</p>
                <h1 class="mt-1 text-2xl font-bold text-slate-900">Laporan Absensi Mapel</h1>
                <p class="mt-1 text-sm text-slate-600">Riwayat sesi dan kehadiran siswa pada kelas yang Anda ajar.</p>
            </header>

            <form method="GET" action="{{ route('guru.laporan-absensi-mapel.index') }}"
                  class="mb-5 grid gap-3 rounded-xl bg-white p-4 shadow-sm sm:grid-cols-2 xl:grid-cols-5">
                <label class="grid gap-1 text-sm font-medium text-slate-700">
                    Dari tanggal
                    <input type="date" name="tanggal_mulai" value="{{ $filters['tanggal_mulai'] ?? '' }}" class="rounded-lg border border-slate-300 px-3 py-2">
                </label>
                <label class="grid gap-1 text-sm font-medium text-slate-700">
                    Sampai tanggal
                    <input type="date" name="tanggal_selesai" value="{{ $filters['tanggal_selesai'] ?? '' }}" class="rounded-lg border border-slate-300 px-3 py-2">
                </label>
                <label class="grid gap-1 text-sm font-medium text-slate-700">
                    Kelas
                    <select name="kelas_id" class="rounded-lg border border-slate-300 bg-white px-3 py-2">
                        <option value="">Semua kelas</option>
                        @foreach($kelas as $item)
                            <option value="{{ $item->id }}" @selected((string) ($filters['kelas_id'] ?? '') === (string) $item->id)>{{ $item->nama_kelas }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="grid gap-1 text-sm font-medium text-slate-700">
                    Mata pelajaran
                    <select name="mapel" class="rounded-lg border border-slate-300 bg-white px-3 py-2">
                        <option value="">Semua mapel</option>
                        @foreach($mapelList as $mapel)
                            <option value="{{ $mapel }}" @selected(($filters['mapel'] ?? '') === $mapel)>{{ $mapel }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 rounded-lg bg-blue-700 px-4 py-2 font-semibold text-white hover:bg-blue-800">Filter</button>
                    <a href="{{ route('guru.laporan-absensi-mapel.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-slate-700 hover:bg-slate-50">Reset</a>
                </div>
            </form>

            <section class="overflow-hidden rounded-xl bg-white shadow-sm">
                <div class="border-b border-slate-200 p-5">
                    <h2 class="font-bold text-slate-900">Riwayat sesi mapel</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $sesi->total() }} sesi ditemukan. Siswa tanpa catatan kehadiran ditandai alpa.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="px-5 py-3">Tanggal / Waktu</th>
                                <th class="px-5 py-3">Mata Pelajaran</th>
                                <th class="px-5 py-3">Kelas</th>
                                <th class="px-5 py-3 text-center">Hadir</th>
                                <th class="px-5 py-3 text-center">Izin</th>
                                <th class="px-5 py-3 text-center">Sakit</th>
                                <th class="px-5 py-3 text-center">Alpa</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($sesi as $item)
                                <tr class="hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <p class="font-medium text-slate-900">{{ $item->mulai_sesi?->format('d-m-Y') ?? '-' }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $item->mulai_sesi?->format('H:i') ?? '-' }}</p>
                                    </td>
                                    <td class="px-5 py-4 font-semibold text-slate-900">{{ $item->mapel }}</td>
                                    <td class="px-5 py-4">{{ $item->kelas?->nama_kelas ?? '-' }}</td>
                                    <td class="px-5 py-4 text-center text-emerald-700">{{ $item->hadir_count }}</td>
                                    <td class="px-5 py-4 text-center text-amber-700">{{ $item->izin_count }}</td>
                                    <td class="px-5 py-4 text-center text-blue-700">{{ $item->sakit_count }}</td>
                                    <td class="px-5 py-4 text-center text-rose-700">{{ max(0, ($item->kelas?->siswa_count ?? 0) - $item->absensi_count) }}</td>
                                    <td class="px-5 py-4 text-right">
                                        <a href="{{ route('guru.laporan-absensi-mapel.detail', $item) }}" class="inline-flex rounded-lg bg-blue-50 px-3 py-2 font-semibold text-blue-700 hover:bg-blue-100">Rincian</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="px-5 py-12 text-center text-slate-500">Belum ada sesi mapel yang sesuai dengan filter.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-slate-200 p-4">{{ $sesi->links() }}</div>
            </section>
        </div>
    </main>
</div>
</body>
</html>
