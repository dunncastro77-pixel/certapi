<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Event;
use App\Models\Participant;
use App\Services\CertificateGeneratorService;
use App\Services\CertificateMailerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use ZipArchive;

class CertificateController extends Controller
{
    public function __construct(
        private readonly CertificateGeneratorService $certificateGenerator,
        private readonly CertificateMailerService $certificateMailer,
    ) {}

    public function preview(Request $request, Event $event): View|RedirectResponse
    {
        if ($event->hasGeneratedCertificates()) {
            return redirect()
                ->route('events.show', $event)
                ->withErrors(['event' => 'This event is closed because certificates have already been generated.']);
        }

        $participantQuery = $event->participants()->with('certificate');

        $participant = $request->filled('participant')
            ? $participantQuery->whereKey($request->integer('participant'))->firstOrFail()
            : $participantQuery->orderBy('last_name')->orderBy('first_name')->first();

        $participant ??= new Participant([
            'first_name' => 'Sample',
            'last_name' => 'Participant',
            'email' => 'sample@aclc.local',
        ]);

        $template = $request->string('template')->toString() ?: ($participant->certificate?->template ?? 'theme_1');
        $preview = $this->certificateGenerator->previewData($event, $participant, $template);

        return view('certificates.preview', compact('event', 'participant', 'template', 'preview'));
    }

    public function generate(Request $request, Event $event): RedirectResponse
    {
        if ($event->hasGeneratedCertificates()) {
            return redirect()
                ->route('events.show', $event)
                ->withErrors(['event' => 'This event is closed because certificates have already been generated.']);
        }

        $template = $request->string('template')->toString() ?: 'theme_1';
        $generated = 0;

        foreach ($event->participants()->with('certificate')->get() as $participant) {
            $certificate = $this->certificateGenerator->generate($event, $participant, $template);
            $generated++;

            $this->certificateMailer->send($certificate);
        }

        if ($generated > 0) {
            $event->forceFill(['generated_at' => now()])->save();
        }

        return redirect()
            ->route('events.show', $event)
            ->with('status', 'Certificates generated and emailed successfully.');
    }

    public function download(Event $event, Certificate $certificate)
    {
        abort_unless($certificate->event_id === $event->id, 404);

        return response()->download(storage_path('app/private/'.$certificate->pdf_path));
    }

    public function downloadAll(Event $event)
    {
        $event->load('certificates');

        if ($event->certificates->isEmpty()) {
            return redirect()
                ->route('events.show', $event)
                ->withErrors(['certificates' => 'Generate certificates first before downloading a ZIP file.']);
        }

        $zipDirectory = storage_path('app/private/zips');
        File::ensureDirectoryExists($zipDirectory);

        $zipPath = $zipDirectory.'/event-'.$event->id.'-certificates.zip';
        $zip = new ZipArchive;
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        foreach ($event->certificates as $certificate) {
            $absolutePath = storage_path('app/private/'.$certificate->pdf_path);

            if (File::exists($absolutePath)) {
                $zip->addFile($absolutePath, basename($absolutePath));
            }
        }

        $zip->close();

        return response()->download($zipPath)->deleteFileAfterSend();
    }

    public function resend(Event $event, Certificate $certificate): RedirectResponse
    {
        abort_unless($certificate->event_id === $event->id, 404);

        $this->certificateMailer->send($certificate);

        return redirect()
            ->route('events.show', $event)
            ->with('status', 'Certificate email sent successfully.');
    }
}
