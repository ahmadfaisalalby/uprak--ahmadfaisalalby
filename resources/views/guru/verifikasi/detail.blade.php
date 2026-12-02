
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Verifikasi - Guru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100">

<div class="flex min-h-screen flex-col md:flex-row">

    {{-- SIDEBAR GURU --}}
    @include('layouts.guru.sidebar')

    {{-- KONTEN UTAMA --}}
    <main class="flex-1 min-w-0 p-5 md:p-8">

        <div class="max-w-4xl mx-auto">

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-slate-800">
                    Detail Pengajuan Absensi
                </h1>

                <p class="text-slate-500 mt-1">
                    Periksa informasi dan bukti pengajuan siswa.
                </p>
            </div>

            {{-- NOTIFIKASI --}}
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                    <p class="font-semibold mb-1">Periksa kembali input:</p>
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">

                {{-- HEADER --}}
                <div class="p-6 border-b">
                    <div class="flex flex-wrap justify-between items-center gap-3">

                        <div>
                            <h2 class="text-lg font-bold text-slate-800">
                                Informasi Absensi
                            </h2>

                            <p class="text-sm text-slate-500 mt-1">
                                Data pengajuan siswa
                            </p>
                        </div>

                        @if($absensi->status_verifikasi === 'menunggu')
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-2 rounded-full text-xs font-semibold">
                                Menunggu Verifikasi
                            </span>
                        @elseif($absensi->status_verifikasi === 'diterima')
                            <span class="bg-green-100 text-green-700 px-3 py-2 rounded-full text-xs font-semibold">
                                Diterima
                            </span>
                        @else
                            <span class="bg-red-100 text-red-700 px-3 py-2 rounded-full text-xs font-semibold">
                                Ditolak
                            </span>
                        @endif

                    </div>
                </div>

                {{-- DATA SISWA --}}
                <div class="p-6">

                    <h3 class="font-semibold text-slate-800 mb-4">
                        Data Siswa
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">

                        <div>
                            <p class="text-slate-500">Nama Siswa</p>
                            <p class="font-semibold text-slate-800 mt-1">
                                {{ $absensi->siswa->nama ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-slate-500">NIS</p>
                            <p class="font-semibold text-slate-800 mt-1">
                                {{ $absensi->siswa->nis ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-slate-500">Kelas</p>
                            <p class="font-semibold text-slate-800 mt-1">
                                {{ $absensi->siswa->kelas->nama_kelas ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-slate-500">Tanggal Absensi</p>
                            <p class="font-semibold text-slate-800 mt-1">
                                {{ $absensi->tanggal?->format('d-m-Y') ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-slate-500">Jenis Absensi</p>
                            <p class="font-semibold text-slate-800 mt-1 capitalize">
                                {{ $absensi->status }}
                            </p>
                        </div>

                        <div>
                            <p class="text-slate-500">Waktu Pengajuan</p>
                            <p class="font-semibold text-slate-800 mt-1">
                                {{ $absensi->waktu_absensi
                                    ? \Carbon\Carbon::parse($absensi->waktu_absensi)->format('H:i:s')
                                    : '-' }}
                            </p>
                        </div>

                    </div>

                    <hr class="my-6">

                    {{-- KETERANGAN --}}
                    <h3 class="font-semibold text-slate-800 mb-3">
                        Keterangan Siswa
                    </h3>

                    <div class="bg-slate-50 border rounded-lg p-4 text-sm text-slate-700">
                        {{ $absensi->keterangan ?: 'Tidak ada keterangan.' }}
                    </div>

                    <hr class="my-6">

                    {{-- FOTO BUKTI --}}
                    <h3 class="font-semibold text-slate-800 mb-3">
                        Foto Bukti Absensi
                    </h3>

                    @if($absensi->foto_bukti)

                        <a href="{{ asset('storage/' . $absensi->foto_bukti) }}"
                           target="_blank">

                            <img
                                src="{{ asset('storage/' . $absensi->foto_bukti) }}"
                                alt="Foto bukti absensi"
                                class="max-h-96 max-w-full rounded-xl border object-contain"
                            >

                        </a>

                        <p class="text-xs text-slate-500 mt-2">
                            Klik gambar untuk melihat ukuran penuh.
                        </p>

                    @else

                        <div class="bg-red-50 text-red-600 p-4 rounded-lg text-sm">
                            Foto bukti tidak tersedia.
                        </div>

                    @endif

                    <hr class="my-6">

                    {{-- HASIL VERIFIKASI --}}
                    <h3 class="font-semibold text-slate-800 mb-3">
                        Hasil Verifikasi
                    </h3>

                    <div class="bg-slate-50 border rounded-lg p-4 text-sm">

                        <p class="text-slate-500">
                            Status Verifikasi
                        </p>

                        <p class="font-semibold capitalize mt-1">
                            {{ $absensi->status_verifikasi }}
                        </p>

                        @if($absensi->status_verifikasi !== 'menunggu')

                            <p class="text-slate-500 mt-4">
                                Catatan Wali Kelas
                            </p>

                            <p class="font-semibold mt-1">
                                {{ $absensi->catatan_wali_kelas ?: '-' }}
                            </p>

                            <p class="text-slate-500 mt-4">
                                Waktu Verifikasi
                            </p>

                            <p class="font-semibold mt-1">
                                {{ $absensi->diverifikasi_pada
                                    ? $absensi->diverifikasi_pada->format('d-m-Y H:i')
                                    : '-' }}
                            </p>

                        @endif

                    </div>

                    {{-- FORM VERIFIKASI --}}
                    @if($absensi->status_verifikasi === 'menunggu')

                        <hr class="my-6">

                        <h3 class="font-semibold text-slate-800 mb-4">
                            Tindakan Wali Kelas
                        </h3>

                        <form method="POST"
                              action="{{ route('guru.verifikasi.proses', $absensi->id) }}"
                              class="space-y-4">

                            @csrf

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Catatan Wali Kelas
                                </label>

                                <textarea
                                    name="catatan_wali_kelas"
                                    rows="4"
                                    class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none"
                                    placeholder="Wajib diisi jika pengajuan ditolak..."
                                >{{ old('catatan_wali_kelas') }}</textarea>

                                @error('catatan_wali_kelas')
                                    <p class="text-red-600 text-sm mt-1">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                                <button
                                    type="submit"
                                    name="status_verifikasi"
                                    value="diterima"
                                    onclick="return confirm('Terima pengajuan absensi ini?')"
                                    class="bg-green-600 hover:bg-green-700 text-white rounded-lg py-3 font-semibold"
                                >
                                    Terima Pengajuan
                                </button>

                                <button
                                    type="submit"
                                    name="status_verifikasi"
                                    value="ditolak"
                                    onclick="return confirm('Tolak pengajuan absensi ini?')"
                                    class="bg-red-600 hover:bg-red-700 text-white rounded-lg py-3 font-semibold"
                                >
                                    Tolak Pengajuan
                                </button>

                            </div>

                        </form>

                    @endif

                </div>

            </div>

            {{-- KEMBALI --}}
            <div class="mt-5">
                <a href="{{ route('guru.verifikasi.index') }}"
                   class="inline-block bg-slate-200 hover:bg-slate-300 text-slate-700 px-5 py-3 rounded-lg">
                    ← Kembali ke Daftar Pengajuan
                </a>
            </div>

        </div>

    </main>

</div>

</body>
</html>
