<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportParticipantsRequest;
use App\Imports\ParticipantsImport;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class ParticipantImportController extends Controller
{
    public function preview(ImportParticipantsRequest $request, Event $event): RedirectResponse
    {
        if ($event->hasGeneratedCertificates()) {
            return redirect()
                ->route('events.show', $event)
                ->withErrors(['event' => 'This event is closed because certificates have already been generated.']);
        }

        $import = new ParticipantsImport;

        try {
            Excel::import($import, $request->file('participants_file'));
        } catch (Throwable) {
            return redirect()
                ->route('events.show', $event)
                ->withErrors(['participants_file' => 'The uploaded file could not be read. Please use a CSV, XLSX, or XLS file with the sample columns shown below.']);
        }

        $existingEmails = $event->participants()->pluck('email')->all();
        $rows = collect($import->rows())
            ->reject(fn (array $row): bool => in_array($row['email'], $existingEmails, true))
            ->values();
        $combinedCount = $event->participants()->count() + $rows->count();

        if ($rows->isEmpty()) {
            return redirect()
                ->route('events.show', $event)
                ->withErrors(['participants_file' => 'The uploaded file did not contain any valid new Gmail participants.']);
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
        if ($event->hasGeneratedCertificates()) {
            return redirect()
                ->route('events.show', $event)
                ->withErrors(['event' => 'This event is closed because certificates have already been generated.']);
        }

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

    public function destroy(Request $request, Event $event): RedirectResponse
    {
        if ($event->hasGeneratedCertificates()) {
            return redirect()
                ->route('events.show', $event)
                ->withErrors(['event' => 'This event is closed because certificates have already been generated.']);
        }

        $request->session()->forget($this->previewSessionKey($event));

        return redirect()
            ->route('events.show', $event)
            ->with('status', 'Import preview cleared.');
    }

    private function previewSessionKey(Event $event): string
    {
        return 'participant-import-preview:'.$event->id;
    }
}
