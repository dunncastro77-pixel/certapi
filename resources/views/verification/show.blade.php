<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Certificate Verification</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=sora:400,500,600,700|instrument-sans:400,500,600" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-950 font-sans text-slate-100 antialiased">
        <div class="flex min-h-screen items-center justify-center bg-slate-950 px-4 py-10">
            <div class="w-full max-w-3xl rounded-[2rem] border border-white/10 bg-slate-900 p-8 shadow-sm shadow-black/20">
                <x-application-logo />

                <div class="mt-8 rounded-[1.75rem] border {{ $isValid ? 'border-emerald-400/25 bg-emerald-500/10' : 'border-red-400/25 bg-red-500/10' }} p-6">
                    <p class="text-sm font-semibold uppercase tracking-[0.35em] {{ $isValid ? 'text-emerald-200' : 'text-red-200' }}">
                        {{ $isValid ? 'Valid Certificate' : 'Invalid Certificate' }}
                    </p>

                    @if ($isValid)
                        <h1 class="mt-4 font-display text-4xl font-semibold text-white">{{ $certificate->participant->full_name }}</h1>
                        <div class="mt-6 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">
                                <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Event Name</p>
                                <p class="mt-2 text-lg font-semibold text-white">{{ $certificate->event->title }}</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">
                                <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Date</p>
                                <p class="mt-2 text-lg font-semibold text-white">{{ $certificate->event->event_date->format('F d, Y') }}</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">
                                <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Facilitator</p>
                                <p class="mt-2 text-lg font-semibold text-white">{{ $certificate->event->organizer_name }}</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">
                                <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Certificate ID</p>
                                <p class="mt-2 text-lg font-semibold text-white">{{ $certificate->certificate_id }}</p>
                            </div>
                        </div>
                    @else
                        <h1 class="mt-4 font-display text-4xl font-semibold text-white">Certificate not found</h1>
                        <p class="mt-3 max-w-2xl text-sm leading-7 text-red-100/85">
                            The certificate ID in this verification link does not match any certificate currently stored in the system.
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </body>
</html>
