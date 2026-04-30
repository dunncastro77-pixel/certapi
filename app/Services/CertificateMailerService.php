<?php

namespace App\Services;

use App\Mail\CertificateGeneratedMail;
use App\Models\Certificate;
use Illuminate\Support\Facades\Mail;

class CertificateMailerService
{
    public function __construct(private readonly CertificateGeneratorService $certificateGenerator) {}

    public function send(Certificate $certificate): void
    {
        $certificate = $this->certificateGenerator->ensureImage($certificate);
        $certificate->loadMissing(['event', 'participant']);

        Mail::to($certificate->participant->email)->send(new CertificateGeneratedMail($certificate));

        $certificate->forceFill([
            'emailed_at' => now(),
        ])->save();

        $certificate->participant->forceFill([
            'email_sent_at' => now(),
        ])->save();
    }
}
