@csrf

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="title" class="mb-2 block text-sm font-medium text-slate-200">Event Title</label>
        <input id="title" name="title" type="text" value="{{ old('title', $event->title) }}" required class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">
    </div>
    <div>
        <label for="event_date" class="mb-2 block text-sm font-medium text-slate-200">Event Date</label>
        <input id="event_date" name="event_date" type="date" value="{{ old('event_date', optional($event->event_date)->format('Y-m-d')) }}" required class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">
    </div>
    <div>
        <label for="organizer_name" class="mb-2 block text-sm font-medium text-slate-200">Organizer Name</label>
        <input id="organizer_name" name="organizer_name" type="text" value="{{ old('organizer_name', $event->organizer_name) }}" required class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">
    </div>
    <div>
        <label for="max_participants" class="mb-2 block text-sm font-medium text-slate-200">Maximum Participants</label>
        <input id="max_participants" name="max_participants" type="number" min="1" max="300" value="{{ old('max_participants', $event->max_participants ?? 300) }}" required class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">
    </div>
    <div class="md:col-span-2">
        <label for="description" class="mb-2 block text-sm font-medium text-slate-200">Description</label>
        <textarea id="description" name="description" rows="5" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">{{ old('description', $event->description) }}</textarea>
    </div>
</div>

<div class="mt-6 flex flex-wrap gap-3">
    <button type="submit" class="rounded-2xl bg-[linear-gradient(135deg,#1E3A8A_0%,#2563EB_70%,#DC2626_100%)] px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-white shadow-lg shadow-blue-950/30">
        {{ $submitLabel }}
    </button>
    <a href="{{ $cancelUrl }}" class="rounded-2xl border border-white/10 px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-slate-300 transition hover:bg-white/5 hover:text-white">
        Cancel
    </a>
</div>
