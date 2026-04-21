<?php

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

test('guest can view the login page', function () {
    $this->get(route('login'))->assertSuccessful();
});

test('admin can log in', function () {
    $admin = Admin::factory()->create([
        'password' => 'password',
    ]);

    $this->post(route('login'), [
        'email' => $admin->email,
        'password' => 'password',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($admin);
});

test('admin can create another administrator account', function () {
    $admin = Admin::factory()->create();

    actingAs($admin)
        ->post(route('register'), [
            'name' => 'Second Admin',
            'email' => 'second-admin@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])
        ->assertRedirect(route('dashboard'));

    $this->assertDatabaseHas('admins', [
        'email' => 'second-admin@example.com',
    ]);
});
