<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Event;
use App\Services\CertificateGeneratorService;
use App\Services\CertificateMailerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use ZipArchive;

class CertificateController extends Controller
{
    public function __construct(
        private readonly CertificateGeneratorService $certificateGenerator,
        private readonly CertificateMailerService $certificateMailer,
    ) {}

    public function preview(Request $request, Event $event)
    {
        $participant = $event->participants()
            ->with('certificate')
            ->when(
                $request->filled('participant'),
                fn ($query) => $query->whereKey($request->integer('participant')),
                fn ($query) => $query->orderBy('last_name')->orderBy('first_name'),
            )
            ->firstOrFail();

        $template = $request->string('template')->toString() ?: ($participant->certificate?->template ?? 'blue');
        $preview = $this->certificateGenerator->previewData($event, $participant, $template);

        return view('certificates.preview', compact('event', 'participant', 'template', 'preview'));
    }

    public function generate(Request $request, Event $event): RedirectResponse
    {
        $template = $request->string('template')->toString() ?: 'blue';
        $sendEmails = $request->boolean('send_emails');
        $generated = 0;

        foreach ($event->participants()->with('certificate')->get() as $participant) {
            $certificate = $this->certificateGenerator->generate($event, $participant, $template);
            $generated++;

            if ($sendEmails) {
                $this->certificateMailer->send($certificate);
            }
        }

        if ($generated > 0) {
            $event->forceFill(['generated_at' => now()])->save();
        }

        return redirect()
            ->route('events.show', $event)
            ->with('status', $sendEmails ? 'Certificates generated and emailed successfully.' : 'Certificates generated successfully.');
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
        $zip = new ZipArchive();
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
