<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.35em] text-blue-300">Event Management</p>
                <h1 class="mt-3 font-display text-4xl font-semibold text-white">Manage academic events</h1>
            </div>
            <a href="{{ route('events.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-[linear-gradient(135deg,#1E3A8A_0%,#2563EB_70%,#DC2626_100%)] px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-white shadow-xl shadow-blue-950/30">
                New Event
            </a>
        </div>
    </x-slot>

    <div class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/20 backdrop-blur">
        <form method="GET" action="{{ route('events.index') }}" class="mb-6 flex flex-col gap-3 md:flex-row">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title, organizer, or description" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">
            <button type="submit" class="rounded-2xl border border-white/10 px-5 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-slate-200 transition hover:bg-white/5">Search</button>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-white/10 text-left text-sm">
                <thead class="text-xs uppercase tracking-[0.25em] text-slate-400">
                    <tr>
                        <th class="pb-3">Event Name</th>
                        <th class="pb-3">Date</th>
                        <th class="pb-3">Participants</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 text-right">Actions</th>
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
                            <td class="py-4">{{ $event->participants_count }}</td>
                            <td class="py-4">
                                <span @class([
                                    'rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em]',
                                    'bg-emerald-500/15 text-emerald-200' => $event->statusLabel() === 'Generated',
                                    'bg-amber-500/15 text-amber-200' => $event->statusLabel() !== 'Generated',
                                ])>{{ $event->statusLabel() }}</span>
                            </td>
                            <td class="py-4">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('events.show', $event) }}" class="rounded-full border border-blue-400/20 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-blue-200 hover:bg-blue-500/10">View</a>
                                    <a href="{{ route('events.edit', $event) }}" class="rounded-full border border-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-slate-200 hover:bg-white/5">Edit</a>
                                    <form method="POST" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('Delete this event and all related records?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full border border-red-400/20 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-red-200 hover:bg-red-500/10">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">No events found.</td>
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
