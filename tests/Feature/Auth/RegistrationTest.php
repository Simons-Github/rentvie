<?php

use App\Enums\RoleName;
use App\Models\User;
use Filament\Facades\Filament;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
    expect(auth()->user()->hasRole(RoleName::Applicant))->toBeTrue()
        ->and(auth()->user()->hasVerifiedEmail())->toBeTrue()
        ->and(auth()->user()->canAccessPanel(Filament::getPanel('admin')))->toBeFalse();
});

test('registration ignores attempted admin role assignment', function () {
    $this->post('/register', [
        'name' => 'Intruder',
        'email' => 'intruder@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'admin',
        'roles' => ['admin'],
    ]);

    $user = User::query()->where('email', 'intruder@example.com')->first();

    expect($user)->not->toBeNull()
        ->and($user->hasRole(RoleName::Admin))->toBeFalse()
        ->and($user->hasRole(RoleName::Applicant))->toBeTrue();
});
