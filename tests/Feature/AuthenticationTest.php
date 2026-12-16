<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function registrationPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'New Commander',
        'email' => 'commander@example.test',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'account_type' => 'player',
    ], $overrides);
}

it('shows the login and registration pages', function () {
    $this->get('/login')->assertOk()->assertSee('Вхід до ангару');
    $this->get('/register')->assertOk()->assertSee('Реєстрація');
});

it('registers a regular player account', function () {
    $response = $this->post('/register', registrationPayload());

    $response->assertRedirect('/');
    $this->assertAuthenticated();

    $user = User::where('email', 'commander@example.test')->first();

    expect($user)->not->toBeNull()
        ->and($user->is_admin)->toBeFalse()
        ->and($user->isAdmin())->toBeFalse();
});

it('requires the invite code for administrator registration', function () {
    config(['admin.registration_code' => 'SECRET-CODE']);

    $this->post('/register', registrationPayload([
        'email' => 'fake-admin@example.test',
        'account_type' => 'admin',
        'admin_code' => 'wrong-code',
    ]))->assertSessionHasErrors('admin_code');

    $this->assertGuest();
    $this->assertDatabaseMissing('users', ['email' => 'fake-admin@example.test']);

    $this->post('/register', registrationPayload([
        'email' => 'real-admin@example.test',
        'account_type' => 'admin',
        'admin_code' => 'SECRET-CODE',
    ]))->assertRedirect('/admin');

    $this->assertAuthenticated();

    expect(User::where('email', 'real-admin@example.test')->first()->isAdmin())->toBeTrue();
});

it('disables administrator registration when no invite code is configured', function () {
    config(['admin.registration_code' => null]);

    $this->post('/register', registrationPayload([
        'email' => 'blocked-admin@example.test',
        'account_type' => 'admin',
        'admin_code' => '',
    ]))->assertSessionHasErrors('admin_code');

    $this->assertGuest();
});

it('logs a user in and out', function () {
    $user = User::factory()->create(['password' => 'password123']);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password123',
    ])->assertRedirect('/');

    $this->assertAuthenticatedAs($user);

    $this->post('/logout')->assertRedirect('/');

    $this->assertGuest();
});

it('rejects invalid credentials', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});
