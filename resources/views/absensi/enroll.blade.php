<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Rekam Wajah Siswa</title>@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
<main class="mx-auto max-w-4xl space-y-5 p-5 md:p-8">
    <header class="rounded-2xl bg-white p-6 shadow-sm"><p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Pendaftaran biometrik</p><h1 class="mt-1 text-2xl font-bold">{{ $siswa->nama }} · {{ $siswa->nis }}</h1><p class="mt-2 text-sm text-slate-600">Ambil lima sampel dari sudut wajah yang sedikit berbeda. Foto wajah disimpan privat agar dapat ditampilkan di laporan absensi.</p></header>
    <section class="grid gap-5 rounded-2xl bg-white p-5 shadow-sm md:grid-cols-2">
        <div class="relative overflow-hidden rounded-xl bg-slate-950"><video id="attendance-video" autoplay muted playsinline class="aspect-video w-full object-cover"></video></div>
        <div class="space-y-4"><p id="scan-status" class="text-sm text-slate-600">Mulai kamera untuk merekam sampel.</p><button id="camera-start" class="w-full rounded-lg bg-blue-700 px-4 py-3 font-bold text-white">Mulai kamera</button><button id="capture-sample" disabled class="w-full rounded-lg border border-slate-300 px-4 py-3 font-semibold disabled:opacity-40">Ambil sampel <span id="sample-count">0</span>/5</button><button id="save-samples" disabled class="w-full rounded-lg bg-emerald-600 px-4 py-3 font-bold text-white disabled:opacity-40">Simpan template terenkripsi</button><p id="scan-result" class="text-sm font-semibold"></p></div>
    </section>
</main>
<script>window.attendanceScanner = { mode: 'enroll', endpoint: @js(route('siswa.face-enroll.store', $siswa)) };</script>
</body>
</html>
