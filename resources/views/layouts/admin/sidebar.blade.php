<aside class="w-full shrink-0 bg-slate-900 text-white md:w-64 md:p-6">
    <details class="group md:hidden">
        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 font-bold">
            <span>ABSENSI SEKOLAH</span>
            <span class="rounded-lg bg-slate-800 px-3 py-2 text-sm font-semibold">Menu <span aria-hidden="true" class="ml-1 group-open:hidden">☰</span><span aria-hidden="true" class="ml-1 hidden group-open:inline">×</span></span>
        </summary>
        <div class="max-h-[75vh] overflow-y-auto border-t border-slate-700 p-4">
            @include('layouts.admin.navigation')
            <div class="mt-5 border-t border-slate-700 pt-4">
                <p class="px-4 text-sm font-semibold">{{ auth()->user()->username }}</p>
                <p class="mb-3 px-4 text-xs text-slate-400">Administrator</p>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full rounded-lg px-4 py-3 text-left hover:bg-red-600">Logout</button>
                </form>
            </div>
        </div>
    </details>

    <div class="hidden min-h-screen flex-col md:flex">
        <div class="mb-10">
            <h1 class="text-xl font-bold">ABSENSI SEKOLAH</h1>
            <p class="mt-1 text-xs text-slate-400">Administrator Panel</p>
        </div>
        <div class="flex-1">@include('layouts.admin.navigation')</div>
        <div class="mt-5 border-t border-slate-700 pt-5">
            <p class="px-4 text-sm font-semibold">{{ auth()->user()->username }}</p>
            <p class="mb-4 px-4 text-xs text-slate-400">Administrator</p>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full rounded-lg px-4 py-3 text-left hover:bg-red-600">Logout</button>
            </form>
        </div>
    </div>
</aside>
