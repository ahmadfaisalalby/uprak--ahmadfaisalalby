<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Absensi - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
<div class="flex min-h-screen flex-col md:flex-row">
    @include('layouts.admin.sidebar')

    <main class="flex-1 min-w-0 p-5 md:p-8">
        <div class="max-w-5xl mx-auto">
            <div class="mb-8">
                <a href="{{ route('admin.absensi.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">&larr; Kembali ke Data Absensi</a>
                <h1 class="text-2xl font-bold text-slate-800 mt-3">Detail Absensi</h1>
                <p class="text-slate-500 mt-1">Informasi catatan, verifikasi, dan bukti absensi siswa.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                <section class="lg:col-span-2 bg-white rounded-xl shadow-sm p-5 md:p-7">
                    <h2 class="font-bold text-slate-800 mb-5">Informasi Siswa dan Absensi</h2>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5 text-sm">
                        <div>
                            <dt class="text-slate-500">Nama siswa</dt>
                            <dd class="font-semibold text-slate-800 mt-1">{{ $absensi->siswa->nama ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">NIS</dt>
                            <dd class="font-semibold text-slate-800 mt-1">{{ $absensi->siswa->nis ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Kelas</dt>
                            <dd class="font-semibold text-slate-800 mt-1">{{ $absensi->siswa->kelas->nama_kelas ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Tanggal dan waktu</dt>
                            <dd class="font-semibold text-slate-800 mt-1">
                                {{ $absensi->tanggal?->format('d-m-Y') ?? '-' }}
                                {{ $absensi->waktu_absensi?->format('H:i:s') ?? '' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Status</dt>
                            <dd class="font-semibold text-slate-800 mt-1 capitalize">{{ $absensi->status }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Status verifikasi</dt>
                            <dd class="font-semibold text-slate-800 mt-1 capitalize">{{ $absensi->status_verifikasi ?? 'menunggu' }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Jenis bukti</dt>
                            <dd class="font-semibold text-slate-800 mt-1 capitalize">{{ $absensi->jenis_bukti ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Wali kelas sesi</dt>
                            <dd class="font-semibold text-slate-800 mt-1">{{ $absensi->sesiAbsensi->guru->nama ?? '-' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-slate-500">Keterangan siswa</dt>
                            <dd class="text-slate-800 mt-1 whitespace-pre-line">{{ $absensi->keterangan ?: '-' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-slate-500">Catatan wali kelas</dt>
                            <dd class="text-slate-800 mt-1 whitespace-pre-line">{{ $absensi->catatan_wali_kelas ?: '-' }}</dd>
                        </div>
                        @if($absensi->diverifikasi_pada)
                            <div>
                                <dt class="text-slate-500">Waktu verifikasi</dt>
                                <dd class="font-semibold text-slate-800 mt-1">{{ $absensi->diverifikasi_pada->format('d-m-Y H:i') }}</dd>
                            </div>
                        @endif
                    </dl>
                </section>

                <section class="bg-white rounded-xl shadow-sm p-5 md:p-7">
                    <h2 class="font-bold text-slate-800 mb-5">Bukti Absensi</h2>

                    @if($absensi->foto_bukti)
                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($absensi->foto_bukti) }}" target="_blank" rel="noopener noreferrer" class="block">
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($absensi->foto_bukti) }}" alt="Bukti absensi siswa" class="w-full rounded-lg border border-slate-200 object-cover">
                            <span class="inline-block text-sm font-semibold text-blue-600 mt-3">Buka bukti ukuran penuh</span>
                        </a>
                    @else
                        <p class="text-sm text-slate-500">Tidak ada foto bukti.</p>
                    @endif
                </section>
            </div>
        </div>
    </main>
</div>
</body>
</html>
