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

test('registration stores the session locale on the new user', function () {
    $this->from(route('home'))
        ->get(route('locale.switch', 'de'))
        ->assertSessionHas('locale', 'de');

    $this->post('/register', [
        'name' => 'Locale User',
        'email' => 'locale-user@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect(route('dashboard', absolute: false));

    $user = User::query()->where('email', 'locale-user@example.com')->first();

    expect($user)->not->toBeNull()
        ->and($user->locale)->toBe('de');

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee(__('dashboard.heading', locale: 'de'));
});

test('registration requires a matching password confirmation', function () {
    $this->from('/register')
        ->post('/register', [
            'name' => 'Test User',
            'email' => 'mismatch@example.com',
            'password' => 'password',
            'password_confirmation' => 'different',
        ])
        ->assertSessionHasErrors('password')
        ->assertRedirect('/register');

    $this->assertGuest();
    expect(User::query()->where('email', 'mismatch@example.com')->exists())->toBeFalse();
});

test('registration rejects a duplicate email', function () {
    $user = User::factory()->create();

    $this->from('/register')
        ->post('/register', [
            'name' => 'Copycat',
            'email' => $user->email,
            'password' => 'password',
            'password_confirmation' => 'password',
        ])
        ->assertSessionHasErrors('email')
        ->assertRedirect('/register');

    $this->assertGuest();
});
