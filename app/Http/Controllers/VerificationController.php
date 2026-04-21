<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Contracts\View\View;

class VerificationController extends Controller
{
    public function show(string $certificateId): View
    {
        $certificate = Certificate::query()
            ->with(['event', 'participant'])
            ->where('certificate_id', $certificateId)
            ->first();

        return view('verification.show', [
            'certificate' => $certificate,
            'isValid' => $certificate !== null,
        ]);
    }
}
