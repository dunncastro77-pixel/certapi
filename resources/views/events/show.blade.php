<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.35em] text-blue-300">Event Workspace</p>
                <h1 class="mt-3 font-display text-4xl font-semibold text-white">{{ $event->title }}</h1>
                <p class="mt-3 text-sm leading-7 text-slate-400">
                    {{ $event->event_date->format('F d, Y') }} • {{ $event->organizer_name }} • {{ $event->participants_count }} / {{ $event->max_participants }} participants
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('events.certificates.preview', [$event, 'template' => 'blue']) }}" class="rounded-2xl border border-blue-400/20 px-5 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-blue-200 hover:bg-blue-500/10">Preview</a>
                <a href="{{ route('events.edit', $event) }}" class="rounded-2xl border border-white/10 px-5 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-slate-200 hover:bg-white/5">Edit</a>
            </div>
        </div>
    </x-slot>

    <div class="grid gap-6 xl:grid-cols-[1.1fr_0.9fr]">
        <div class="space-y-6">
            <section class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/20 backdrop-blur">
                <h2 class="text-2xl font-semibold text-white">Event Details</h2>
                <p class="mt-4 text-sm leading-7 text-slate-300">{{ $event->description ?: 'No description provided for this event yet.' }}</p>
            </section>

            <section class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/20 backdrop-blur">
                <div class="mb-5 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Participants</p>
                        <h2 class="mt-2 text-2xl font-semibold text-white">Manual entry and upload preview</h2>
                    </div>

                    <form method="GET" action="{{ route('events.show', $event) }}" class="flex gap-3">
                        <input type="text" name="participant_search" value="{{ request('participant_search') }}" placeholder="Search participants" class="rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">
                        <button type="submit" class="rounded-2xl border border-white/10 px-4 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-slate-200 hover:bg-white/5">Search</button>
                    </form>
                </div>

                <form method="POST" action="{{ route('events.participants.store', $event) }}" class="grid gap-4 rounded-[1.75rem] border border-white/10 bg-white/5 p-5 md:grid-cols-3">
                    @csrf
                    <input name="first_name" type="text" value="{{ old('first_name') }}" placeholder="First Name" required class="rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">
                    <input name="last_name" type="text" value="{{ old('last_name') }}" placeholder="Last Name" required class="rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">
                    <input name="email" type="email" value="{{ old('email') }}" placeholder="Gmail Address" required class="rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">
                    <div class="md:col-span-3">
                        <button type="submit" class="rounded-2xl bg-blue-600 px-5 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-white shadow-lg shadow-blue-950/30">Add Participant</button>
                    </div>
                </form>

                <div class="mt-5 grid gap-5 lg:grid-cols-2">
                    <form method="POST" action="{{ route('events.participants.import.preview', $event) }}" enctype="multipart/form-data" class="rounded-[1.75rem] border border-white/10 bg-white/5 p-5">
                        @csrf
                        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Bulk Upload</p>
                        <p class="mt-2 text-sm text-slate-300">Upload a CSV or Excel file with `first_name`, `last_name`, and `gmail_address` or `email` columns.</p>
                        <input name="participants_file" type="file" accept=".csv,.xlsx,.xls" required class="mt-4 block w-full rounded-2xl border border-dashed border-white/15 bg-slate-950/40 px-4 py-6 text-sm text-slate-300">
                        <button type="submit" class="mt-4 rounded-2xl bg-red-600 px-5 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-white shadow-lg shadow-red-950/30">Preview Upload</button>
                    </form>

                    <div class="rounded-[1.75rem] border border-white/10 bg-white/5 p-5">
                        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Preview Queue</p>
                        @if ($importPreviewRows->isNotEmpty())
                            <div class="mt-4 space-y-3">
                                @foreach ($importPreviewRows as $row)
                                    <div class="rounded-2xl border border-white/10 bg-slate-950/50 px-4 py-3 text-sm">
                                        <p class="font-semibold text-white">{{ $row['first_name'] }} {{ $row['last_name'] }}</p>
                                        <p class="mt-1 text-slate-400">{{ $row['email'] }}</p>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-4 flex flex-wrap gap-3">
                                <form method="POST" action="{{ route('events.participants.import.store', $event) }}">
                                    @csrf
                                    <button type="submit" class="rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-white">Save Preview</button>
                                </form>
                                <form method="POST" action="{{ route('events.participants.import.destroy', $event) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-2xl border border-white/10 px-5 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-slate-200 hover:bg-white/5">Clear</button>
                                </form>
                            </div>
                        @else
                            <p class="mt-4 text-sm text-slate-400">No upload preview is waiting to be saved.</p>
                        @endif
                    </div>
                </div>

                <div class="mt-6 overflow-x-auto">
                    <table class="min-w-full divide-y divide-white/10 text-left text-sm">
                        <thead class="text-xs uppercase tracking-[0.25em] text-slate-400">
                            <tr>
                                <th class="pb-3">Name</th>
                                <th class="pb-3">Gmail</th>
                                <th class="pb-3">Certificate</th>
                                <th class="pb-3">Email</th>
                                <th class="pb-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5 text-slate-200">
                            @forelse ($participants as $participant)
                                <tr>
                                    <td class="py-4"><p class="font-semibold text-white">{{ $participant->full_name }}</p></td>
                                    <td class="py-4">{{ $participant->email }}</td>
                                    <td class="py-4">{{ $participant->certificate_generated_at?->format('M d, Y h:i A') ?? 'Pending' }}</td>
                                    <td class="py-4">{{ $participant->email_sent_at?->format('M d, Y h:i A') ?? 'Not sent' }}</td>
                                    <td class="py-4 text-right">
                                        <form method="POST" action="{{ route('events.participants.destroy', [$event, $participant]) }}" onsubmit="return confirm('Remove this participant?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-full border border-red-400/20 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-red-200 hover:bg-red-500/10">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-400">No participants added yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">{{ $participants->links() }}</div>
            </section>
        </div>

        <div class="space-y-6">
            <section class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/20 backdrop-blur">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Certificate Studio</p>
                <h2 class="mt-2 text-2xl font-semibold text-white">Generate, preview, and email certificates</h2>

                <form method="POST" action="{{ route('events.certificates.generate', $event) }}" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="template" class="mb-2 block text-sm font-medium text-slate-200">Design Template</label>
                        <select id="template" name="template" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">
                            <option value="blue">Blue Theme</option>
                            <option value="red">Red Theme</option>
                            <option value="white">White Theme</option>
                        </select>
                    </div>

                    <label class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-300">
                        <input type="checkbox" name="send_emails" value="1" class="rounded border-white/20 bg-slate-900 text-blue-500 focus:ring-blue-500/30">
                        Send email after generation
                    </label>

                    <div class="grid gap-3 md:grid-cols-2">
                        <button type="submit" class="rounded-2xl bg-[linear-gradient(135deg,#1E3A8A_0%,#2563EB_70%,#DC2626_100%)] px-5 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-white shadow-lg shadow-blue-950/30">Generate Certificates</button>
                        <a href="{{ route('events.certificates.preview', $event) }}" class="rounded-2xl border border-white/10 px-5 py-3 text-center text-sm font-semibold uppercase tracking-[0.2em] text-slate-200 transition hover:bg-white/5">Open Preview</a>
                    </div>
                </form>

                <div class="mt-5 grid gap-3">
                    <a href="{{ route('events.certificates.download-all', $event) }}" class="rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-3 text-center text-sm font-semibold uppercase tracking-[0.2em] text-emerald-100 transition hover:bg-emerald-500/15">Download All Certificates ZIP</a>
                </div>
            </section>

            <section class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/20 backdrop-blur">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Issued Certificates</p>
                <div class="mt-4 space-y-3">
                    @forelse ($recentCertificates as $certificate)
                        <div class="rounded-[1.5rem] border border-white/10 bg-white/5 p-4">
                            <p class="font-semibold text-white">{{ $certificate->participant->full_name }}</p>
                            <p class="mt-1 text-xs uppercase tracking-[0.2em] text-slate-400">{{ $certificate->certificate_id }}</p>
                            <div class="mt-4 flex flex-wrap gap-2">
                                <a href="{{ route('events.certificates.download', [$event, $certificate]) }}" class="rounded-full border border-blue-400/20 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-blue-200 hover:bg-blue-500/10">Download</a>
                                <form method="POST" action="{{ route('events.certificates.resend', [$event, $certificate]) }}">
                                    @csrf
                                    <button type="submit" class="rounded-full border border-red-400/20 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-red-200 hover:bg-red-500/10">Resend Email</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">No certificates generated yet.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
