<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Event;
use App\Models\Participant;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CertificateGeneratorService
{
    public function generate(Event $event, Participant $participant, string $template = 'blue'): Certificate
    {
        $template = $this->normalizeTemplate($template);
        $certificateId = $participant->certificate?->certificate_id ?? $this->makeCertificateId();
        $verificationUrl = url('/verify/'.$certificateId);
        $qrCodeSvg = QrCode::format('svg')->size(140)->generate($verificationUrl);
        $pdfPath = 'certificates/event-'.$event->id.'/'.$certificateId.'.pdf';

        $payload = $this->previewData($event, $participant, $template, $certificateId, $verificationUrl, $qrCodeSvg);

        File::ensureDirectoryExists(storage_path('app/private/certificates/event-'.$event->id));

        Pdf::loadView('certificates.pdf', [
            'certificate' => $payload,
            'forPdf' => true,
        ])->save(storage_path('app/private/'.$pdfPath));

        $certificate = Certificate::query()->updateOrCreate(
            ['participant_id' => $participant->id],
            [
                'event_id' => $event->id,
                'certificate_id' => $certificateId,
                'template' => $template,
                'pdf_path' => $pdfPath,
                'qr_code_svg' => $qrCodeSvg,
                'generated_at' => now(),
            ],
        );

        $participant->forceFill([
            'certificate_generated_at' => now(),
        ])->save();

        return $certificate;
    }

    /**
     * @return array<string, mixed>
     */
    public function previewData(
        Event $event,
        Participant $participant,
        string $template = 'blue',
        ?string $certificateId = null,
        ?string $verificationUrl = null,
        ?string $qrCodeSvg = null,
    ): array {
        $template = $this->normalizeTemplate($template);
        $certificateId ??= $participant->certificate?->certificate_id ?? $this->makeCertificateId();
        $verificationUrl ??= url('/verify/'.$certificateId);
        $qrCodeSvg ??= $participant->certificate?->qr_code_svg ?? QrCode::format('svg')->size(140)->generate($verificationUrl);

        return [
            'participant_name' => $participant->full_name,
            'event_title' => $event->title,
            'event_date' => $event->event_date->format('F d, Y'),
            'organizer_name' => $event->organizer_name,
            'certificate_id' => $certificateId,
            'verification_url' => $verificationUrl,
            'template' => $template,
            'qr_code_svg' => $qrCodeSvg,
        ];
    }

    private function makeCertificateId(): string
    {
        return 'CERT-'.now()->format('Ymd').'-'.Str::upper(Str::random(8));
    }

    private function normalizeTemplate(string $template): string
    {
        return in_array($template, ['blue', 'red', 'white'], true) ? $template : 'blue';
    }
}
