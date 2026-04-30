<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.35em] text-blue-300">Event Management</p>
                <h1 class="mt-3 font-display text-4xl font-semibold text-white">Certificate programs</h1>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-400">
                    Track active academic events, generation progress, and participant capacity from one command view.
                </p>
            </div>

            <button type="button" onclick="document.getElementById('create-event-modal').showModal()" class="inline-flex items-center justify-center rounded-2xl bg-[linear-gradient(135deg,#1E3A8A_0%,#2563EB_58%,#DC2626_100%)] px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-white shadow-sm shadow-black/20 transition hover:bg-blue-600">
                Create New Event
            </button>
        </div>
    </x-slot>

    <div class="space-y-6">
        <form method="GET" action="{{ route('events.index') }}" class="flex flex-col gap-3 rounded-[1.75rem] border border-white/10 bg-slate-900/80 p-4 shadow-sm shadow-black/10 md:flex-row">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search event name, facilitator, or description" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white outline-none transition placeholder:text-slate-500 focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">
            <button type="submit" class="rounded-2xl border border-white/10 px-5 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-slate-200 transition hover:bg-white/5">Search</button>
        </form>

        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($events as $event)
                @php
                    $participantCount = (int) $event->participants_count;
                    $certificateCount = (int) $event->certificates_count;
                    $isGenerated = $event->hasGeneratedCertificates();
                @endphp

                <article @class([
                    'content-auto group relative overflow-hidden rounded-[1.75rem] border p-5 shadow-sm shadow-black/10 transition hover:border-blue-300/40',
                    'border-emerald-300/20 bg-slate-900/55' => $isGenerated,
                    'border-blue-300/20 bg-slate-900/80' => ! $isGenerated,
                ])>
                    <div @class([
                        'absolute inset-x-0 top-0 h-1',
                        'bg-emerald-400/50' => $isGenerated,
                        'bg-[linear-gradient(90deg,#1E3A8A_0%,#2563EB_55%,#DC2626_100%)]' => ! $isGenerated,
                    ])></div>

                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p @class([
                                'text-xs font-semibold uppercase tracking-[0.28em]',
                                'text-emerald-200' => $isGenerated,
                                'text-blue-200' => ! $isGenerated,
                            ])>{{ $event->statusLabel() }}</p>
                            <h2 class="mt-3 text-xl font-semibold text-white">{{ $event->title }}</h2>
                            <p class="mt-2 text-sm text-slate-400">{{ $event->organizer_name }}</p>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-2 gap-3 text-sm">
                        <div class="rounded-2xl border border-white/10 bg-slate-950/45 p-4">
                            <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Date</p>
                            <p class="mt-2 font-semibold text-slate-100">{{ $event->event_date->format('M d, Y') }}</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-slate-950/45 p-4">
                            <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Participants</p>
                            <p class="mt-2 font-semibold text-slate-100">{{ $participantCount }} / {{ $event->max_participants }}</p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <div class="flex items-center justify-between text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">
                            <span>Certificates</span>
                            <span>{{ $certificateCount }} issued</span>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                        @unless ($isGenerated)
                            <div class="flex gap-2">
                                <a href="{{ route('events.edit', $event) }}" class="rounded-full border border-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-slate-200 transition hover:bg-white/5">Edit</a>
                                <form method="POST" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('Delete this event and all related records?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-full border border-red-400/20 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-red-200 transition hover:bg-red-500/10">Delete</button>
                                </form>
                            </div>
                        @endunless

                        <a href="{{ route('events.show', $event) }}" class="rounded-full bg-white px-5 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-slate-950 transition hover:bg-blue-100">Open</a>
                    </div>
                </article>
            @empty
                <div class="md:col-span-2 xl:col-span-3">
                    <div class="grid gap-6 rounded-[2rem] border border-white/10 bg-slate-900/80 p-8 shadow-sm shadow-black/10 lg:grid-cols-[1fr_320px] lg:items-center">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[0.35em] text-blue-300">No Events Yet</p>
                            <h2 class="mt-3 font-display text-3xl font-semibold text-white">Start the first certificate program</h2>
                            <p class="mt-3 max-w-xl text-sm leading-7 text-slate-400">
                                Create an event, upload participants, and generate verifiable certificates from the event workspace.
                            </p>
                            <button type="button" onclick="document.getElementById('create-event-modal').showModal()" class="mt-6 rounded-2xl bg-[linear-gradient(135deg,#1E3A8A_0%,#2563EB_58%,#DC2626_100%)] px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-white shadow-sm shadow-black/20 transition hover:bg-blue-600">
                                Create Event
                            </button>
                        </div>
                        <div class="relative min-h-64 overflow-hidden rounded-[1.5rem] border border-white/10 bg-slate-950/70">
                            <div class="absolute left-1/2 top-10 h-40 w-56 -translate-x-1/2 rotate-[-8deg] rounded-2xl border border-blue-300/30 bg-white/10 shadow-[0_0_45px_rgba(37,99,235,0.25)]"></div>
                            <div class="absolute left-1/2 top-20 h-40 w-56 -translate-x-1/2 rotate-[7deg] rounded-2xl border border-red-300/20 bg-slate-900/90 p-5 shadow-sm shadow-black/20">
                                <div class="h-3 w-24 rounded-full bg-blue-300/50"></div>
                                <div class="mt-8 h-2 w-full rounded-full bg-white/15"></div>
                                <div class="mt-3 h-2 w-3/4 rounded-full bg-white/10"></div>
                                <div class="absolute bottom-5 right-5 grid h-12 w-12 place-items-center rounded-xl border border-blue-300/30 bg-blue-500/15 text-xs font-bold text-blue-100">QR</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        <div>
            {{ $events->links() }}
        </div>
    </div>

    <dialog id="create-event-modal" @if ($errors->any() && old('title')) open @endif class="fixed inset-0 m-auto max-h-[calc(100vh-2rem)] w-[calc(100vw-2rem)] max-w-2xl overflow-y-auto rounded-[2rem] border border-white/10 bg-slate-950 p-0 text-slate-100 shadow-sm shadow-black/30 backdrop:bg-slate-950/80">
        <div class="border-b border-white/10 bg-white/5 p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-blue-300">Create Event</p>
                    <h2 class="mt-2 text-2xl font-semibold text-white">New certificate program</h2>
                </div>
                <form method="dialog">
                    <button type="submit" class="rounded-full border border-white/10 px-3 py-2 text-sm font-semibold text-slate-300 transition hover:bg-white/5">Close</button>
                </form>
            </div>
        </div>

        <form method="POST" action="{{ route('events.store') }}" class="p-6">
            @csrf
            <div class="grid gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="modal_title" class="mb-2 block text-sm font-medium text-slate-200">Event Name</label>
                    <input id="modal_title" name="title" type="text" value="{{ old('title', $event->title) }}" required class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">
                </div>
                <div>
                    <label for="modal_event_date" class="mb-2 block text-sm font-medium text-slate-200">Date</label>
                    <input id="modal_event_date" name="event_date" type="date" value="{{ old('event_date', optional($event->event_date)->format('Y-m-d')) }}" required class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">
                </div>
                <div>
                    <label for="modal_organizer_name" class="mb-2 block text-sm font-medium text-slate-200">Facilitator</label>
                    <input id="modal_organizer_name" name="organizer_name" type="text" value="{{ old('organizer_name', $event->organizer_name) }}" required class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">
                </div>
                <div class="md:col-span-2">
                    <label for="modal_description" class="mb-2 block text-sm font-medium text-slate-200">Description</label>
                    <textarea id="modal_description" name="description" rows="4" class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">{{ old('description', $event->description) }}</textarea>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap justify-end gap-3">
                <button type="submit" class="rounded-2xl bg-[linear-gradient(135deg,#1E3A8A_0%,#2563EB_58%,#DC2626_100%)] px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-white shadow-sm shadow-black/20 transition hover:bg-blue-600">
                    Save Event
                </button>
            </div>
        </form>
    </dialog>
</x-app-layout>
