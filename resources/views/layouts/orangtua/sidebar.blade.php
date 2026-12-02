<aside class="bg-slate-900 p-4 text-white md:sticky md:top-0 md:flex md:h-screen md:w-64 md:shrink-0 md:flex-col md:p-6">
    <div class="mb-5 md:mb-10">
        <h2 class="text-lg font-bold">PORTAL ORANG TUA</h2>
        <p class="mt-1 text-xs text-slate-400">Informasi kehadiran anak</p>
    </div>
    <nav aria-label="Navigasi portal orang tua" class="flex gap-2 overflow-x-auto md:flex-col">
        <a href="{{ route('orangtua.dashboard') }}" class="shrink-0 rounded-lg px-4 py-3 text-sm font-semibold {{ request()->routeIs('orangtua.dashboard') ? 'bg-blue-600' : 'hover:bg-slate-700' }}">Dashboard</a>
        <a href="{{ route('orangtua.perizinan.index') }}" class="shrink-0 rounded-lg px-4 py-3 text-sm font-semibold {{ request()->routeIs('orangtua.perizinan.*') ? 'bg-blue-600' : 'hover:bg-slate-700' }}">Riwayat Perizinan</a>
        <a href="{{ route('orangtua.absensi.index') }}" class="shrink-0 rounded-lg px-4 py-3 text-sm font-semibold {{ request()->routeIs('orangtua.absensi.*') ? 'bg-blue-600' : 'hover:bg-slate-700' }}">Riwayat Absen Siswa</a>
    </nav>
</aside>
