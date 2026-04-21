<?php

use App\Models\Admin;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

test('admin can create update and delete an event', function () {
    $admin = Admin::factory()->create();

    actingAs($admin)
        ->post(route('events.store'), [
            'title' => 'Recognition Day 2026',
            'event_date' => '2026-05-30',
            'description' => 'Annual recognition program.',
            'organizer_name' => 'ACLC College',
            'max_participants' => 300,
        ])
        ->assertRedirect(route('events.index'));

    $event = Event::query()->firstOrFail();

    actingAs($admin)
        ->put(route('events.update', $event), [
            'title' => 'Recognition Day 2026 Updated',
            'event_date' => '2026-05-31',
            'description' => 'Updated description.',
            'organizer_name' => 'ACLC Main Campus',
            'max_participants' => 250,
        ])
        ->assertRedirect(route('events.show', $event));

    $this->assertDatabaseHas('events', [
        'id' => $event->id,
        'title' => 'Recognition Day 2026 Updated',
        'max_participants' => 250,
    ]);

    actingAs($admin)
        ->delete(route('events.destroy', $event))
        ->assertRedirect(route('events.index'));

    $this->assertDatabaseMissing('events', [
        'id' => $event->id,
    ]);
});
