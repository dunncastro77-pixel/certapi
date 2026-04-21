<x-guest-layout>
    <div class="mx-auto w-full max-w-md">
        <p class="text-sm font-semibold uppercase tracking-[0.35em] text-red-300">Admin Setup</p>
        <h1 class="mt-4 font-display text-4xl font-semibold text-white">Create an administrator account</h1>
        <p class="mt-3 text-sm leading-7 text-slate-400">
            Use this page when you want an additional admin account instead of relying on the seeded administrator.
        </p>

        <form method="POST" action="{{ route('register') }}" class="mt-10 space-y-5">
            @csrf

            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-slate-200">Full Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none transition focus:border-red-400/60 focus:ring-2 focus:ring-red-500/20">
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-slate-200">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none transition focus:border-red-400/60 focus:ring-2 focus:ring-red-500/20">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-slate-200">Password</label>
                <input id="password" name="password" type="password" required class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none transition focus:border-red-400/60 focus:ring-2 focus:ring-red-500/20">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-200">Confirm Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white outline-none transition focus:border-red-400/60 focus:ring-2 focus:ring-red-500/20">
            </div>

            <button type="submit" class="w-full rounded-2xl bg-[linear-gradient(135deg,#DC2626_0%,#ef4444_50%,#1E3A8A_100%)] px-4 py-3 text-sm font-semibold uppercase tracking-[0.25em] text-white shadow-lg shadow-red-950/40 transition hover:translate-y-[-1px]">
                Create Admin
            </button>
        </form>

        <p class="mt-6 text-sm text-slate-400">
            Already have access?
            <a href="{{ route('login') }}" class="font-semibold text-red-300 hover:text-white">Return to login</a>
        </p>
    </div>
</x-guest-layout>
