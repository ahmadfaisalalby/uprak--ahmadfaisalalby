<div class="mx-auto max-w-7xl space-y-6">
    <header>
        <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Panel {{ auth()->user()->role === 'admin' ? 'admin' : 'guru' }}</p>
        <h1 class="mt-1 text-2xl font-bold text-slate-900">Perizinan Siswa</h1>
        <p class="mt-1 text-sm text-slate-600">Daftar pengajuan izin dan sakit beserta surat dan bukti pendukung.</p>
    </header>

    @if(session('success'))
        <div class="rounded-lg bg-emerald-50 p-4 text-sm text-emerald-800" role="status">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-lg bg-rose-50 p-4 text-sm text-rose-800" role="alert">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="rounded-lg bg-rose-50 p-4 text-sm text-rose-800" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="GET" class="grid gap-3 rounded-2xl bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-5">
        <label class="grid gap-1 text-xs font-semibold text-slate-600">Jenis
            <select name="type" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm font-normal text-slate-900">
                <option value="">Semua jenis</option>
                <option value="izin" @selected(($filters['type'] ?? '') === 'izin')>Izin</option>
                <option value="sakit" @selected(($filters['type'] ?? '') === 'sakit')>Sakit</option>
            </select>
        </label>
        <label class="grid gap-1 text-xs font-semibold text-slate-600">Status
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm font-normal text-slate-900">
                <option value="">Semua status</option>
                <option value="menunggu" @selected(($filters['status'] ?? '') === 'menunggu')>Menunggu</option>
                <option value="diterima" @selected(($filters['status'] ?? '') === 'diterima')>Diterima</option>
                <option value="ditolak" @selected(($filters['status'] ?? '') === 'ditolak')>Ditolak</option>
            </select>
        </label>
        <label class="grid gap-1 text-xs font-semibold text-slate-600">Tanggal mulai dari
            <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm font-normal text-slate-900">
        </label>
        <label class="grid gap-1 text-xs font-semibold text-slate-600">Tanggal sampai
            <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm font-normal text-slate-900">
        </label>
        <div class="flex items-end gap-2">
            <button class="flex-1 rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">Terapkan</button>
            <a href="{{ route(auth()->user()->role.'.perizinan.index') }}" class="rounded-lg bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200">Reset</a>
        </div>
    </form>

    <section class="overflow-hidden rounded-2xl bg-white shadow-sm">
        <div class="border-b border-slate-200 p-5">
            <h2 class="font-bold text-slate-900">Pengajuan Perizinan</h2>
            <p class="mt-1 text-sm text-slate-500">{{ $leaveRequests->total() }} pengajuan</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Siswa</th>
                        <th class="px-4 py-3">Jenis / Tanggal</th>
                        <th class="px-4 py-3">Alasan / Pengirim</th>
                        <th class="px-4 py-3">Lampiran</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($leaveRequests as $leaveRequest)
                        <tr class="align-top">
                            <td class="px-4 py-4">
                                <p class="font-semibold text-slate-900">{{ $leaveRequest->siswa->nama }}</p>
                                <p class="mt-1 text-xs text-slate-500">NIS {{ $leaveRequest->siswa->nis }} · {{ $leaveRequest->siswa->kelas?->nama_kelas ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-4">
                                <p class="font-semibold capitalize">{{ $leaveRequest->type === 'izin' ? 'Izin keperluan lain' : 'Sakit' }}</p>
                                <p class="mt-1 whitespace-nowrap text-xs text-slate-500">{{ $leaveRequest->start_date->format('d/m/Y') }} – {{ $leaveRequest->end_date->format('d/m/Y') }}</p>
                            </td>
                            <td class="max-w-xs px-4 py-4">
                                <p class="whitespace-pre-line text-slate-700">{{ $leaveRequest->reason }}</p>
                                <p class="mt-2 text-xs text-slate-500">Dikirim oleh {{ $leaveRequest->submitted_by }}</p>
                                @if($leaveRequest->type === 'sakit' && $leaveRequest->facility_name)
                                    <p class="mt-2 text-xs text-slate-700"><strong>Fasilitas:</strong> {{ $leaveRequest->facility_name }} · {{ $leaveRequest->facility_area }}</p>
                                    @if($leaveRequest->status === 'menunggu')
                                        <form action="{{ route(auth()->user()->role.'.perizinan.facility-check', $leaveRequest) }}" method="POST" class="mt-2" data-facility-check>
                                            @csrf
                                            <button type="submit" class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-800 hover:bg-blue-100">Cek fasilitas di Google Maps</button>
                                        </form>
                                        <div class="mt-2 space-y-2 text-xs" aria-live="polite" data-facility-results></div>
                                    @endif
                                @endif
                                @if($leaveRequest->review_note)
                                    <p class="mt-2 text-xs text-slate-600">Catatan: {{ $leaveRequest->review_note }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex min-w-40 flex-col gap-2">
                                    @forelse($leaveRequest->attachments as $attachment)
                                        <a href="{{ route('perizinan.attachment', $attachment) }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-blue-700 underline">
                                            {{ $attachment->kind === 'surat' ? 'Surat wajib' : 'Pendukung' }} · {{ $attachment->original_name }}
                                        </a>
                                    @empty
                                        <span class="text-xs text-slate-400">Tidak ada lampiran</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $leaveRequest->status === 'menunggu' ? 'bg-amber-100 text-amber-800' : ($leaveRequest->status === 'diterima' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800') }}">{{ ucfirst($leaveRequest->status) }}</span>
                                @if($leaveRequest->reviewer)
                                    <p class="mt-2 text-xs text-slate-500">{{ $leaveRequest->reviewer->username }}</p>
                                @endif
                            </td>
                            <td class="min-w-56 px-4 py-4">
                                @if($leaveRequest->status === 'menunggu')
                                    <form action="{{ route(auth()->user()->role.'.perizinan.review', $leaveRequest) }}" method="POST" class="space-y-2">
                                        @csrf
                                        <label class="grid gap-1 text-xs font-semibold text-slate-600">Catatan verifikasi <span class="font-normal">(wajib jika ditolak)</span>
                                            <textarea name="review_note" rows="2" maxlength="300" class="rounded-lg border border-slate-300 px-2 py-2 text-sm font-normal" placeholder="Catatan untuk orang tua">{{ old('review_note') }}</textarea>
                                        </label>
                                        <div class="flex gap-2">
                                            <button name="status" value="diterima" class="flex-1 rounded-lg bg-emerald-700 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-800">Terima</button>
                                            <button name="status" value="ditolak" class="flex-1 rounded-lg bg-rose-700 px-3 py-2 text-xs font-semibold text-white hover:bg-rose-800">Tolak</button>
                                        </div>
                                    </form>
                                @else
                                    <p class="text-xs text-slate-500">Sudah diverifikasi {{ $leaveRequest->reviewed_at?->format('d/m/Y H:i') }}</p>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-slate-500">Belum ada pengajuan perizinan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 p-5">{{ $leaveRequests->links() }}</div>
    </section>
</div>

<script>
document.querySelectorAll('[data-facility-check]').forEach((form) => {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const button = form.querySelector('button[type="submit"]');
        const results = form.nextElementSibling;
        button.disabled = true;
        button.textContent = 'Mencari fasilitas...';
        results.replaceChildren();

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: new FormData(form),
                credentials: 'same-origin',
            });
            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Pengecekan gagal. Lanjutkan pemeriksaan secara manual.');
            }

            if (!data.places?.length) {
                const emptyMessage = document.createElement('p');
                emptyMessage.className = 'text-slate-600';
                emptyMessage.textContent = 'Google Maps tidak menemukan kandidat. Periksa surat secara manual; hasil ini bukan bukti surat palsu.';
                results.append(emptyMessage);
                return;
            }

            const guidance = document.createElement('p');
            guidance.className = 'font-semibold text-slate-700';
            guidance.textContent = 'Kandidat ditemukan. Cocokkan nama dan alamat dengan surat; hasil ini tidak memverifikasi keaslian surat.';
            results.append(guidance);

            data.places.forEach((place) => {
                const candidate = document.createElement('article');
                candidate.className = 'rounded-lg border border-slate-200 bg-white p-3';

                const name = document.createElement('p');
                name.className = 'font-semibold text-slate-900';
                name.textContent = place.name;

                const address = document.createElement('p');
                address.className = 'mt-1 text-slate-600';
                address.textContent = place.address;

                candidate.append(name, address);

                if (place.types?.length) {
                    const types = document.createElement('p');
                    types.className = 'mt-1 text-slate-500';
                    types.textContent = `Kategori: ${place.types.join(', ')}`;
                    candidate.append(types);
                }

                results.append(candidate);
            });

            const attribution = document.createElement('p');
            attribution.className = 'text-right font-medium text-slate-500';
            attribution.textContent = 'Data pencarian dari Google Maps';
            results.append(attribution);
        } catch (error) {
            const errorMessage = document.createElement('p');
            errorMessage.className = 'text-rose-700';
            errorMessage.textContent = error.message || 'Google Maps tidak dapat dihubungi. Lanjutkan pemeriksaan secara manual.';
            results.append(errorMessage);
        } finally {
            button.disabled = false;
            button.textContent = 'Cek fasilitas di Google Maps';
        }
    });
});
</script>
