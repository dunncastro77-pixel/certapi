<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CertificateResource;
use App\Models\Certificate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function __invoke(Request $request, string $certificateId): JsonResponse
    {
        $certificate = Certificate::query()
            ->with(['event', 'participant'])
            ->where('certificate_id', $certificateId)
            ->first();

        return response()->json([
            'valid' => $certificate !== null,
            'certificate' => $certificate === null ? null : CertificateResource::make($certificate)->resolve($request),
        ]);
    }
}
