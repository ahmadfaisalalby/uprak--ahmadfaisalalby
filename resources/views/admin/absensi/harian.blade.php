<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Absensi - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
<div class="flex min-h-screen flex-col md:flex-row">
    @include('layouts.admin.sidebar')
    <main class="min-w-0 flex-1 p-5 md:p-8">
        <header class="mb-6 flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Rekap harian siswa</p>
                <h1 class="mt-1 text-2xl font-bold text-slate-900">Laporan Absensi</h1>
                <p class="mt-1 text-sm text-slate-500">Pantau kehadiran masuk dan pulang, ubah status, atau hubungi orang tua.</p>
            </div>
            <div class="no-print flex flex-wrap gap-2">
                <a href="{{ route('admin.absensi.daily.export', request()->query()) }}" class="rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">Export Excel</a>
                <a href="{{ route('admin.absensi.daily.print', request()->query()) }}" target="_blank" class="rounded-lg border border-blue-200 bg-white px-4 py-2.5 text-sm font-semibold text-blue-800 hover:bg-blue-50">Print / Simpan PDF</a>
            </div>
        </header>

        @if(session('success'))
            <div class="no-print mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-green-800">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="no-print mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-red-800">{{ session('error') }}</div>
        @endif

        <form method="GET" action="{{ route('admin.absensi.daily') }}" class="no-print mb-5 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-2 xl:grid-cols-[minmax(220px,1fr)_190px_200px_auto_auto]">
            <label class="sr-only" for="attendance-search">Cari siswa</label>
            <input id="attendance-search" type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIS" class="min-w-0 rounded-lg border border-slate-300 px-3 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            <label class="grid gap-1 text-xs font-semibold text-slate-600">Tanggal
                <input type="date" name="tanggal" value="{{ $tanggal }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-normal">
            </label>
            <label class="grid gap-1 text-xs font-semibold text-slate-600">Kelas
                <select name="kelas_id" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-normal">
                    <option value="">Semua kelas</option>
                    @foreach($kelas as $itemKelas)
                        <option value="{{ $itemKelas->id }}" @selected((string) request('kelas_id') === (string) $itemKelas->id)>{{ $itemKelas->nama_kelas }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" class="self-end rounded-lg bg-blue-700 px-4 py-2.5 font-semibold text-white hover:bg-blue-800">Cari / Filter</button>
            <a href="{{ route('admin.absensi.daily') }}" class="self-end rounded-lg border border-slate-300 px-4 py-2.5 text-center font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
        </form>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 p-5">
                <h2 class="font-bold text-slate-900">Kehadiran {{ \Illuminate\Support\Carbon::parse($tanggal)->format('d/m/Y') }}</h2>
                <p class="mt-1 text-sm text-slate-500">Siswa ditampilkan: {{ $absensiHarian->total() }}
                    @if($holidayName)
                        · Hari libur: {{ $holidayName }}. Siswa tanpa catatan tidak dihitung alpa.
                    @else
                        · Status tanpa catatan masuk dihitung alpa.
                    @endif
                </p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1120px] text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Data Siswa</th>
                            <th class="px-4 py-3">Kelas</th>
                            <th class="px-4 py-3">Masuk</th>
                            <th class="px-4 py-3">Pulang</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Metode</th>
                            <th class="no-print px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                    @forelse($absensiHarian as $item)
                        @php
                            $attendance = $item->absensiHarian->first();
                            $currentStatus = $attendance?->status ?? ($holidayName ? 'hari_libur' : 'alpa');
                            $initials = collect(explode(' ', $item->nama))->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->join('');
                            $whatsappNumber = preg_replace('/\D+/', '', (string) $item->no_ortu);
                            if (str_starts_with($whatsappNumber, '0')) {
                                $whatsappNumber = '62'.substr($whatsappNumber, 1);
                            } elseif (str_starts_with($whatsappNumber, '8')) {
                                $whatsappNumber = '62'.$whatsappNumber;
                            }
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if($item->foto_wajah)
                                        <img src="{{ route('admin.siswa.face-photo', $item, false) }}" alt="Foto {{ $item->nama }}" class="h-11 w-11 rounded-full border border-slate-200 object-cover">
                                    @else
                                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-blue-100 text-xs font-bold text-blue-800">{{ mb_strtoupper($initials) }}</span>
                                    @endif
                                    <div><p class="font-semibold text-slate-900">{{ $item->nama }}</p><p class="text-xs text-slate-500">NIS {{ $item->nis }}</p></div>
                                </div>
                            </td>
                            <td class="px-4 py-3">{{ $item->kelas?->nama_kelas ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $attendance?->waktu_masuk?->format('H:i') ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $attendance?->waktu_pulang?->format('H:i') ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $currentStatus === 'hari_libur' ? 'bg-blue-50 text-blue-800' : ($currentStatus === 'alpa' ? 'bg-red-50 text-red-700' : (in_array($currentStatus, ['izin', 'sakit'], true) ? 'bg-amber-50 text-amber-800' : ($currentStatus === 'terlambat' ? 'bg-orange-50 text-orange-800' : 'bg-green-50 text-green-700'))) }}">{{ $currentStatus === 'hari_libur' ? 'Hari Libur' : ucfirst($currentStatus) }}</span>
                                @if($holidayName && ! $attendance)<p class="mt-1 text-xs text-slate-500">{{ $holidayName }}</p>@endif
                            </td>
                            <td class="px-4 py-3">
                                @if($attendance)
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $attendance->metode === 'manual' ? 'bg-slate-100 text-slate-700' : 'bg-blue-50 text-blue-800' }}">{{ $attendance->metode === 'manual' ? 'Manual' : 'Wajah' }}</span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="no-print px-4 py-3">
                                <div class="flex items-center gap-2">
                                    @if($holidayName && ! $attendance)
                                        <span class="text-xs text-slate-400">Tidak ada aksi</span>
                                    @else
                                    @if($whatsappNumber !== '')
                                        <a href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode('Halo, kami ingin menginformasikan absensi '.$item->nama.' tanggal '.\Illuminate\Support\Carbon::parse($tanggal)->format('d/m/Y').'. Status: '.ucfirst($currentStatus).'.') }}" target="_blank" rel="noopener noreferrer" class="whitespace-nowrap rounded-lg bg-green-50 px-3 py-2 text-xs font-semibold text-green-700 hover:bg-green-100">WhatsApp</a>
                                    @endif
                                    <form action="{{ route('admin.absensi.daily.status', $item) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                                        <input type="hidden" name="kelas_id" value="{{ request('kelas_id') }}">
                                        <input type="hidden" name="search" value="{{ request('search') }}">
                                        <label class="sr-only" for="status-{{ $item->id }}">Ubah status {{ $item->nama }}</label>
                                        <select id="status-{{ $item->id }}" name="status" onchange="this.form.submit()" class="rounded-lg border border-slate-300 bg-white px-2 py-2 text-xs">
                                            @foreach(['hadir' => 'Hadir', 'sakit' => 'Sakit', 'izin' => 'Izin', 'terlambat' => 'Terlambat', 'alpa' => 'Alpa'] as $value => $label)
                                                <option value="{{ $value }}" @selected($currentStatus === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-10 text-center text-slate-500">Tidak ada siswa untuk filter ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="no-print border-t border-slate-200 p-4">{{ $absensiHarian->links() }}</div>
        </section>
    </main>
</div>
</body>
</html>

