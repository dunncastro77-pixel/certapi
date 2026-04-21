<?php

use App\Models\Certificate;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public users can verify a valid certificate', function () {
    $event = Event::factory()->create();
    $participant = Participant::factory()->create([
        'event_id' => $event->id,
    ]);

    $certificate = Certificate::factory()->create([
        'event_id' => $event->id,
        'participant_id' => $participant->id,
        'certificate_id' => 'CERT-VALID-1234',
    ]);

    $this->get(route('certificates.verify', $certificate->certificate_id))
        ->assertSuccessful()
        ->assertSee('Valid Certificate')
        ->assertSee($participant->full_name);
});

test('public users see an invalid state when certificate does not exist', function () {
    $this->get(route('certificates.verify', 'CERT-NOT-FOUND'))
        ->assertSuccessful()
        ->assertSee('Invalid Certificate');
});
