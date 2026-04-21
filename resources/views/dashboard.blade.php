<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.35em] text-blue-300">Dashboard</p>
                <h1 class="mt-3 font-display text-4xl font-semibold text-white">Student Certificate Generator</h1>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-400">
                    Manage ACLC-themed events, upload participants, generate personalized certificates, and keep public verification links ready for every certificate you issue.
                </p>
            </div>

            <a href="{{ route('events.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-[linear-gradient(135deg,#1E3A8A_0%,#2563EB_70%,#DC2626_100%)] px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-white shadow-xl shadow-blue-950/30">
                Create Event
            </a>
        </div>
    </x-slot>

    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-[1.75rem] border border-white/10 bg-white/5 p-6">
            <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Events</p>
            <p class="mt-4 text-4xl font-semibold text-white">{{ $stats['events'] }}</p>
        </div>
        <div class="rounded-[1.75rem] border border-white/10 bg-white/5 p-6">
            <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Participants</p>
            <p class="mt-4 text-4xl font-semibold text-white">{{ $stats['participants'] }}</p>
        </div>
        <div class="rounded-[1.75rem] border border-white/10 bg-white/5 p-6">
            <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Certificates</p>
            <p class="mt-4 text-4xl font-semibold text-white">{{ $stats['certificates'] }}</p>
        </div>
        <div class="rounded-[1.75rem] border border-white/10 bg-white/5 p-6">
            <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Pending Events</p>
            <p class="mt-4 text-4xl font-semibold text-white">{{ $stats['pending_events'] }}</p>
        </div>
    </div>

    <div class="mt-8 rounded-[2rem] border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/20 backdrop-blur">
        <div class="mb-5 flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Event History</p>
                <h2 class="mt-2 text-2xl font-semibold text-white">Recent events and generation progress</h2>
            </div>
            <a href="{{ route('events.index') }}" class="text-sm font-semibold text-blue-300 hover:text-white">View all events</a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-white/10 text-left text-sm">
                <thead class="text-xs uppercase tracking-[0.25em] text-slate-400">
                    <tr>
                        <th class="pb-3">Event</th>
                        <th class="pb-3">Date</th>
                        <th class="pb-3">Participants</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 text-slate-200">
                    @forelse ($events as $event)
                        <tr>
                            <td class="py-4">
                                <p class="font-semibold text-white">{{ $event->title }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $event->organizer_name }}</p>
                            </td>
                            <td class="py-4">{{ $event->event_date->format('M d, Y') }}</td>
                            <td class="py-4">{{ $event->participants_count }} / {{ $event->max_participants }}</td>
                            <td class="py-4">
                                <span @class([
                                    'rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em]',
                                    'bg-emerald-500/15 text-emerald-200' => $event->statusLabel() === 'Generated',
                                    'bg-amber-500/15 text-amber-200' => $event->statusLabel() !== 'Generated',
                                ])>{{ $event->statusLabel() }}</span>
                            </td>
                            <td class="py-4 text-right">
                                <a href="{{ route('events.show', $event) }}" class="font-semibold text-blue-300 hover:text-white">Open</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">No events yet. Create your first event to get started.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $events->links() }}
        </div>
    </div>
</x-app-layout>
