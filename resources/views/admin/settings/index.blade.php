<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Admin</title><script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100">
<div class="flex min-h-screen flex-col md:flex-row">
    @include('layouts.admin.sidebar')
    <main class="min-w-0 flex-1 space-y-6 p-5 md:p-8">
        <header>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Panel admin</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">Pengaturan</h1>
            <p class="mt-1 text-sm text-slate-600">Atur jadwal yang dipakai halaman absensi wajah dan kelola keamanan akun admin.</p>
        </header>

        @if(session('success'))<div class="rounded-lg bg-emerald-50 p-4 text-emerald-800">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="rounded-lg bg-rose-50 p-4 text-rose-800">{{ $errors->first() }}</div>@endif

        <section class="rounded-2xl bg-white p-5 shadow-sm md:p-7">
            <div class="mb-5"><h2 class="text-lg font-bold">Jadwal absensi sekolah</h2><p class="mt-1 text-sm text-slate-500">Batas terlambat menentukan status siswa yang scan masuk setelah waktu tersebut.</p></div>
            <form action="{{ route('admin.settings.schedule.update') }}" method="POST" class="grid gap-4 sm:grid-cols-3">
                @csrf @method('PUT')
                <label class="grid gap-1 text-sm font-medium text-slate-700">Jam masuk
                    <input type="time" name="jam_masuk" value="{{ old('jam_masuk', substr($settings->jam_masuk, 0, 5)) }}" required class="rounded-lg border border-slate-300 px-3 py-2.5">
                </label>
                <label class="grid gap-1 text-sm font-medium text-slate-700">Batas terlambat
                    <input type="time" name="batas_terlambat" value="{{ old('batas_terlambat', substr($settings->batas_terlambat, 0, 5)) }}" required class="rounded-lg border border-slate-300 px-3 py-2.5">
                </label>
                <label class="grid gap-1 text-sm font-medium text-slate-700">Jam pulang
                    <input type="time" name="jam_pulang" value="{{ old('jam_pulang', substr($settings->jam_pulang, 0, 5)) }}" required class="rounded-lg border border-slate-300 px-3 py-2.5">
                </label>
                <div class="sm:col-span-3"><button class="rounded-lg bg-blue-700 px-5 py-2.5 font-semibold text-white hover:bg-blue-800">Simpan jadwal</button></div>
            </form>
        </section>

        <section class="rounded-2xl bg-white p-5 shadow-sm md:p-7">
            <div class="mb-5">
                <h2 class="text-lg font-bold">Hari libur</h2>
                <p class="mt-1 text-sm text-slate-500">Tambahkan tanggal libur sekolah atau perbarui daftar yang sudah ada.</p>
            </div>

            <form action="{{ route('admin.settings.holidays.weekends.update') }}" method="POST" class="mb-6 rounded-xl border border-blue-100 bg-blue-50 p-4">
                @csrf @method('PUT')
                <div class="mb-4">
                    <h3 class="font-semibold text-blue-950">Hari libur mingguan otomatis</h3>
                    <p class="mt-1 text-sm text-blue-900">Hari yang diaktifkan akan otomatis ditandai sebagai hari libur setiap minggu dan tidak dihitung alpa pada laporan.</p>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <label for="holiday-saturday" class="flex cursor-pointer items-center justify-between gap-3 rounded-lg border border-blue-100 bg-white p-4">
                        <span><strong class="block text-sm text-slate-900">Sabtu</strong><small class="text-xs text-slate-500">Libur setiap hari Sabtu</small></span>
                        <span class="flex items-center gap-2">
                            <input type="hidden" name="saturday_enabled" value="0">
                            <input id="holiday-saturday" type="checkbox" name="saturday_enabled" value="1" @checked(old('saturday_enabled', $weekendHolidays['saturday'])) class="h-5 w-5 accent-blue-700">
                            <span class="text-sm font-semibold text-blue-800">Aktif</span>
                        </span>
                    </label>
                    <label for="holiday-sunday" class="flex cursor-pointer items-center justify-between gap-3 rounded-lg border border-blue-100 bg-white p-4">
                        <span><strong class="block text-sm text-slate-900">Minggu</strong><small class="text-xs text-slate-500">Libur setiap hari Minggu</small></span>
                        <span class="flex items-center gap-2">
                            <input type="hidden" name="sunday_enabled" value="0">
                            <input id="holiday-sunday" type="checkbox" name="sunday_enabled" value="1" @checked(old('sunday_enabled', $weekendHolidays['sunday'])) class="h-5 w-5 accent-blue-700">
                            <span class="text-sm font-semibold text-blue-800">Aktif</span>
                        </span>
                    </label>
                </div>
                <button class="mt-4 rounded-lg bg-blue-700 px-5 py-2.5 font-semibold text-white hover:bg-blue-800">Simpan hari libur mingguan</button>
            </form>

            <form action="{{ route('admin.settings.holidays.store') }}" method="POST" class="mb-6 grid gap-3 rounded-xl bg-slate-50 p-4 sm:grid-cols-[190px_minmax(0,1fr)_auto] sm:items-end">
                @csrf
                <label class="grid gap-1 text-sm font-medium text-slate-700">Tanggal libur
                    <input type="date" name="date" value="{{ old('date') }}" required class="rounded-lg border border-slate-300 bg-white px-3 py-2.5">
                </label>
                <label class="grid gap-1 text-sm font-medium text-slate-700">Nama / keterangan
                    <input type="text" name="name" value="{{ old('name') }}" maxlength="120" placeholder="Contoh: Libur nasional" required class="rounded-lg border border-slate-300 bg-white px-3 py-2.5">
                </label>
                <button class="rounded-lg bg-blue-700 px-5 py-2.5 font-semibold text-white hover:bg-blue-800">Tambah hari libur</button>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Nama / keterangan</th><th class="px-4 py-3 text-right">Aksi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                    @forelse($holidays as $holiday)
                        <tr>
                            <td colspan="3" class="p-0">
                                <div class="grid gap-3 p-3 sm:grid-cols-[190px_minmax(0,1fr)_auto] sm:items-center">
                                    <form id="update-holiday-{{ $holiday->id }}" action="{{ route('admin.settings.holidays.update', $holiday->id) }}" method="POST" class="contents">
                                        @csrf @method('PUT')
                                        <label class="sr-only" for="holiday-date-{{ $holiday->id }}">Tanggal hari libur</label>
                                        <input id="holiday-date-{{ $holiday->id }}" type="date" name="date" value="{{ $holiday->date }}" required class="rounded-lg border border-slate-300 px-3 py-2">
                                        <label class="sr-only" for="holiday-name-{{ $holiday->id }}">Nama hari libur</label>
                                        <input id="holiday-name-{{ $holiday->id }}" type="text" name="name" value="{{ $holiday->name }}" maxlength="120" required class="rounded-lg border border-slate-300 px-3 py-2">
                                    </form>
                                    <div class="flex justify-end gap-2">
                                        <button type="submit" form="update-holiday-{{ $holiday->id }}" class="rounded-lg bg-blue-50 px-3 py-2 font-semibold text-blue-700 hover:bg-blue-100">Simpan</button>
                                        <form action="{{ route('admin.settings.holidays.destroy', $holiday->id) }}" method="POST" onsubmit="return confirm('Hapus tanggal hari libur ini?')">
                                            @csrf @method('DELETE')
                                            <button class="rounded-lg bg-red-50 px-3 py-2 font-semibold text-red-700 hover:bg-red-100">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-8 text-center text-slate-500">Belum ada hari libur yang diatur.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-2xl bg-white p-5 shadow-sm md:p-7">
            <div class="mb-5"><h2 class="text-lg font-bold">Akun admin</h2><p class="mt-1 text-sm text-slate-500">Username: <strong>{{ auth()->user()->username }}</strong>. Password admin dapat diperbarui kapan saja.</p></div>
            <form action="{{ route('admin.settings.password.update') }}" method="POST" class="grid max-w-2xl gap-4">
                @csrf @method('PUT')
                <label class="grid gap-1 text-sm font-medium text-slate-700">Password saat ini
                    <input type="password" name="current_password" required autocomplete="current-password" class="rounded-lg border border-slate-300 px-3 py-2.5">
                </label>
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="grid gap-1 text-sm font-medium text-slate-700">Password baru
                        <input type="password" name="password" required minlength="8" autocomplete="new-password" class="rounded-lg border border-slate-300 px-3 py-2.5">
                    </label>
                    <label class="grid gap-1 text-sm font-medium text-slate-700">Ulangi password baru
                        <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" class="rounded-lg border border-slate-300 px-3 py-2.5">
                    </label>
                </div>
                <div><button class="rounded-lg border border-slate-300 px-5 py-2.5 font-semibold hover:bg-slate-50">Perbarui password</button></div>
            </form>
        </section>
    </main>
</div>
</body>
</html>
