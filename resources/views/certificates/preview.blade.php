<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.35em] text-blue-300">Certificate Preview</p>
                <h1 class="mt-3 font-display text-4xl font-semibold text-white">{{ $participant->full_name }}</h1>
            </div>
            <a href="{{ route('events.show', $event) }}" class="rounded-2xl border border-white/10 px-5 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-slate-200 hover:bg-white/5">Back to Event</a>
        </div>
    </x-slot>

    <div class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/20 backdrop-blur">
        @include('certificates.partials.canvas', ['certificate' => $preview, 'forPdf' => false])
    </div>
</x-app-layout>
