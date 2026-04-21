<aside class="border-b border-white/10 bg-slate-950/70 px-4 py-5 backdrop-blur lg:min-h-screen lg:border-b-0 lg:border-r lg:px-6 lg:py-8">
    <div class="flex items-center justify-between lg:mb-10 lg:block">
        <x-application-logo />

        <form method="POST" action="{{ route('logout') }}" class="lg:hidden">
            @csrf
            <button type="submit" class="rounded-full border border-white/15 px-4 py-2 text-xs font-semibold uppercase tracking-[0.25em] text-slate-200 transition hover:border-red-400/50 hover:text-red-200">
                Logout
            </button>
        </form>
    </div>

    <div class="mt-5 grid gap-2 lg:mt-0">
        <a href="{{ route('dashboard') }}" @class([
            'rounded-2xl px-4 py-3 text-sm font-medium transition',
            'bg-blue-600 text-white shadow-lg shadow-blue-900/40' => request()->routeIs('dashboard'),
            'text-slate-300 hover:bg-white/5 hover:text-white' => ! request()->routeIs('dashboard'),
        ])>Dashboard</a>
        <a href="{{ route('events.index') }}" @class([
            'rounded-2xl px-4 py-3 text-sm font-medium transition',
            'bg-blue-600 text-white shadow-lg shadow-blue-900/40' => request()->routeIs('events.*'),
            'text-slate-300 hover:bg-white/5 hover:text-white' => ! request()->routeIs('events.*'),
        ])>Events</a>
        <a href="{{ route('register') }}" @class([
            'rounded-2xl px-4 py-3 text-sm font-medium transition',
            'bg-red-600 text-white shadow-lg shadow-red-950/40' => request()->routeIs('register'),
            'text-slate-300 hover:bg-white/5 hover:text-white' => ! request()->routeIs('register'),
        ])>Add Admin</a>
    </div>

    <div class="mt-8 hidden rounded-[1.75rem] border border-white/10 bg-white/5 p-5 lg:block">
        <p class="text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Signed In</p>
        <p class="mt-3 text-lg font-semibold text-white">{{ auth()->user()->name }}</p>
        <p class="mt-1 text-sm text-slate-400">{{ auth()->user()->email }}</p>

        <form method="POST" action="{{ route('logout') }}" class="mt-5">
            @csrf
            <button type="submit" class="w-full rounded-2xl border border-red-400/30 bg-red-500/10 px-4 py-3 text-sm font-semibold text-red-100 transition hover:bg-red-500/20">
                Logout
            </button>
        </form>
    </div>
</aside>
