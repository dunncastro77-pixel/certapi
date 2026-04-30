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
    <body class="min-h-screen bg-slate-950 font-sans text-slate-100 antialiased">
        <div class="flex min-h-screen items-center justify-center px-4 py-10 sm:px-6">
            <div class="grid w-full max-w-6xl overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900 shadow-sm shadow-black/20 lg:grid-cols-[1.1fr_0.9fr]">
                <div class="hidden border-r border-white/10 bg-[linear-gradient(160deg,rgba(30,58,138,0.92),rgba(15,23,42,0.86))] p-10 lg:flex lg:flex-col lg:justify-between">
                    <div>
                        <x-application-logo class="mb-8" />
                        <p class="max-w-md text-sm leading-7 text-blue-100/80">
                            Manage academic events, participant uploads, certificate generation, QR-based validation, and bulk email delivery from one polished ACLC-style dashboard.
                        </p>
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
