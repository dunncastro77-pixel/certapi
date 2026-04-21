<?php

namespace App\Mail;

use App\Models\Certificate;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CertificateGeneratedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Certificate $certificate)
    {
        $this->afterCommit();
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your ACLC Certificate Is Ready',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.certificates.generated',
            with: [
                'certificate' => $this->certificate->loadMissing(['event', 'participant']),
            ],
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [
            Attachment::fromPath(storage_path('app/private/'.$this->certificate->pdf_path))
                ->as($this->certificate->certificate_id.'.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
