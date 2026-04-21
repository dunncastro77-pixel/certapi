<?php

use App\Models\Admin;
use App\Models\Event;
use App\Models\Participant;
use App\Mail\CertificateGeneratedMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

test('admin can generate certificates for an event', function () {
    $admin = Admin::factory()->create();
    $event = Event::factory()->create();
    $participant = Participant::factory()->create([
        'event_id' => $event->id,
    ]);

    actingAs($admin)
        ->post(route('events.certificates.generate', $event), [
            'template' => 'blue',
        ])
        ->assertRedirect(route('events.show', $event));

    $this->assertDatabaseHas('certificates', [
        'event_id' => $event->id,
        'participant_id' => $participant->id,
        'template' => 'blue',
    ]);

    $certificate = $participant->fresh()->certificate;

    expect($certificate)->not->toBeNull();
    expect(File::exists(storage_path('app/private/'.$certificate->pdf_path)))->toBeTrue();
});

test('admin can generate certificates and send them by email immediately', function () {
    Mail::fake();

    $admin = Admin::factory()->create();
    $event = Event::factory()->create();
    $participant = Participant::factory()->create([
        'event_id' => $event->id,
    ]);

    actingAs($admin)
        ->post(route('events.certificates.generate', $event), [
            'template' => 'blue',
            'send_emails' => '1',
        ])
        ->assertRedirect(route('events.show', $event))
        ->assertSessionHas('status', 'Certificates generated and emailed successfully.');

    $certificate = $participant->fresh()->certificate;

    expect($certificate)->not->toBeNull();
    expect($certificate->fresh()->emailed_at)->not->toBeNull();
    expect($participant->fresh()->email_sent_at)->not->toBeNull();

    Mail::assertSent(CertificateGeneratedMail::class, function (CertificateGeneratedMail $mail) use ($participant): bool {
        return $mail->hasTo($participant->email);
    });
});

test('admin can resend a certificate email immediately', function () {
    Mail::fake();

    $admin = Admin::factory()->create();
    $event = Event::factory()->create();
    $participant = Participant::factory()->create([
        'event_id' => $event->id,
    ]);

    actingAs($admin)->post(route('events.certificates.generate', $event), [
        'template' => 'blue',
    ]);

    $certificate = $participant->fresh()->certificate;

    expect($certificate)->not->toBeNull();

    actingAs($admin)
        ->post(route('events.certificates.resend', [$event, $certificate]))
        ->assertRedirect(route('events.show', $event))
        ->assertSessionHas('status', 'Certificate email sent successfully.');

    expect($certificate->fresh()->emailed_at)->not->toBeNull();
    expect($participant->fresh()->email_sent_at)->not->toBeNull();

    Mail::assertSent(CertificateGeneratedMail::class, function (CertificateGeneratedMail $mail) use ($participant): bool {
        return $mail->hasTo($participant->email);
    });
});
