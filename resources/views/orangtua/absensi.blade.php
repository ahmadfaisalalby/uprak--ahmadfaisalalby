<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Absen Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100">
    <div class="min-h-screen md:flex">
        @include('layouts.orangtua.sidebar')

        <main class="mx-auto w-full max-w-6xl flex-1 space-y-6 p-5 md:p-8">
            <header class="flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-semibold text-blue-600">PORTAL ORANG TUA</p>
                    <h1 class="mt-1 text-2xl font-bold text-slate-900">Riwayat Absen Siswa</h1>
                    <p class="mt-1 text-slate-500">Catatan masuk dan pulang anak yang terhubung ke akun ini.</p>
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

            <section class="overflow-hidden rounded-2xl bg-white shadow-sm">
                <div class="border-b border-slate-200 p-5">
                    <h2 class="font-bold text-slate-900">Absensi Harian Anak</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $absensiHarian->total() }} catatan absensi</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[700px] text-left text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="px-5 py-3">Siswa</th>
                                <th class="px-5 py-3">Tanggal</th>
                                <th class="px-5 py-3">Masuk</th>
                                <th class="px-5 py-3">Pulang</th>
                                <th class="px-5 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($absensiHarian as $record)
                                <tr>
                                    <td class="px-5 py-3">
                                        <p class="font-semibold text-slate-900">{{ $record->siswa->nama }}</p>
                                        <p class="text-xs text-slate-500">{{ $record->siswa->kelas?->nama_kelas ?? 'Kelas belum diatur' }}</p>
                                    </td>
                                    <td class="px-5 py-3">{{ $record->tanggal->format('d/m/Y') }}</td>
                                    <td class="px-5 py-3">{{ $record->waktu_masuk?->format('H:i') ?? '-' }}</td>
                                    <td class="px-5 py-3">{{ $record->waktu_pulang?->format('H:i') ?? '-' }}</td>
                                    <td class="px-5 py-3 capitalize">{{ $record->status }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada riwayat absen masuk.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($absensiHarian->hasPages())
                    <div class="border-t border-slate-200 p-5">{{ $absensiHarian->links() }}</div>
                @endif
            </section>
        </main>
    </div>
</body>
</html>
