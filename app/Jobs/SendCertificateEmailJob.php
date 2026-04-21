<?php

namespace App\Jobs;

use App\Models\Certificate;
use App\Services\CertificateMailerService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendCertificateEmailJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @var list<int>
     */
    public array $backoff = [1, 5, 15];

    public function __construct(public Certificate $certificate)
    {
    }

    public function handle(CertificateMailerService $certificateMailer): void
    {
        $certificateMailer->send($this->certificate);
    }
}
