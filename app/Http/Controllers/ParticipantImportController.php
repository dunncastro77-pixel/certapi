<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportParticipantsRequest;
use App\Imports\ParticipantsImport;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Maatwebsite\Excel\Facades\Excel;

class ParticipantImportController extends Controller
{
    public function preview(ImportParticipantsRequest $request, Event $event): RedirectResponse
    {
        $import = new ParticipantsImport();
        Excel::import($import, $request->file('participants_file'));

        $rows = collect($import->rows());
        $combinedCount = $event->participants()->count() + $rows->count();

        if ($rows->isEmpty()) {
            return redirect()
                ->route('events.show', $event)
                ->withErrors(['participants_file' => 'The uploaded file did not contain any valid participants.']);
        }

        if ($combinedCount > $event->max_participants) {
            return redirect()
                ->route('events.show', $event)
                ->withErrors(['participants_file' => 'Import would exceed the maximum participant limit for this event.']);
        }

        session()->put($this->previewSessionKey($event), $rows->values()->all());

        return redirect()
            ->route('events.show', $event)
            ->with('status', 'Participant preview loaded. Review the rows before saving.');
    }

    public function store(Event $event): RedirectResponse
    {
        $rows = collect(session()->get($this->previewSessionKey($event), []));

        if ($rows->isEmpty()) {
            return redirect()
                ->route('events.show', $event)
                ->withErrors(['participants_file' => 'There is no import preview to save.']);
        }

        $existingEmails = $event->participants()->pluck('email')->all();

        $payload = $rows
            ->reject(fn (array $row) => in_array($row['email'], $existingEmails, true))
            ->map(fn (array $row) => [
                ...$row,
                'event_id' => $event->id,
                'created_at' => now(),
                'updated_at' => now(),
            ])
            ->all();

        if ($payload !== []) {
            $event->participants()->insert($payload);
        }

        session()->forget($this->previewSessionKey($event));

        return redirect()
            ->route('events.show', $event)
            ->with('status', 'Imported participants saved successfully.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        session()->forget($this->previewSessionKey($event));

        return redirect()
            ->route('events.show', $event)
            ->with('status', 'Import preview cleared.');
    }

    private function previewSessionKey(Event $event): string
    {
        return 'participant-import-preview:'.$event->id;
    }
}
