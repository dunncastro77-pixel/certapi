<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreParticipantRequest;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Http\RedirectResponse;

class ParticipantController extends Controller
{
    public function store(StoreParticipantRequest $request, Event $event): RedirectResponse
    {
        if ($event->hasGeneratedCertificates()) {
            return redirect()
                ->route('events.show', $event)
                ->withErrors(['event' => 'This event is closed because certificates have already been generated.']);
        }

        $event->participants()->create($request->validated());

        return redirect()
            ->route('events.show', $event)
            ->with('status', 'Participant added successfully.');
    }

    public function destroy(Event $event, Participant $participant): RedirectResponse
    {
        abort_unless($participant->event_id === $event->id, 404);

        if ($event->hasGeneratedCertificates()) {
            return redirect()
                ->route('events.show', $event)
                ->withErrors(['event' => 'This event is closed because certificates have already been generated.']);
        }

        $participant->delete();

        return redirect()
            ->route('events.show', $event)
            ->with('status', 'Participant removed successfully.');
    }
}
