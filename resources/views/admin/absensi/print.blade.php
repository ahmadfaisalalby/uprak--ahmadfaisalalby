<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Absensi</title>
    <style>
        @page { size: landscape; margin: 14mm; }
        body { color: #0f172a; font: 12px Arial, sans-serif; }
        h1 { margin: 0 0 6px; font-size: 22px; }
        .meta { margin-bottom: 18px; color: #475569; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 7px; text-align: left; }
        th { background: #eff6ff; }
        .student { display: flex; align-items: center; gap: 8px; }
        .student img, .avatar { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; }
        .avatar { display: inline-grid; place-items: center; background: #dbeafe; color: #1e40af; font-weight: bold; }
        .muted { color: #64748b; font-size: 10px; }
        @media screen { body { max-width: 1200px; margin: 30px auto; } }
    </style>
</head>
<body>
    <h1>Laporan Absensi</h1>
    <div class="meta">
        Tanggal: {{ \Illuminate\Support\Carbon::parse($tanggal)->format('d/m/Y') }}
        @if(!empty($filters['kelas_id']))
            · Kelas: {{ $namaKelas ?? '-' }}
        @endif
        @if(!empty($filters['search']))
            · Pencarian: {{ $filters['search'] }}
        @endif
    </div>
    <table>
        <thead>
            <tr><th>Data Siswa</th><th>Kelas</th><th>Masuk</th><th>Pulang</th><th>Status</th><th>Metode</th></tr>
        </thead>
        <tbody>
        @forelse($absensiHarian as $item)
            @php
                $attendance = $item->absensiHarian->first();
                $initials = collect(explode(' ', $item->nama))->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->join('');
            @endphp
            <tr>
                <td>
                    <div class="student">
                        @if($item->foto_wajah)
                            <img src="{{ route('admin.siswa.face-photo', $item, false) }}" alt="">
                        @else
                            <span class="avatar">{{ mb_strtoupper($initials) }}</span>
                        @endif
                        <span><strong>{{ $item->nama }}</strong><br><span class="muted">NIS {{ $item->nis }}</span></span>
                    </div>
                </td>
                <td>{{ $item->kelas?->nama_kelas ?? '-' }}</td>
                <td>{{ $attendance?->waktu_masuk?->format('H:i') ?? '-' }}</td>
                <td>{{ $attendance?->waktu_pulang?->format('H:i') ?? '-' }}</td>
                <td>{{ $attendance?->status ? ucfirst($attendance->status) : ($holidayName ? 'Hari Libur: '.$holidayName : 'Alpa') }}</td>
                <td>{{ $attendance ? ($attendance->metode === 'manual' ? 'Manual' : 'Wajah') : '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="6">Tidak ada siswa untuk filter ini.</td></tr>
        @endforelse
        </tbody>
    </table>
    <script>window.addEventListener('load', () => window.print());</script>
</body>
</html>

