<?php

use App\Models\Admin;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

test('admin can add a participant manually', function () {
    $admin = Admin::factory()->create();
    $event = Event::factory()->create();

    $this->actingAs($admin)
        ->from(route('events.show', $event))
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

    $csv = <<<'CSV'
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

test('admin can clear an imported participant preview', function () {
    $admin = Admin::factory()->create();
    $event = Event::factory()->create();

    $csv = <<<'CSV'
first_name,last_name,gmail_address
Ana,Cruz,ana.cruz@gmail.com
Mark,Santos,mark.santos@gmail.com
CSV;

    $file = UploadedFile::fake()->createWithContent('participants.csv', $csv);

    actingAs($admin)
        ->post(route('events.participants.import.preview', $event), [
            'participants_file' => $file,
        ])
        ->assertRedirect(route('events.show', $event))
        ->assertSessionHas('participant-import-preview:'.$event->id);

    actingAs($admin)
        ->post(route('events.participants.import.destroy', $event))
        ->assertRedirect(route('events.show', $event))
        ->assertSessionHas('status', 'Import preview cleared.')
        ->assertSessionMissing('participant-import-preview:'.$event->id);

    $this->assertDatabaseCount('participants', 0);
});

test('admin can preview imported participants with detailed spreadsheet headings', function () {
    $admin = Admin::factory()->create();
    $event = Event::factory()->create();

    $csv = <<<'CSV'
Full Name,Email Address
Ana Marie Cruz,ana.marie.cruz@gmail.com
Mark Santos,mark.santos@gmail.com
CSV;

    $file = UploadedFile::fake()->createWithContent('participants.csv', $csv);

    actingAs($admin)
        ->post(route('events.participants.import.preview', $event), [
            'participants_file' => $file,
        ])
        ->assertRedirect(route('events.show', $event))
        ->assertSessionHas('participant-import-preview:'.$event->id, [
            [
                'first_name' => 'Ana Marie',
                'last_name' => 'Cruz',
                'email' => 'ana.marie.cruz@gmail.com',
            ],
            [
                'first_name' => 'Mark',
                'last_name' => 'Santos',
                'email' => 'mark.santos@gmail.com',
            ],
        ]);
});

test('upload preview skips existing participants before checking event capacity', function () {
    $admin = Admin::factory()->create();
    $event = Event::factory()->create([
        'max_participants' => 2,
    ]);

    Participant::factory()->for($event)->create([
        'email' => 'ana.cruz@gmail.com',
    ]);

    $csv = <<<'CSV'
first_name,last_name,gmail_address
Ana,Cruz,ana.cruz@gmail.com
Mark,Santos,mark.santos@gmail.com
CSV;

    $file = UploadedFile::fake()->createWithContent('participants.csv', $csv);

    actingAs($admin)
        ->post(route('events.participants.import.preview', $event), [
            'participants_file' => $file,
        ])
        ->assertRedirect(route('events.show', $event))
        ->assertSessionHas('participant-import-preview:'.$event->id, [
            [
                'first_name' => 'Mark',
                'last_name' => 'Santos',
                'email' => 'mark.santos@gmail.com',
            ],
        ]);
});

test('generated events cannot change participants', function () {
    $admin = Admin::factory()->create();
    $event = Event::factory()->create([
        'generated_at' => now(),
    ]);
    $participant = Participant::factory()->for($event)->create();

    actingAs($admin)
        ->post(route('events.participants.store', $event), [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane.doe@gmail.com',
        ])
        ->assertRedirect(route('events.show', $event))
        ->assertInvalid(['event' => 'closed']);

    actingAs($admin)
        ->delete(route('events.participants.destroy', [$event, $participant]))
        ->assertRedirect(route('events.show', $event))
        ->assertInvalid(['event' => 'closed']);

    $this->assertDatabaseHas('participants', [
        'id' => $participant->id,
    ]);

    $this->assertDatabaseMissing('participants', [
        'event_id' => $event->id,
        'email' => 'jane.doe@gmail.com',
    ]);
});

test('generated events cannot preview bulk participant imports', function () {
    $admin = Admin::factory()->create();
    $event = Event::factory()->create([
        'generated_at' => now(),
    ]);

    $csv = <<<'CSV'
first_name,last_name,gmail_address
Ana,Cruz,ana.cruz@gmail.com
CSV;

    $file = UploadedFile::fake()->createWithContent('participants.csv', $csv);

    actingAs($admin)
        ->post(route('events.participants.import.preview', $event), [
            'participants_file' => $file,
        ])
        ->assertRedirect(route('events.show', $event))
        ->assertInvalid(['event' => 'closed'])
        ->assertSessionMissing('participant-import-preview:'.$event->id);
});
