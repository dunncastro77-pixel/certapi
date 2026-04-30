<?php

use App\Mail\CertificateGeneratedMail;
use App\Models\Admin;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    config(['services.certapi.token' => 'postman-test-token']);
});

test('api login returns a bearer token for valid admin credentials', function () {
    $admin = Admin::factory()->create([
        'email' => 'admin@example.com',
        'password' => 'secret-password',
    ]);

    $this->postJson('/api/v1/login', [
        'email' => 'admin@example.com',
        'password' => 'secret-password',
    ])
        ->assertOk()
        ->assertJsonPath('token_type', 'Bearer')
        ->assertJsonPath('access_token', 'postman-test-token')
        ->assertJsonPath('admin.id', $admin->id)
        ->assertJsonPath('admin.email', 'admin@example.com');
});

test('api login rejects invalid admin credentials', function () {
    Admin::factory()->create([
        'email' => 'admin@example.com',
        'password' => 'secret-password',
    ]);

    $this->postJson('/api/v1/login', [
        'email' => 'admin@example.com',
        'password' => 'wrong-password',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('email');
});

test('api rejects requests without a bearer token', function () {
    $this->getJson('/api/v1/events')
        ->assertUnauthorized()
        ->assertJson([
            'HTTP 403' => 'You do not have permission to access this resource.',
        ]);
});

test('api can create and list events', function () {
    $this->withToken('postman-test-token')
        ->postJson('/api/v1/events', [
            'title' => 'Security Seminar',
            'event_date' => '2026-05-25',
            'description' => 'Certificate API test event.',
            'organizer_name' => 'Mr. Josh Suaze',
            'max_participants' => 300,
        ])
        ->assertCreated()
        ->assertJsonPath('data.title', 'Security Seminar')
        ->assertJsonPath('data.event_date', '2026-05-25');

    $this->withToken('postman-test-token')
        ->getJson('/api/v1/events')
        ->assertOk()
        ->assertJsonPath('data.0.title', 'Security Seminar');
});

test('api can add participants and generate certificates', function () {
    Mail::fake();

    $event = Event::factory()->create();

    $participantResponse = $this->withToken('postman-test-token')
        ->postJson("/api/v1/events/{$event->id}/participants", [
            'first_name' => 'Jan Michael',
            'last_name' => 'Bona',
            'email' => 'jan.michael.bona@gmail.com',
        ])
        ->assertCreated()
        ->assertJsonPath('data.full_name', 'Jan Michael Bona');

    $participantId = $participantResponse->json('data.id');

    $certificateResponse = $this->withToken('postman-test-token')
        ->postJson("/api/v1/events/{$event->id}/certificates/generate", [
            'template' => 'theme_1',
            'send_emails' => true,
        ])
        ->assertOk()
        ->assertJsonPath('data.0.participant_id', $participantId);

    $certificateId = $certificateResponse->json('data.0.certificate_id');

    Mail::assertSent(CertificateGeneratedMail::class);

    $this->getJson("/api/v1/certificates/{$certificateId}/verify")
        ->assertOk()
        ->assertJsonPath('valid', true)
        ->assertJsonPath('certificate.certificate_id', $certificateId);
});

test('public verification reports invalid certificates', function () {
    $this->getJson('/api/v1/certificates/CERT-NOT-REAL/verify')
        ->assertOk()
        ->assertJsonPath('valid', false)
        ->assertJsonPath('certificate', null);
});
