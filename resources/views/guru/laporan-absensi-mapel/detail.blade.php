<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rincian Absensi Mapel | Guru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100">
<div class="flex min-h-screen flex-col md:flex-row">
    @include('layouts.guru.sidebar')

    <main class="min-w-0 flex-1 p-5 md:p-8">
        <div class="mx-auto max-w-7xl">
            <a href="{{ route('guru.laporan-absensi-mapel.index') }}" class="mb-4 inline-flex text-sm font-semibold text-blue-700 hover:text-blue-900">&larr; Kembali ke laporan</a>

            <header class="mb-6 rounded-xl bg-white p-5 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Rincian sesi</p>
                <h1 class="mt-1 text-2xl font-bold text-slate-900">{{ $sesiAbsensi->mapel }}</h1>
                <p class="mt-1 text-sm text-slate-600">
                    {{ $sesiAbsensi->kelas?->nama_kelas ?? '-' }}
                    <span class="px-1">&middot;</span>
                    {{ $sesiAbsensi->mulai_sesi?->format('d-m-Y H:i') ?? '-' }}
                    @if($sesiAbsensi->selesai_sesi)
                        <span class="px-1">&ndash;</span>{{ $sesiAbsensi->selesai_sesi->format('H:i') }}
                    @endif
                </p>
                <div class="mt-4 flex flex-wrap gap-2 text-sm">
                    <span class="rounded-full bg-emerald-50 px-3 py-1 font-semibold text-emerald-700">Hadir {{ $sesiAbsensi->hadir_count }}</span>
                    <span class="rounded-full bg-amber-50 px-3 py-1 font-semibold text-amber-700">Izin {{ $sesiAbsensi->izin_count }}</span>
                    <span class="rounded-full bg-blue-50 px-3 py-1 font-semibold text-blue-700">Sakit {{ $sesiAbsensi->sakit_count }}</span>
                    <span class="rounded-full bg-rose-50 px-3 py-1 font-semibold text-rose-700">Alpa {{ max(0, ($sesiAbsensi->kelas?->siswa_count ?? 0) - $sesiAbsensi->absensi_count) }}</span>
                </div>
            </header>

            <form method="GET" action="{{ route('guru.laporan-absensi-mapel.detail', $sesiAbsensi) }}" class="mb-5 flex flex-wrap gap-2 rounded-xl bg-white p-4 shadow-sm">
                <label for="search-student" class="sr-only">Cari nama atau NIS siswa</label>
                <input id="search-student" type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIS siswa" class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2">
                <button type="submit" class="rounded-lg bg-blue-700 px-4 py-2 font-semibold text-white hover:bg-blue-800">Cari</button>
                <a href="{{ route('guru.laporan-absensi-mapel.detail', $sesiAbsensi) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-slate-700 hover:bg-slate-50">Reset</a>
            </form>

            <section class="overflow-hidden rounded-xl bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="px-5 py-3">No</th>
                                <th class="px-5 py-3">Nama Siswa</th>
                                <th class="px-5 py-3">NIS</th>
                                <th class="px-5 py-3">Waktu</th>
                                <th class="px-5 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($siswa as $index => $item)
                                @php($absensi = $item->absensi->first())
                                @php($status = $absensi?->status ?? 'alpa')
                                <tr>
                                    <td class="px-5 py-4 text-slate-500">{{ $siswa->firstItem() + $index }}</td>
                                    <td class="px-5 py-4 font-semibold text-slate-900">{{ $item->nama }}</td>
                                    <td class="px-5 py-4">{{ $item->nis }}</td>
                                    <td class="px-5 py-4">{{ $absensi?->waktu_absensi?->format('H:i:s') ?? '-' }}</td>
                                    <td class="px-5 py-4">
                                        @php($statusClasses = match ($status) {
                                            'hadir' => 'bg-emerald-50 text-emerald-700',
                                            'izin' => 'bg-amber-50 text-amber-700',
                                            'sakit' => 'bg-blue-50 text-blue-700',
                                            default => 'bg-rose-50 text-rose-700',
                                        })
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses }}">{{ ucfirst($status) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-12 text-center text-slate-500">Tidak ada siswa yang cocok dengan pencarian.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-slate-200 p-4">{{ $siswa->links() }}</div>
            </section>
        </div>
    </main>
</div>
</body>
</html>
