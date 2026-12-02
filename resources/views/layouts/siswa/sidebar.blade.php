<aside class="fixed inset-y-0 left-0 z-30 hidden w-64 flex-col bg-slate-950 px-5 py-6 text-white md:flex">
    <a href="{{ route('absensi.mapel') }}" class="flex items-center gap-3 px-2">
        <span class="grid h-11 w-11 place-items-center rounded-xl bg-blue-600 text-lg font-bold">A</span>
        <span>
            <span class="block text-sm font-bold tracking-wide">ABSENSI SEKOLAH</span>
            <span class="block text-xs text-slate-400">Portal siswa</span>
        </span>
    </a>

    <nav class="mt-10 flex-1 space-y-2">
        <a href="{{ route('absensi.mapel') }}" aria-current="page" class="flex items-center gap-3 rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="17" rx="2" />
                <path d="M16 2v4M8 2v4M3 10h18m3 5-3 3-2-2" />
            </svg>
            Sesi Mapel
        </a>
    </nav>

    <div class="border-t border-slate-800 pt-5">
        <p class="truncate px-2 text-sm font-semibold">{{ $siswa->nama }}</p>
        <p class="mt-1 px-2 text-xs text-slate-400">{{ $siswa->kelas->nama_kelas }}</p>
        <form action="{{ route('logout') }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" class="w-full rounded-xl px-4 py-3 text-left text-sm font-semibold text-slate-300 transition hover:bg-rose-600 hover:text-white">
                Keluar
            </button>
        </form>
    </div>
</aside>
