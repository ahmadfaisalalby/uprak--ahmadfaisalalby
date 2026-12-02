<nav class="space-y-2">
    <a href="{{ route('guru.dashboard') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 {{ request()->routeIs('guru.dashboard') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">Dashboard</a>
    <a href="{{ route('guru.perizinan.index') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 {{ request()->routeIs('guru.perizinan.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">Perizinan Siswa</a>
    <a href="{{ route('guru.face-attendance') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 {{ request()->routeIs('guru.face-attendance') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">Absensi Wajah</a>
    <a href="{{ route('guru.face-enrollment') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 {{ request()->routeIs('guru.face-enrollment') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">Pendaftaran Wajah</a>
    <a href="{{ route('sesi-mapel.index') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 {{ request()->routeIs('sesi-mapel.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">Sesi Absensi Mapel</a>
    <a href="{{ route('guru.laporan-absensi-mapel.index') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 {{ request()->routeIs('guru.laporan-absensi-mapel.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">Laporan Absensi Mapel</a>
    <a href="{{ route('guru.settings.index') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 {{ request()->routeIs('guru.settings.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">Pengaturan</a>
</nav>
