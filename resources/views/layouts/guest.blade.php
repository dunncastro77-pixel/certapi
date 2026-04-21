<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ACLC Certificate Generator') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=sora:400,500,600,700|instrument-sans:400,500,600" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[radial-gradient(circle_at_top,_rgba(30,58,138,0.35),_transparent_30%),radial-gradient(circle_at_bottom_right,_rgba(220,38,38,0.18),_transparent_28%),linear-gradient(180deg,_#020617_0%,_#0f172a_100%)] font-sans text-slate-100 antialiased">
        <div class="flex min-h-screen items-center justify-center px-4 py-10 sm:px-6">
            <div class="grid w-full max-w-6xl overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/70 shadow-[0_30px_120px_rgba(2,6,23,0.8)] backdrop-blur lg:grid-cols-[1.1fr_0.9fr]">
                <div class="hidden border-r border-white/10 bg-[linear-gradient(160deg,rgba(30,58,138,0.92),rgba(15,23,42,0.86))] p-10 lg:flex lg:flex-col lg:justify-between">
                    <div>
                        <x-application-logo class="mb-8" />
                        <p class="max-w-md text-sm leading-7 text-blue-100/80">
                            Manage academic events, participant uploads, certificate generation, QR-based validation, and bulk email delivery from one polished ACLC-style dashboard.
                        </p>
                    </div>

                    <div class="grid gap-4">
                        <div class="rounded-3xl border border-white/15 bg-white/10 p-5">
                            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-blue-100/70">System Ready</p>
                            <p class="mt-3 text-3xl font-semibold text-white">300 participants per event</p>
                        </div>
                        <div class="rounded-3xl border border-white/15 bg-white/10 p-5">
                            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-blue-100/70">Secure Flow</p>
                            <p class="mt-3 text-lg text-white/90">Admin-only management, public verification, and email delivery.</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8 lg:p-10">
                    @if (session('status'))
                        <div class="mb-6 rounded-2xl border border-emerald-400/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-100">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
