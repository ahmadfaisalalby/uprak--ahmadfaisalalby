<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Perizinan Orang Tua</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100">
    <div class="min-h-screen md:flex">
        @include('layouts.orangtua.sidebar')

        <main class="mx-auto w-full max-w-6xl flex-1 space-y-6 p-5 md:p-8">
            <header class="flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-semibold text-blue-600">PORTAL ORANG TUA</p>
                    <h1 class="mt-1 text-2xl font-bold text-slate-900">Riwayat Perizinan</h1>
                    <p class="mt-1 text-slate-500">Lihat status dan bukti pengajuan izin anak.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('password.change') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Ganti Password</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Keluar</button>
                    </form>
                </div>
            </header>

            @if(session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" role="status">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" role="alert">{{ $errors->first() }}</div>
            @endif

            @if($anak->isNotEmpty())
                <section class="flex flex-col gap-4 rounded-2xl bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="font-bold text-slate-900">Ajukan Perizinan</h2>
                        <p class="mt-1 text-sm text-slate-500">Kirim izin atau keterangan sakit untuk anak.</p>
                    </div>
                    <button type="button" id="open-leave-request" class="shrink-0 rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Buat Pengajuan</button>
                </section>

                <dialog id="leave-request-dialog" aria-labelledby="leave-request-title" class="m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-2xl overflow-hidden rounded-2xl bg-white p-0 text-slate-900 shadow-xl backdrop:bg-slate-900/50">
                    <div class="flex items-start justify-between gap-4 border-b border-slate-200 p-5">
                        <div>
                            <h2 id="leave-request-title" class="text-lg font-bold">Buat Pengajuan Perizinan</h2>
                            <p class="mt-1 text-sm text-slate-500">Lengkapi data izin atau keterangan sakit anak.</p>
                        </div>
                        <button type="button" id="close-leave-request" aria-label="Tutup form pengajuan" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                        </button>
                    </div>

                    <form action="{{ route('orangtua.perizinan.store') }}" method="POST" enctype="multipart/form-data" class="max-h-[calc(90vh-5rem)] space-y-5 overflow-y-auto p-5">
                        @csrf
                        <label class="grid gap-2 text-sm font-semibold text-slate-700">
                            Anak
                            <select name="student_id" required class="rounded-xl border border-slate-300 bg-white px-3 py-3">
                                @foreach($anak as $siswa)
                                    <option value="{{ $siswa->id }}" @selected((string) old('student_id', $anak->first()->id) === (string) $siswa->id)>{{ $siswa->nama }} · {{ $siswa->kelas?->nama_kelas ?? 'Kelas belum diatur' }}</option>
                                @endforeach
                            </select>
                        </label>

                        <fieldset>
                            <legend class="mb-2 text-sm font-semibold text-slate-700">Jenis perizinan</legend>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-4 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                                    <input type="radio" name="type" value="izin" @checked(old('type', 'izin') === 'izin') required class="h-4 w-4 accent-blue-700">
                                    <span class="text-sm font-medium">Izin keperluan lain</span>
                                </label>
                                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-4 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                                    <input type="radio" name="type" value="sakit" @checked(old('type') === 'sakit') required class="h-4 w-4 accent-blue-700">
                                    <span class="text-sm font-medium">Sakit</span>
                                </label>
                            </div>
                        </fieldset>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="grid gap-2 text-sm font-semibold text-slate-700">Mulai tanggal izin<input type="date" name="start_date" value="{{ old('start_date') }}" required class="rounded-xl border border-slate-300 px-3 py-3"></label>
                            <label class="grid gap-2 text-sm font-semibold text-slate-700">Sampai tanggal izin<input type="date" name="end_date" value="{{ old('end_date') }}" required class="rounded-xl border border-slate-300 px-3 py-3"></label>
                        </div>

                        <label class="grid gap-2 text-sm font-semibold text-slate-700">Alasan<textarea name="reason" rows="4" required maxlength="5000" placeholder="Tuliskan alasan perizinan" class="rounded-xl border border-slate-300 px-3 py-3 font-normal">{{ old('reason') }}</textarea></label>

                        <fieldset id="health-facility-fields" @if(old('type', 'izin') !== 'sakit') hidden @endif style="display: {{ old('type', 'izin') === 'sakit' ? 'grid' : 'none' }}" class="grid gap-3 rounded-xl border border-slate-200 p-4">
                            <legend class="px-1 text-sm font-semibold text-slate-800">Fasilitas kesehatan (untuk pengajuan sakit)</legend>
                            <p class="text-xs text-slate-500">Isi nama fasilitas dan kota/kabupaten saja. Saat verifikasi, pemeriksa dapat mencari fasilitas ini di Google Maps. Foto/PDF surat dan data kesehatan anak tidak dikirim ke Google.</p>
                            <label class="grid gap-2 text-sm font-medium text-slate-700">Nama rumah sakit / klinik<input type="text" name="facility_name" value="{{ old('facility_name') }}" maxlength="160" placeholder="Contoh: Klinik Sehat" class="rounded-xl border border-slate-300 px-3 py-3"></label>
                            <label class="grid gap-2 text-sm font-medium text-slate-700">Kota / kabupaten<input type="text" name="facility_area" value="{{ old('facility_area') }}" maxlength="120" placeholder="Contoh: Kota Bandung" class="rounded-xl border border-slate-300 px-3 py-3"></label>
                        </fieldset>

                        <label class="grid gap-2 text-sm font-semibold text-slate-700">Nama pengirim<input type="text" name="submitted_by" value="{{ $namaPengirim }}" required maxlength="120" placeholder="Nama orang tua / wali" class="rounded-xl border border-slate-300 px-3 py-3 font-normal"></label>

                        <fieldset class="space-y-3 rounded-xl border border-slate-200 p-4">
                            <legend class="px-1 text-sm font-semibold text-slate-800">Surat izin / keterangan sakit</legend>
                            <p class="text-sm text-rose-700">Wajib · foto tegak, terang, seluruh surat terlihat</p>
                            <label class="grid gap-2 text-sm font-medium text-slate-700">Ambil / pilih foto surat<input type="file" name="surat_foto" accept="image/jpeg,image/png,image/webp" capture="environment" class="block w-full rounded-lg border border-slate-300 p-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:font-semibold file:text-blue-700"></label>
                            <label class="grid gap-2 text-sm font-medium text-slate-700">Atau unggah file PDF<input type="file" name="surat_file" accept="application/pdf,.pdf" class="block w-full rounded-lg border border-slate-300 p-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:font-semibold file:text-blue-700"></label>
                            <p class="text-xs text-slate-500">Pilih minimal satu foto atau file PDF. Ukuran maksimal 5 MB per file.</p>
                        </fieldset>

                        <fieldset class="space-y-3 rounded-xl border border-slate-200 p-4">
                            <legend class="px-1 text-sm font-semibold text-slate-800">Foto pendukung</legend>
                            <p class="text-sm text-slate-500">Opsional · mis. foto anak saat berobat / bukti kegiatan</p>
                            <label class="grid gap-2 text-sm font-medium text-slate-700">Ambil / pilih foto pendukung<input type="file" name="pendukung_foto" accept="image/jpeg,image/png,image/webp" capture="environment" class="block w-full rounded-lg border border-slate-300 p-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:font-semibold file:text-slate-700"></label>
                            <label class="grid gap-2 text-sm font-medium text-slate-700">Atau unggah file PDF<input type="file" name="pendukung_file" accept="application/pdf,.pdf" class="block w-full rounded-lg border border-slate-300 p-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:font-semibold file:text-slate-700"></label>
                        </fieldset>

                        <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
                            <button type="button" id="cancel-leave-request" class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                            <button type="submit" class="rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white hover:bg-blue-800">Kirim Pengajuan</button>
                        </div>
                    </form>
                </dialog>
            @endif

            <section class="space-y-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Pengajuan dan status perizinan</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $leaveRequests->total() }} pengajuan dari anak yang terhubung ke akun ini.</p>
                </div>

                <div class="space-y-4">
                    @forelse($leaveRequests as $leaveRequest)
                        <article class="rounded-2xl bg-white p-5 shadow-sm">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $leaveRequest->siswa->nama }} · {{ $leaveRequest->siswa->kelas?->nama_kelas ?? 'Kelas belum diatur' }}</p>
                                    <p class="mt-1 text-sm capitalize text-slate-600">{{ $leaveRequest->type }} · {{ $leaveRequest->start_date->format('d/m/Y') }} – {{ $leaveRequest->end_date->format('d/m/Y') }}</p>
                                </div>
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $leaveRequest->status === 'menunggu' ? 'bg-amber-100 text-amber-800' : ($leaveRequest->status === 'diterima' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800') }}">{{ ucfirst($leaveRequest->status) }}</span>
                            </div>
                            <p class="mt-3 whitespace-pre-line text-sm text-slate-600">{{ $leaveRequest->reason }}</p>
                            @if($leaveRequest->type === 'sakit' && $leaveRequest->facility_name)
                                <p class="mt-2 text-sm text-slate-600"><strong>Fasilitas:</strong> {{ $leaveRequest->facility_name }} · {{ $leaveRequest->facility_area }}</p>
                            @endif
                            @if($leaveRequest->review_note)
                                <p class="mt-2 text-sm text-slate-600"><strong>Catatan verifikasi:</strong> {{ $leaveRequest->review_note }}</p>
                            @endif
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach($leaveRequest->attachments as $attachment)
                                    <a href="{{ route('perizinan.attachment', $attachment) }}" target="_blank" rel="noopener noreferrer" class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-50">{{ $attachment->kind === 'surat' ? 'Surat' : 'Pendukung' }} · {{ $attachment->original_name }}</a>
                                @endforeach
                            </div>
                        </article>
                    @empty
                        <p class="rounded-xl bg-white p-6 text-sm text-slate-500">Belum ada pengajuan perizinan.</p>
                    @endforelse
                </div>

                @if($leaveRequests->hasPages())
                    <div class="rounded-xl bg-white p-5">{{ $leaveRequests->links() }}</div>
                @endif
            </section>
        </main>
    </div>

    @if($anak->isNotEmpty())
        <script>
            const leaveRequestDialog = document.getElementById('leave-request-dialog');
            const healthFacilityFields = document.getElementById('health-facility-fields');

            document.querySelectorAll('input[name="type"]').forEach((input) => {
                input.addEventListener('change', () => {
                    const isSickLeave = input.value === 'sakit';

                    healthFacilityFields.hidden = !isSickLeave;
                    healthFacilityFields.style.display = isSickLeave ? 'grid' : 'none';
                });
            });

            document.getElementById('open-leave-request').addEventListener('click', () => leaveRequestDialog.showModal());
            document.getElementById('close-leave-request').addEventListener('click', () => leaveRequestDialog.close());
            document.getElementById('cancel-leave-request').addEventListener('click', () => leaveRequestDialog.close());
            leaveRequestDialog.addEventListener('click', (event) => {
                if (event.target === leaveRequestDialog) {
                    leaveRequestDialog.close();
                }
            });

            @if($errors->any())
                leaveRequestDialog.showModal();
            @endif
        </script>
    @endif
</body>
</html>
