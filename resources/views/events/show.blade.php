<x-app-layout>
    @php
        $isGenerated = $event->hasGeneratedCertificates();
    @endphp

    <x-slot name="header">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.35em] text-blue-300">Event Workspace</p>
                <h1 class="mt-3 font-display text-4xl font-semibold text-white">{{ $event->title }}</h1>
                <p class="mt-3 text-sm leading-7 text-slate-400">
                    {{ $event->event_date->format('F d, Y') }} • {{ $event->organizer_name }} • {{ $event->participants_count }} / {{ $event->max_participants }} participants
                </p>
            </div>

            @unless ($isGenerated)
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('events.certificates.preview', [$event, 'template' => 'theme_1']) }}" class="rounded-2xl border border-blue-400/20 px-5 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-blue-200 hover:bg-blue-500/10">Preview</a>
                    <a href="{{ route('events.edit', $event) }}" class="rounded-2xl border border-white/10 px-5 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-slate-200 hover:bg-white/5">Edit</a>
                </div>
            @endunless
        </div>
    </x-slot>

    <div class="grid gap-6 xl:grid-cols-[1.1fr_0.9fr]">
        <div class="space-y-6">
            <section class="rounded-[2rem] border border-white/10 bg-slate-900/80 p-6 shadow-sm shadow-black/10">
                <h2 class="text-2xl font-semibold text-white">Event Details</h2>
                <p class="mt-4 text-sm leading-7 text-slate-300">{{ $event->description ?: 'No description provided for this event yet.' }}</p>
            </section>

            <section class="rounded-[2rem] border border-white/10 bg-slate-900/80 p-6 shadow-sm shadow-black/10">
                <div class="mb-5 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Participants</p>
                        <h2 class="mt-2 text-2xl font-semibold text-white">{{ $isGenerated ? 'Closed participant list' : 'Manual entry and upload preview' }}</h2>
                    </div>

                    <form method="GET" action="{{ route('events.show', $event) }}" class="flex gap-3">
                        <input type="text" name="participant_search" value="{{ request('participant_search') }}" placeholder="Search participants" class="rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">
                        <button type="submit" class="rounded-2xl border border-white/10 px-4 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-slate-200 hover:bg-white/5">Search</button>
                    </form>
                </div>

                @unless ($isGenerated)
                    <form method="POST" action="{{ route('events.participants.store', $event) }}" class="grid gap-4 rounded-[1.75rem] border border-white/10 bg-white/5 p-5 md:grid-cols-3">
                        @csrf
                        <input name="first_name" type="text" value="{{ old('first_name') }}" placeholder="First Name" required class="rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">
                        <input name="last_name" type="text" value="{{ old('last_name') }}" placeholder="Last Name" required class="rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">
                        <input name="email" type="email" value="{{ old('email') }}" placeholder="Gmail Address" required class="rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white outline-none transition focus:border-blue-400/60 focus:ring-2 focus:ring-blue-500/20">
                        <div class="md:col-span-3">
                            <button type="submit" class="rounded-2xl bg-blue-600 px-5 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-white shadow-sm shadow-black/20">Add Participant</button>
                        </div>
                    </form>

                    <div class="mt-5 grid gap-5 lg:grid-cols-2">
                        <form method="POST" action="{{ route('events.participants.import.preview', $event) }}" enctype="multipart/form-data" class="rounded-[1.75rem] border border-white/10 bg-white/5 p-5">
                            @csrf
                            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Bulk Upload</p>
                            <p class="mt-2 text-sm leading-6 text-slate-300">Upload a CSV or Excel file. The preview accepts separate name columns or a full name column, then checks for new Gmail addresses before saving.</p>
                            <div class="mt-4 overflow-hidden rounded-2xl border border-white/10 bg-slate-950/45 text-xs">
                                <div class="grid grid-cols-3 border-b border-white/10 bg-white/5 text-slate-300">
                                    <span class="px-3 py-2 font-semibold">first_name</span>
                                    <span class="px-3 py-2 font-semibold">last_name</span>
                                    <span class="px-3 py-2 font-semibold">gmail_address</span>
                                </div>
                                <div class="grid grid-cols-3 text-slate-400">
                                    <span class="px-3 py-2">Ana</span>
                                    <span class="px-3 py-2">Cruz</span>
                                    <span class="break-all px-3 py-2">ana.cruz@gmail.com</span>
                                </div>
                                <div class="grid grid-cols-3 border-t border-white/10 text-slate-400">
                                    <span class="px-3 py-2">Mark</span>
                                    <span class="px-3 py-2">Santos</span>
                                    <span class="break-all px-3 py-2">mark.santos@gmail.com</span>
                                </div>
                            </div>
                            <p class="mt-3 text-xs leading-5 text-slate-500">Also accepted: Full Name + Email, Name + Gmail, or Email Address. Non-Gmail, blank, duplicate, and already-added emails are skipped.</p>
                            <input name="participants_file" type="file" accept=".csv,.xlsx,.xls" required class="mt-4 block w-full rounded-2xl border border-dashed border-white/15 bg-slate-950/40 px-4 py-6 text-sm text-slate-300 file:mr-4 file:rounded-full file:border-0 file:bg-blue-500/15 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-blue-100 hover:file:bg-blue-500/25">
                            <button type="submit" class="mt-4 rounded-2xl bg-red-600 px-5 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-white shadow-sm shadow-black/20">Preview Upload</button>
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
                                        <button type="submit" class="rounded-2xl border border-white/10 px-5 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-slate-200 hover:bg-white/5">Clear</button>
                                    </form>
                                </div>
                            @else
                                <p class="mt-4 text-sm text-slate-400">No upload preview is waiting to be saved.</p>
                            @endif
                        </div>
                    </div>
                @endunless

                <div class="mt-6 space-y-3">
                    @forelse ($participants as $participant)
                        <div class="content-auto grid gap-4 rounded-[1.5rem] border border-white/10 bg-slate-950/40 p-4 text-sm lg:grid-cols-[minmax(0,1.35fr)_minmax(0,1.55fr)] xl:grid-cols-[minmax(0,1.25fr)_minmax(0,1.45fr)_auto] xl:items-center">
                            <div class="min-w-0">
                                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">Participant</p>
                                <p class="mt-2 truncate font-semibold text-white" title="{{ $participant->full_name }}">{{ $participant->full_name }}</p>
                            </div>

                            <div class="min-w-0">
                                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">Gmail Address</p>
                                <p class="mt-2 break-all text-slate-300">{{ $participant->email }}</p>
                            </div>

                            <div class="grid gap-3 sm:grid-cols-2 xl:col-span-2 xl:grid-cols-[minmax(0,1fr)_minmax(0,1fr)]">
                                <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
                                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Certificate</p>
                                    @if ($participant->certificate_generated_at)
                                        <p class="mt-2 text-sm font-semibold text-emerald-200">{{ $participant->certificate_generated_at->format('M d, Y') }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $participant->certificate_generated_at->format('h:i A') }}</p>
                                    @else
                                        <span class="mt-2 inline-flex rounded-full border border-amber-300/20 bg-amber-500/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-amber-200">Pending</span>
                                    @endif
                                </div>

                                <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
                                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Email</p>
                                    @if ($participant->email_sent_at)
                                        <p class="mt-2 text-sm font-semibold text-blue-200">{{ $participant->email_sent_at->format('M d, Y') }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $participant->email_sent_at->format('h:i A') }}</p>
                                    @else
                                        <span class="mt-2 inline-flex rounded-full border border-slate-300/15 bg-white/5 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-slate-300">Not sent</span>
                                    @endif
                                </div>
                            </div>

                            @unless ($isGenerated)
                                <form method="POST" action="{{ route('events.participants.destroy', [$event, $participant]) }}" onsubmit="return confirm('Remove this participant?');" class="flex justify-end xl:col-start-3 xl:row-span-2 xl:row-start-1 xl:items-center">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-full border border-red-400/20 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-red-200 transition hover:bg-red-500/10">Delete</button>
                                </form>
                            @endunless
                        </div>
                    @empty
                        <div class="rounded-[1.5rem] border border-dashed border-white/10 bg-slate-950/30 px-5 py-8 text-center text-sm text-slate-400">
                            No participants added yet.
                        </div>
                    @endforelse
                </div>

                <div class="mt-6">{{ $participants->links() }}</div>
            </section>
        </div>

        <div class="space-y-6">
            <section class="rounded-[2rem] border border-white/10 bg-slate-900/80 p-6 shadow-sm shadow-black/10">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Certificate Studio</p>
                <h2 class="mt-2 text-2xl font-semibold text-white">{{ $isGenerated ? 'Download and resend certificates' : 'Generate, preview, and email certificates' }}</h2>

                @unless ($isGenerated)
                    <form method="POST" action="{{ route('events.certificates.generate', $event) }}" class="mt-5 space-y-5">
                        @csrf
                        <div>
                            <p class="mb-3 block text-sm font-medium text-slate-200">Design Theme</p>
                            <div class="grid gap-3">
                                @foreach ([
                                    ['value' => 'theme_1', 'label' => 'Theme 1', 'image' => 'images/1.jpg', 'description' => 'Blue academic wave layout with official ACLC header marks.'],
                                    ['value' => 'theme_2', 'label' => 'Theme 2', 'image' => 'images/2.jpg', 'description' => 'Red and silver geometric layout with a clean center field.'],
                                    ['value' => 'theme_3', 'label' => 'Theme 3', 'image' => 'images/4.jpg', 'description' => 'Modern blue hexagon layout with technical edge accents.'],
                                ] as $theme)
                                    <label class="group grid cursor-pointer gap-3 rounded-[1.25rem] border border-white/10 bg-slate-950/45 p-3 transition hover:border-blue-300/40 hover:bg-white/5 sm:grid-cols-[150px_1fr_auto] sm:items-center">
                                        <input type="radio" name="template" value="{{ $theme['value'] }}" class="mt-1 rounded-full border-white/20 bg-slate-900 text-blue-500 focus:ring-blue-500/30 sm:order-3" @checked($loop->first)>
                                        <img src="{{ asset($theme['image']) }}" alt="{{ $theme['label'] }} certificate preview" class="aspect-[2000/1414] w-full rounded-xl border border-white/10 object-cover sm:w-[150px]">
                                        <span>
                                            <span class="block font-semibold text-white">{{ $theme['label'] }}</span>
                                            <span class="mt-1 block text-sm leading-6 text-slate-400">{{ $theme['description'] }}</span>
                                            <a href="{{ route('events.certificates.preview', [$event, 'template' => $theme['value']]) }}" class="mt-3 inline-flex rounded-full border border-blue-400/20 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-blue-200 transition hover:bg-blue-500/10">Preview</a>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid gap-3 md:grid-cols-2">
                            <button type="submit" class="rounded-2xl bg-[linear-gradient(135deg,#1E3A8A_0%,#2563EB_70%,#DC2626_100%)] px-5 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-white shadow-sm shadow-black/20">Generate Certificates</button>
                            <a href="{{ route('events.certificates.preview', [$event, 'template' => 'theme_1']) }}" class="rounded-2xl border border-white/10 px-5 py-3 text-center text-sm font-semibold uppercase tracking-[0.2em] text-slate-200 transition hover:bg-white/5">Open Theme 1 Preview</a>
                        </div>
                    </form>
                @endunless

                <div class="mt-5 grid gap-3">
                    <a href="{{ route('events.certificates.download-all', $event) }}" class="rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-3 text-center text-sm font-semibold uppercase tracking-[0.2em] text-emerald-100 transition hover:bg-emerald-500/15">Download All Certificates ZIP</a>
                </div>
            </section>

            <section class="rounded-[2rem] border border-white/10 bg-slate-900/80 p-6 shadow-sm shadow-black/10">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">Issued Certificates</p>
                <div class="mt-4 space-y-3">
                    @forelse ($recentCertificates as $certificate)
                        <div class="content-auto rounded-[1.5rem] border border-white/10 bg-white/5 p-4">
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
