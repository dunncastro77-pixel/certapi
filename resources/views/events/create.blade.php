<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.35em] text-blue-300">Create Event</p>
            <h1 class="mt-3 font-display text-4xl font-semibold text-white">Set up a new certificate event</h1>
        </div>
    </x-slot>

    <div class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/20 backdrop-blur">
        <form method="POST" action="{{ route('events.store') }}">
            @include('events.partials.form', ['submitLabel' => 'Save Event', 'cancelUrl' => route('events.index')])
        </form>
    </div>
</x-app-layout>
