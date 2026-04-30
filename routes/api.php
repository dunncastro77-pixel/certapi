<?php

use App\Http\Controllers\Api\V1\Auth\LoginController;
use App\Http\Controllers\Api\V1\CertificateController;
use App\Http\Controllers\Api\V1\EventController;
use App\Http\Controllers\Api\V1\ParticipantController;
use App\Http\Controllers\Api\V1\VerificationController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::post('/login', LoginController::class)
        ->name('login');

    Route::get('/certificates/{certificateId}/verify', VerificationController::class)
        ->name('certificates.verify');

    Route::middleware('api.token')->group(function (): void {
        Route::apiResource('events', EventController::class);

        Route::get('/events/{event}/participants', [ParticipantController::class, 'index'])
            ->name('events.participants.index');
        Route::post('/events/{event}/participants', [ParticipantController::class, 'store'])
            ->name('events.participants.store');
        Route::get('/events/{event}/participants/{participant}', [ParticipantController::class, 'show'])
            ->name('events.participants.show');
        Route::delete('/events/{event}/participants/{participant}', [ParticipantController::class, 'destroy'])
            ->name('events.participants.destroy');

        Route::get('/events/{event}/certificates', [CertificateController::class, 'index'])
            ->name('events.certificates.index');
        Route::post('/events/{event}/certificates/generate', [CertificateController::class, 'generate'])
            ->name('events.certificates.generate');
        Route::get('/events/{event}/certificates/{certificate}', [CertificateController::class, 'show'])
            ->name('events.certificates.show');
        Route::get('/events/{event}/certificates/{certificate}/download', [CertificateController::class, 'download'])
            ->name('events.certificates.download');
        Route::post('/events/{event}/certificates/{certificate}/resend', [CertificateController::class, 'resend'])
            ->name('events.certificates.resend');
    });
});
