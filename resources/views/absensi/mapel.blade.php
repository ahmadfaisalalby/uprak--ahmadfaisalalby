<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sesi Mapel Siswa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    @include('layouts.siswa.sidebar', ['siswa' => $siswa])

    <div class="min-h-screen md:pl-64">
        <header class="flex items-center justify-between border-b border-slate-200 bg-white px-5 py-4 md:hidden">
            <a href="{{ route('absensi.mapel') }}" class="font-bold text-slate-900">Absensi Sekolah</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-sm font-semibold text-rose-700">Keluar</button>
            </form>
        </header>

        <main class="mx-auto max-w-7xl space-y-6 p-5 md:p-8">
            <header class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Portal siswa</p>
                    <h1 class="mt-1 text-3xl font-bold">Sesi Mapel</h1>
                    <p class="mt-2 text-sm text-slate-600">Pilih sesi yang sedang dibuka, lalu verifikasi kehadiran menggunakan wajah.</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-right shadow-sm">
                    <p class="text-sm font-semibold">{{ $siswa->nama }}</p>
                    <p class="mt-1 text-xs text-slate-500">NIS {{ $siswa->nis }}</p>
                </div>
            </header>

            @if($sesiAktif->isEmpty())
                <section class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-amber-900">
                    <h2 class="font-semibold">Belum ada sesi mapel aktif</h2>
                    <p class="mt-1 text-sm">Sesi untuk kelas {{ $siswa->kelas->nama_kelas }} akan muncul di sini setelah guru membukanya.</p>
                </section>
            @endif

            @if(! $absensiHarianTerdaftar)
                <section class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900">
                    Absensi masuk harian belum tercatat. Selesaikan absensi masuk di halaman absensi wajah sebelum mengisi absensi mapel.
                </section>
            @endif

            @if(! $wajahTerdaftar)
                <section class="rounded-2xl border border-rose-200 bg-rose-50 p-5 text-sm text-rose-800">
                    Data wajah belum terdaftar. Hubungi guru atau administrator untuk melakukan pendaftaran wajah terlebih dahulu.
                </section>
            @endif

            <section class="grid gap-6 xl:grid-cols-[minmax(18rem,0.8fr)_minmax(0,1.4fr)]">
                <div class="space-y-5 rounded-2xl bg-white p-5 shadow-sm md:p-6">
                    <div>
                        <h2 class="text-lg font-bold">Pilih kelas dan sesi</h2>
                        <p class="mt-1 text-sm text-slate-500">Daftar kelas mengikuti data siswa yang terdaftar.</p>
                    </div>

                    <label for="student-class" class="grid gap-2 text-sm font-semibold">
                        Kelas
                        <select id="student-class" disabled class="w-full rounded-xl border border-slate-300 bg-slate-100 px-3 py-3 text-slate-700">
                            <option value="{{ $siswa->kelas_id }}">{{ $siswa->kelas->nama_kelas }}</option>
                        </select>
                    </label>

                    <label for="subject-session" class="grid gap-2 text-sm font-semibold">
                        Sesi mapel
                        <select id="subject-session" @disabled($sesiAktif->isEmpty()) class="w-full rounded-xl border border-slate-300 bg-white px-3 py-3 disabled:bg-slate-100">
                            @forelse($sesiAktif as $sesi)
                                <option value="{{ $sesi->id }}">{{ $sesi->mapel }} · {{ $sesi->mulai_sesi?->format('H:i') }}</option>
                            @empty
                                <option value="">Belum ada sesi tersedia</option>
                            @endforelse
                        </select>
                    </label>

                    <div class="rounded-xl bg-blue-50 p-4 text-sm text-blue-900">
                        <p class="font-semibold">Cara absen</p>
                        <ol class="mt-2 list-inside list-decimal space-y-1 text-blue-800">
                            <li>Pastikan sesi mapel yang benar sudah dipilih.</li>
                            <li>Izinkan akses kamera pada browser.</li>
                            <li>Posisikan wajah dan berkedip atau menoleh saat diminta.</li>
                        </ol>
                    </div>

                    <p id="scan-status" role="status" aria-live="polite" class="text-sm text-slate-600">
                        @if($sesiAktif->isEmpty())
                            Menunggu guru membuka sesi mapel.
                        @elseif(! $absensiHarianTerdaftar)
                            Absensi masuk harian harus tercatat terlebih dahulu.
                        @elseif(! $wajahTerdaftar)
                            Pendaftaran wajah diperlukan sebelum mulai.
                        @else
                            Kamera belum aktif. Tekan tombol mulai untuk memindai wajah.
                        @endif
                    </p>
                    <p id="scan-result" role="status" aria-live="polite" class="text-sm font-semibold text-emerald-700"></p>
                </div>

                <div class="space-y-4 rounded-2xl bg-white p-5 shadow-sm md:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold">Verifikasi wajah</h2>
                            <p id="camera-subtitle" class="mt-1 text-sm text-slate-500">Kamera akan digunakan untuk mencocokkan wajah terdaftar.</p>
                        </div>
                        <label for="attendance-camera-select" class="sr-only">Pilih kamera</label>
                        <select id="attendance-camera-select" class="max-w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="">Kamera bawaan</option>
                        </select>
                    </div>

                    <div class="camera-screen relative aspect-video overflow-hidden rounded-2xl bg-slate-950">
                        <video id="attendance-video" autoplay muted playsinline class="h-full w-full object-cover"></video>
                        <div id="camera-placeholder" class="absolute inset-0 grid place-items-center p-6 text-center text-white">
                            <div>
                                <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-white/10">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path d="M14 5h-4L8 7H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2-2Z" />
                                        <circle cx="12" cy="13" r="3" />
                                    </svg>
                                </div>
                                <p class="mt-3 text-sm font-semibold">Kamera belum aktif</p>
                                <p class="mt-1 text-xs text-slate-300">Pastikan izin kamera tersedia di browser.</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button id="camera-start" type="button" @disabled($sesiAktif->isEmpty() || ! $absensiHarianTerdaftar || ! $wajahTerdaftar) class="rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-800 disabled:cursor-not-allowed disabled:bg-slate-300">
                            Mulai absen dengan wajah
                        </button>
                        <button id="camera-stop" type="button" disabled class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 disabled:cursor-not-allowed disabled:opacity-50">
                            Matikan kamera
                        </button>
                        <button id="camera-fullscreen" type="button" class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700">
                            Layar penuh
                        </button>
                    </div>
                </div>
            </section>
        </main>
    </div>

    @if($sesiAktif->isNotEmpty() && $absensiHarianTerdaftar && $wajahTerdaftar)
        <script>window.attendanceScanner = { mode: 'subject', endpoint: @js(route('absensi.mapel.store')) };</script>
    @endif
</body>
</html>
