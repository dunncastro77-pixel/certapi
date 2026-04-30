<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredAdminController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\ParticipantImportController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::get('/register', [RegisteredAdminController::class, 'create'])->name('register');
Route::post('/register', [RegisteredAdminController::class, 'store']);

Route::get('/verify/{certificateId}', [VerificationController::class, 'show'])->name('certificates.verify');

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('events', EventController::class);

    Route::post('/events/{event}/participants', [ParticipantController::class, 'store'])->name('events.participants.store');
    Route::delete('/events/{event}/participants/{participant}', [ParticipantController::class, 'destroy'])->name('events.participants.destroy');

    Route::post('/events/{event}/participants/import/preview', [ParticipantImportController::class, 'preview'])->name('events.participants.import.preview');
    Route::post('/events/{event}/participants/import/store', [ParticipantImportController::class, 'store'])->name('events.participants.import.store');
    Route::post('/events/{event}/participants/import/clear', [ParticipantImportController::class, 'destroy'])->name('events.participants.import.destroy');

    Route::get('/events/{event}/certificates/preview', [CertificateController::class, 'preview'])->name('events.certificates.preview');
    Route::post('/events/{event}/certificates/generate', [CertificateController::class, 'generate'])->name('events.certificates.generate');
    Route::get('/events/{event}/certificates/download-all', [CertificateController::class, 'downloadAll'])->name('events.certificates.download-all');
    Route::get('/events/{event}/certificates/{certificate}/download', [CertificateController::class, 'download'])->name('events.certificates.download');
    Route::post('/events/{event}/certificates/{certificate}/resend', [CertificateController::class, 'resend'])->name('events.certificates.resend');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
