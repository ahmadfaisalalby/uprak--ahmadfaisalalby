<nav class="space-y-2">
    <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600' : 'hover:bg-slate-700' }}">Dashboard</a>
    <p class="px-4 pb-2 pt-5 text-xs font-semibold uppercase text-slate-500">Manajemen Data</p>
    <a href="{{ route('admin.siswa.index') }}" class="block rounded-lg px-4 py-3 {{ request()->routeIs('admin.siswa.*') ? 'bg-blue-600' : 'hover:bg-slate-700' }}">Data Siswa</a>
    <a href="{{ route('admin.guru.index') }}" class="block rounded-lg px-4 py-3 {{ request()->routeIs('admin.guru.*') ? 'bg-blue-600' : 'hover:bg-slate-700' }}">Data Guru</a>
    <a href="{{ route('admin.kelas.index') }}" class="block rounded-lg px-4 py-3 {{ request()->routeIs('admin.kelas.*') ? 'bg-blue-600' : 'hover:bg-slate-700' }}">Data Kelas</a>
    <a href="{{ route('admin.absensi.index') }}" class="block rounded-lg px-4 py-3 {{ request()->routeIs('admin.absensi.index') ? 'bg-blue-600' : 'hover:bg-slate-700' }}">Laporan Absensi Mapel</a>
    <a href="{{ route('admin.perizinan.index') }}" class="block rounded-lg px-4 py-3 {{ request()->routeIs('admin.perizinan.*') ? 'bg-blue-600' : 'hover:bg-slate-700' }}">Perizinan Siswa</a>
    <a href="{{ route('admin.face-attendance') }}" class="block rounded-lg px-4 py-3 {{ request()->routeIs('admin.face-attendance') ? 'bg-blue-600' : 'hover:bg-slate-700' }}">Absensi Wajah</a>
    <a href="{{ route('admin.settings.index') }}" class="block rounded-lg px-4 py-3 {{ request()->routeIs('admin.settings.*') ? 'bg-blue-600' : 'hover:bg-slate-700' }}">Pengaturan</a>
    <a href="{{ route('sesi-mapel.index') }}" class="block rounded-lg px-4 py-3 {{ request()->routeIs('sesi-mapel.*') ? 'bg-blue-600' : 'hover:bg-slate-700' }}">Sesi Mapel</a>
    <a href="{{ route('admin.absensi.daily') }}" class="block rounded-lg px-4 py-3 {{ request()->routeIs('admin.absensi.daily') ? 'bg-blue-600' : 'hover:bg-slate-700' }}">Laporan Absensi</a>
</nav>
