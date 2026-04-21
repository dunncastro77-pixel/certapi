<x-guest-layout>
    <div class="mx-auto w-full max-w-md">
        <p class="text-sm font-semibold uppercase tracking-[0.35em] text-blue-300">Admin Access</p>
        <h1 class="mt-4 font-display text-4xl font-semibold text-white">Sign in to manage certificates</h1>
        <p class="mt-3 text-sm leading-7 text-slate-400">
            Use your admin account to create events, upload participants, generate certificates, and send them by email.
        </p>

        <form method="POST" action="{{ route('login') }}" class="mt-10 space-y-5">
            @csrf

            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-slate-200">Admin Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-slate-200">Password</label>
                <input id="password" name="password" type="password" required class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <label class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-300">
                <input type="checkbox" name="remember" class="rounded border-white/20 bg-slate-900 text-blue-500 focus:ring-blue-500/30">
                Keep me signed in on this device
            </label>

            <button type="submit" class="w-full rounded-2xl bg-[linear-gradient(135deg,#1E3A8A_0%,#2563EB_70%,#DC2626_100%)] px-4 py-3 text-sm font-semibold uppercase tracking-[0.25em] text-white shadow-lg shadow-blue-950/40 transition hover:translate-y-[-1px]">
                Log In
            </button>
        </form>

        <p class="mt-6 text-sm text-slate-400">
            Need a new admin account?
            <a href="{{ route('register') }}" class="font-semibold text-blue-300 hover:text-white">Create one here</a>
        </p>
    </div>
</x-guest-layout>
