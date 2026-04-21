<?php

use App\Models\Admin;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

test('admin can add a participant manually', function () {
    $admin = Admin::factory()->create();
    $event = Event::factory()->create();

    actingAs($admin)
        ->post(route('events.participants.store', $event), [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane.doe@gmail.com',
        ])
        ->assertRedirect(route('events.show', $event));

    $this->assertDatabaseHas('participants', [
        'event_id' => $event->id,
        'email' => 'jane.doe@gmail.com',
    ]);
});

test('admin can preview and save imported participants', function () {
    $admin = Admin::factory()->create();
    $event = Event::factory()->create();

    $csv = <<<CSV
first_name,last_name,gmail_address
Ana,Cruz,ana.cruz@gmail.com
Mark,Santos,mark.santos@gmail.com
CSV;

    $file = UploadedFile::fake()->createWithContent('participants.csv', $csv);

    actingAs($admin)
        ->post(route('events.participants.import.preview', $event), [
            'participants_file' => $file,
        ])
        ->assertRedirect(route('events.show', $event));

    actingAs($admin)
        ->post(route('events.participants.import.store', $event))
        ->assertRedirect(route('events.show', $event));

    $this->assertDatabaseCount('participants', 2);
});
