<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CertificateResource;
use App\Models\Certificate;
use App\Models\Event;
use App\Services\CertificateGeneratorService;
use App\Services\CertificateMailerService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CertificateController extends Controller
{
    public function __construct(
        private readonly CertificateGeneratorService $certificateGenerator,
        private readonly CertificateMailerService $certificateMailer,
    ) {}

    public function index(Request $request, Event $event): AnonymousResourceCollection
    {
        $certificates = $event->certificates()
            ->with(['event', 'participant'])
            ->latest()
            ->paginate($request->integer('per_page', 15));

        return CertificateResource::collection($certificates);
    }

    public function generate(Request $request, Event $event): AnonymousResourceCollection
    {
        abort_if($event->hasGeneratedCertificates(), 423, 'This event is closed because certificates have already been generated.');

        $validated = $request->validate([
            'template' => ['nullable', 'string', Rule::in(['theme_1', 'theme_2', 'theme_3', 'blue', 'red', 'white'])],
            'send_emails' => ['nullable', 'boolean'],
        ]);

        $template = $validated['template'] ?? 'theme_1';
        $sendEmails = (bool) ($validated['send_emails'] ?? true);
        $certificates = collect();

        foreach ($event->participants()->with('certificate')->get() as $participant) {
            $certificate = $this->certificateGenerator->generate($event, $participant, $template);

            if ($sendEmails) {
                $this->certificateMailer->send($certificate);
            }

            $certificates->push($certificate->load(['event', 'participant']));
        }

        if ($certificates->isNotEmpty()) {
            $event->forceFill(['generated_at' => now()])->save();
        }

        return CertificateResource::collection($certificates);
    }

    public function show(Event $event, Certificate $certificate): CertificateResource
    {
        abort_unless($certificate->event_id === $event->id, 404);

        $certificate->load(['event', 'participant']);

        return CertificateResource::make($certificate);
    }

    public function download(Event $event, Certificate $certificate): BinaryFileResponse
    {
        abort_unless($certificate->event_id === $event->id, 404);

        return response()->download(storage_path('app/private/'.$certificate->pdf_path));
    }

    public function resend(Event $event, Certificate $certificate): CertificateResource
    {
        abort_unless($certificate->event_id === $event->id, 404);

        $this->certificateMailer->send($certificate);

        return CertificateResource::make($certificate->fresh()->load(['event', 'participant']));
    }
}
