<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Absensi Wajah · Semua Kelas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .camera-screen:fullscreen { display: grid; place-items: center; }
    </style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
<div class="flex min-h-screen flex-col md:flex-row">
    @if(auth()->user()->role === 'admin')
        @include('layouts.admin.sidebar')
    @else
        @include('layouts.guru.sidebar')
    @endif

    <main class="min-w-0 flex-1 p-5 md:p-8">
        <header class="mb-6 flex flex-wrap items-start justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Absensi masuk dan pulang</p>
                <h1 class="mt-1 text-2xl font-bold text-slate-900">Absensi Wajah</h1>
                <p class="mt-1 text-sm text-slate-600">Sistem mengenali siswa dan kelasnya otomatis dari wajah. Pastikan kamera dan pencahayaan berfungsi.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <span class="rounded-lg border border-blue-100 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-800">{{ auth()->user()->role === 'admin' ? 'Seluruh siswa' : 'Semua kelas yang ditugaskan' }}</span>
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-2 text-right">
                    <strong id="local-clock" class="block text-lg leading-5 text-slate-900">--:--:--</strong>
                    <small id="local-date" class="text-xs text-slate-500">Memuat tanggal</small>
                </div>
            </div>
        </header>

        <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,1.45fr)_minmax(320px,.9fr)]">
            <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:p-5">
                <div class="camera-screen relative overflow-hidden rounded-xl bg-slate-900">
                    <video id="attendance-video" autoplay muted playsinline class="aspect-[4/3] w-full object-cover"></video>
                    <div id="camera-placeholder" class="absolute inset-0 flex flex-col items-center justify-center p-6 text-center text-white">
                        <span class="mb-4 grid h-20 w-20 place-items-center rounded-full border border-blue-400/50 bg-blue-500/10 text-3xl text-blue-300">◎</span>
                        <p id="camera-title" class="font-semibold">Kamera belum aktif</p>
                        <p id="camera-subtitle" class="mt-1 text-sm text-white/70">Model AI akan dimuat saat kamera diaktifkan</p>
                        <button id="camera-start" class="mt-5 rounded-lg bg-blue-600 px-5 py-3 text-sm font-bold text-white hover:bg-blue-700">Aktifkan Kamera</button>
                    </div>
                    <div class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/80 to-transparent p-4 pt-12 text-white">
                        <p id="scan-status" class="font-semibold">Kamera belum aktif</p>
                        <p id="scan-result" class="mt-1 min-h-5 text-sm text-white/75"></p>
                    </div>
                </div>

                <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-[minmax(150px,1fr)_minmax(180px,1fr)_auto_auto_auto]">
                    <label class="sr-only" for="attendance-camera-select">Pilih kamera</label>
                    <select id="attendance-camera-select" class="rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700"><option value="">Kamera bawaan</option></select>
                    <label class="sr-only" for="attendance-kind">Mode absensi</label>
                    <select id="attendance-kind" class="rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700"><option value="otomatis">Otomatis</option><option value="masuk">Masuk</option><option value="pulang">Pulang</option></select>
                    <button id="scan-start" disabled class="rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-40">Mulai pemindaian</button>
                    <button id="camera-stop" disabled class="rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 disabled:opacity-40">Stop</button>
                    <button id="camera-fullscreen" class="rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-lg text-slate-700 hover:bg-slate-50" aria-label="Layar penuh">⛶</button>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-2 text-xs">
                    <span id="model-status" class="rounded-full bg-blue-50 px-3 py-1.5 font-semibold text-blue-800">Model AI siap</span>
                    <span class="rounded-full bg-slate-100 px-3 py-1.5 font-semibold text-slate-700">{{ $siswa->count() }} wajah terdaftar</span>
                    <span class="rounded-full bg-blue-50 px-3 py-1.5 font-semibold text-blue-800">Liveness aktif</span>
                    <label class="ml-auto inline-flex cursor-pointer items-center gap-2 text-sm text-slate-600"><input id="voice-greeting" type="checkbox" checked class="accent-blue-700"> Sapaan suara</label>
                </div>
            </section>

            <aside class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <header class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <div>
                        <h2 class="font-bold text-slate-900">Tercatat Hari Ini</h2>
                    <p class="text-sm text-slate-500"><span id="attendance-count">{{ $jumlahHadirHariIni }}</span> siswa tercatat · {{ auth()->user()->role === 'admin' ? 'seluruh kelas' : 'semua kelas' }}</p>
                    </div>
                    <span id="attendance-mode-badge" class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-800">Otomatis</span>
                </header>
                <div id="attendance-record-list" class="max-h-[480px] divide-y divide-slate-100 overflow-y-auto px-4">
                    @forelse($rekapHarian as $record)
                        @php($initials = collect(explode(' ', $record->siswa->nama))->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->join(''))
                        <article class="flex items-center gap-3 py-3" data-student-id="{{ $record->siswa_id }}">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-blue-700 text-xs font-bold text-white">{{ mb_strtoupper($initials) }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ $record->siswa->nama }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $record->siswa->kelas?->nama_kelas }} · {{ $record->keakuratan !== null ? round((1 - min((float) $record->keakuratan, 1)) * 100) . '% cocok' : 'terverifikasi' }}</p>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="text-xs font-bold text-slate-900">{{ ($record->waktu_pulang ?? $record->waktu_masuk)?->format('H:i') }}</p>
                                <span class="mt-1 inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $record->status === 'terlambat' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-50 text-emerald-800' }}">{{ ucfirst($record->status) }}</span>
                            </div>
                        </article>
                    @empty
                        <p id="empty-attendance" class="py-10 text-center text-sm text-slate-500">Belum ada absensi yang tercatat hari ini.</p>
                    @endforelse
                </div>
                <div class="m-4 rounded-lg border border-blue-100 bg-blue-50 p-4 text-xs leading-5 text-blue-950">
                    <strong>Panduan:</strong> pastikan cahaya cukup dan wajah menghadap kamera. Siswa diminta berkedip atau menoleh untuk verifikasi liveness. Mode otomatis beralih ke absensi pulang pukul {{ substr($attendanceSettings->jam_pulang, 0, 5) }}.
                </div>
            </aside>
        </div>
    </main>
</div>
<script>
window.attendanceScanner = {
    mode: 'daily',
    endpoint: @js(auth()->user()->role === 'admin' ? route('admin.absensi-wajah.store') : route('guru.absensi-wajah.store')),
    roster: @js($siswa->map(fn ($student) => ['id' => $student->id, 'name' => $student->nama, 'descriptors' => $student->deskripsiWajah->pluck('descriptor')->values()])->values()),
    jamPulang: @js(substr($attendanceSettings->jam_pulang, 0, 5)),
};
</script>
</body>
</html>

