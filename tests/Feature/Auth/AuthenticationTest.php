<?php

use App\Models\User;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200)
        ->assertSee(__('nav.demo_login_heading'))
        ->assertSee('maya@example.com')
        ->assertDontSee('admin@rentvie.test');
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('login is rate limited after too many failures', function () {
    $user = User::factory()->create();

    for ($attempt = 0; $attempt < 5; $attempt++) {
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
    }

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});

test('login copies a guest locale onto the user', function () {
    $user = User::factory()->applicant()->create();

    $this->from(route('home'))
        ->get(route('locale.switch', 'de'))
        ->assertSessionHas('locale', 'de');

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('dashboard', absolute: false));

    expect($user->fresh()->locale)->toBe('de');

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee(__('dashboard.heading', locale: 'de'));
});

test('login restores the stored locale when the session has none', function () {
    $user = User::factory()->applicant()->create(['locale' => 'de']);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('dashboard', absolute: false));

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSessionHas('locale', 'de')
        ->assertSee(__('dashboard.heading', locale: 'de'));
});

test('logout keeps the chosen locale for the public catalog', function () {
    $user = User::factory()->applicant()->create(['locale' => 'de']);

    $this->actingAs($user)
        ->post('/logout')
        ->assertRedirect('/');

    $this->get(route('home'))
        ->assertOk()
        ->assertSessionHas('locale', 'de')
        ->assertSee(__('catalog.hero_heading', locale: 'de'));
});
