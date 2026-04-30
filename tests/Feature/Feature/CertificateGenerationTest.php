<?php

use App\Mail\CertificateGeneratedMail;
use App\Models\Admin;
use App\Models\Certificate;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

test('admin can generate certificates for an event', function () {
    Mail::fake();

    $admin = Admin::factory()->create();
    $event = Event::factory()->create();
    $participant = Participant::factory()->create([
        'event_id' => $event->id,
    ]);

    actingAs($admin)
        ->post(route('events.certificates.generate', $event), [
            'template' => 'theme_1',
        ])
        ->assertRedirect(route('events.show', $event))
        ->assertSessionHas('status', 'Certificates generated and emailed successfully.');

    $this->assertDatabaseHas('certificates', [
        'event_id' => $event->id,
        'participant_id' => $participant->id,
        'template' => 'theme_1',
    ]);

    $certificate = $participant->fresh()->certificate;

    expect($certificate)->not->toBeNull();

    $certificatePath = storage_path('app/private/'.$certificate->pdf_path);

    expect(File::exists($certificatePath))->toBeTrue();
    expect(pathinfo($certificate->pdf_path, PATHINFO_EXTENSION))->toBe('jpg');
    expect(image_type_to_mime_type(getimagesize($certificatePath)[2]))->toBe('image/jpeg');
    expect($certificate->fresh()->emailed_at)->not->toBeNull();
    expect($participant->fresh()->email_sent_at)->not->toBeNull();

    Mail::assertSent(CertificateGeneratedMail::class, function (CertificateGeneratedMail $mail) use ($certificate, $participant): bool {
        return $mail->hasTo($participant->email)
            && $mail->hasAttachment(
                Attachment::fromPath(storage_path('app/private/'.$certificate->pdf_path))
                    ->as($certificate->certificate_id.'.jpg')
                    ->withMime('image/jpeg')
            );
    });
});

test('admin can preview a certificate theme before adding participants', function () {
    $admin = Admin::factory()->create();
    $event = Event::factory()->create();

    actingAs($admin)
        ->get(route('events.certificates.preview', [$event, 'template' => 'theme_2']))
        ->assertSuccessful()
        ->assertSee('Sample Participant')
        ->assertSee('Certificate of Participation');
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
            'template' => 'theme_1',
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
        'template' => 'theme_1',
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

test('generated events cannot regenerate certificates', function () {
    Mail::fake();

    $admin = Admin::factory()->create();
    $event = Event::factory()->create([
        'generated_at' => now(),
    ]);

    Participant::factory()->create([
        'event_id' => $event->id,
    ]);

    actingAs($admin)
        ->post(route('events.certificates.generate', $event), [
            'template' => 'theme_1',
        ])
        ->assertRedirect(route('events.show', $event))
        ->assertInvalid(['event' => 'closed']);

    $this->assertDatabaseCount('certificates', 0);
    Mail::assertNothingSent();
});

test('generated event workspace only shows download and resend certificate actions', function () {
    $admin = Admin::factory()->create();
    $event = Event::factory()->create([
        'generated_at' => now(),
    ]);
    $participant = Participant::factory()->for($event)->create();

    Certificate::factory()->for($event)->for($participant)->create();

    actingAs($admin)
        ->get(route('events.show', $event))
        ->assertOk()
        ->assertSee('Download All Certificates ZIP')
        ->assertSee('Download')
        ->assertSee('Resend Email')
        ->assertDontSee('Add Participant')
        ->assertDontSee('Preview Upload')
        ->assertDontSee('Generate Certificates')
        ->assertDontSee('Edit');
});
