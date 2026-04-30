<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::query()
            ->withCount(['participants', 'certificates'])
            ->search($request->string('search')->toString())
            ->latest('event_date')
            ->paginate(10)
            ->withQueryString();

        return view('events.index', [
            'events' => $events,
            'event' => new Event([
                'max_participants' => 300,
            ]),
        ]);
    }

    public function create(): View
    {
        return view('events.create', [
            'event' => new Event([
                'max_participants' => 300,
            ]),
        ]);
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        Event::query()->create([
            ...$request->validated(),
            'max_participants' => $request->integer('max_participants', 300),
        ]);

        return redirect()
            ->route('events.index')
            ->with('status', 'Event created successfully.');
    }

    public function show(Request $request, Event $event): View
    {
        $event->loadCount(['participants', 'certificates']);

        $participants = $event->participants()
            ->with('certificate')
            ->search($request->string('participant_search')->toString())
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(12)
            ->withQueryString();

        $recentCertificates = $event->certificates()
            ->with('participant')
            ->latest()
            ->take(10)
            ->get();

        $importPreviewRows = collect(session('participant-import-preview:'.$event->id, []));

        return view('events.show', compact('event', 'participants', 'importPreviewRows', 'recentCertificates'));
    }

    public function edit(Event $event): View|RedirectResponse
    {
        if ($event->hasGeneratedCertificates()) {
            return redirect()
                ->route('events.show', $event)
                ->withErrors(['event' => 'This event is closed because certificates have already been generated.']);
        }

        return view('events.edit', compact('event'));
    }

    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        if ($event->hasGeneratedCertificates()) {
            return redirect()
                ->route('events.show', $event)
                ->withErrors(['event' => 'This event is closed because certificates have already been generated.']);
        }

        $event->update([
            ...$request->validated(),
            'max_participants' => $request->integer('max_participants', 300),
        ]);

        return redirect()
            ->route('events.show', $event)
            ->with('status', 'Event updated successfully.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        if ($event->hasGeneratedCertificates()) {
            return redirect()
                ->route('events.show', $event)
                ->withErrors(['event' => 'This event is closed because certificates have already been generated.']);
        }

        $event->delete();

        return redirect()
            ->route('events.index')
            ->with('status', 'Event deleted successfully.');
    }
}
