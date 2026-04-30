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

test('generated events cannot be edited or deleted', function () {
    $admin = Admin::factory()->create();
    $event = Event::factory()->create([
        'generated_at' => now(),
        'title' => 'Security Seminar',
    ]);

    actingAs($admin)
        ->get(route('events.edit', $event))
        ->assertRedirect(route('events.show', $event))
        ->assertInvalid(['event' => 'closed']);

    actingAs($admin)
        ->put(route('events.update', $event), [
            'title' => 'Security Seminar Updated',
            'event_date' => '2026-05-31',
            'description' => 'Updated description.',
            'organizer_name' => 'ACLC Main Campus',
            'max_participants' => 250,
        ])
        ->assertRedirect(route('events.show', $event))
        ->assertInvalid(['event' => 'closed']);

    actingAs($admin)
        ->delete(route('events.destroy', $event))
        ->assertRedirect(route('events.show', $event))
        ->assertInvalid(['event' => 'closed']);

    $this->assertDatabaseHas('events', [
        'id' => $event->id,
        'title' => 'Security Seminar',
        'max_participants' => 300,
    ]);
});

test('event cards do not show percentage progress badges', function () {
    $admin = Admin::factory()->create();

    Event::factory()->create([
        'generated_at' => now(),
        'title' => 'Security Seminar',
    ]);

    actingAs($admin)
        ->get(route('events.index'))
        ->assertOk()
        ->assertSee('Security Seminar')
        ->assertDontSee('Done');
});
