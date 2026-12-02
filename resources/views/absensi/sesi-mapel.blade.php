<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesi Absensi Mapel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
<div class="flex min-h-screen flex-col md:flex-row">
    @if(Auth::user()->role === 'admin')
        @include('layouts.admin.sidebar')
    @elseif(Auth::user()->role === 'guru')
        @include('layouts.guru.sidebar')
    @endif
<main class="min-w-0 flex-1 space-y-6 p-5 md:p-8">
    <header class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-white p-6 shadow-sm">
        <div><p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Absensi per mata pelajaran</p><h1 class="mt-1 text-2xl font-bold">Sesi mapel</h1><p class="mt-1 text-sm text-slate-500">Guru membuka satu sesi aktif untuk kelas. Siswa masuk dari HP dan memindai wajah.</p></div>
        <div class="flex gap-2">
            @if(Auth::user()->role === 'admin')<a href="{{ route('admin.absensi-wajah.scan') }}" class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white">Absensi Wajah</a>@endif
            <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('guru.dashboard') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold">Kembali</a>
        </div>
    </header>

    @if(session('success'))<div class="rounded-lg bg-emerald-50 p-4 text-emerald-800">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="rounded-lg bg-rose-50 p-4 text-rose-800">{{ $errors->first() }}</div>@endif

    <section class="rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="font-bold">Buka sesi</h2>
        <form action="{{ route('sesi-mapel.store') }}" method="POST" class="mt-4 grid gap-4 md:grid-cols-[1fr_1fr_auto]">
            @csrf
            <label class="grid gap-1 text-sm font-medium">Kelas
                <select name="kelas_id" required class="rounded-lg border border-slate-300 px-3 py-2">
                    @foreach($kelas as $item)<option value="{{ $item->id }}">{{ $item->nama_kelas }}</option>@endforeach
                </select>
            </label>
            <label class="grid gap-1 text-sm font-medium">Nama mata pelajaran
                <input name="mapel" required maxlength="100" placeholder="Contoh: Matematika" class="rounded-lg border border-slate-300 px-3 py-2">
            </label>
            <button class="self-end rounded-lg bg-blue-700 px-5 py-2.5 font-semibold text-white">Buka sesi</button>
        </form>
    </section>

    <section class="grid gap-4 md:grid-cols-2">
        @forelse($kelas as $item)
            <article class="rounded-2xl bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3"><div><h2 class="font-bold">{{ $item->nama_kelas }}</h2><p class="text-sm text-slate-500">Wali kelas: {{ $item->guru?->nama ?? '-' }}</p></div></div>
                <div class="mt-4 space-y-3">
                    @forelse($item->sesiAbsensi as $sesi)
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                            <div><p class="font-semibold">{{ $sesi->mapel }}</p><p class="text-xs text-slate-600">Dibuka {{ $sesi->mulai_sesi?->format('H:i') }}</p><p class="mt-1 text-xs text-slate-600">Link HP siswa: <a class="underline" href="{{ route('absensi.mapel') }}">{{ route('absensi.mapel') }}</a></p></div>
                            <form action="{{ route('sesi-mapel.close', $sesi) }}" method="POST">@csrf @method('DELETE')<button class="rounded-lg border border-rose-300 px-3 py-2 text-sm font-semibold text-rose-700">Tutup sesi</button></form>
                        </div>
                    @empty
                        <p class="rounded-lg bg-slate-50 p-4 text-sm text-slate-500">Tidak ada sesi mapel aktif.</p>
                    @endforelse
                </div>
            </article>
        @empty
            <p class="rounded-xl bg-white p-5 text-slate-600">Belum ada kelas yang bisa dikelola.</p>
        @endforelse
    </section>
</main>
</div>
</body>
</html>
