<?php

use App\Models\Room;

it('defaults to english on the public catalog', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee(__('catalog.hero_heading'))
        ->assertSee(__('catalog.meta_description'))
        ->assertSee('hreflang="en"', false)
        ->assertSee('hreflang="de"', false)
        ->assertSee('hreflang="x-default"', false)
        ->assertDontSee(__('catalog.hero_heading', locale: 'de'));

    expect(app()->getLocale())->toBe('en');
    $this->assertTrue(! session()->has('locale') || session('locale') === 'en');
});

it('uses native german buttons and avoids calqued cta labels', function () {
    $room = Room::factory()->published()->create();

    $this->from(route('home'))
        ->get(route('locale.switch', 'de'))
        ->assertSessionHas('locale', 'de');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee(__('nav.create_account', locale: 'de'))
        ->assertSee(__('community.home_teaser_cta', locale: 'de'))
        ->assertDontSee('Loslegen')
        ->assertDontSee('Hausleben')
        ->assertDontSee('Jetzt einziehen bewerben')
        ->assertDontSee('Zum Einzug bewerben');

    $this->get(route('rooms.show', $room))
        ->assertOk()
        ->assertSee(__('rooms.apply_cta', locale: 'de'))
        ->assertDontSee('Jetzt einziehen bewerben');
});

it('shows german catalog and wizard copy after switching locale', function () {
    $room = Room::factory()->published()->create();
    $user = applicant();

    $this->from(route('home'))
        ->get(route('locale.switch', 'de'))
        ->assertRedirect(route('home'))
        ->assertSessionHas('locale', 'de');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee(__('catalog.hero_heading', locale: 'de'))
        ->assertSee(__('catalog.filters.district', locale: 'de'))
        ->assertDontSee(__('catalog.hero_heading', locale: 'en'));

    $this->actingAs($user)
        ->get(route('rooms.apply', $room))
        ->assertOk()
        ->assertSee(__('application.desired_move_in', locale: 'de'))
        ->assertSee(__('application.continue', locale: 'de'))
        ->assertSee(__('application.heading', ['title' => $room->title], 'de'));
});

it('persists the chosen locale across subsequent requests', function () {
    $room = Room::factory()->published()->create();

    $this->from(route('home'))
        ->get(route('locale.switch', 'de'))
        ->assertSessionHas('locale', 'de');

    $this->get(route('home'))
        ->assertOk()
        ->assertSessionHas('locale', 'de')
        ->assertSee(__('catalog.hero_heading', locale: 'de'));

    $this->get(route('rooms.show', $room))
        ->assertOk()
        ->assertSessionHas('locale', 'de')
        ->assertSee(__('rooms.apply_cta', locale: 'de'))
        ->assertSee(__('rooms.meta_description', [
            'type' => $room->type->label(),
            'district' => $room->property->district->label(),
            'rent' => $room->monthlyRentFormatted(),
        ], 'de'));
});

it('rejects unavailable locales', function () {
    $this->get(route('locale.switch', 'fr'))->assertNotFound();
});

it('stores the chosen locale on the authenticated user', function () {
    $user = applicant();

    $this->actingAs($user)
        ->from(route('home'))
        ->get(route('locale.switch', 'de'))
        ->assertSessionHas('locale', 'de');

    expect($user->fresh()->locale)->toBe('de')
        ->and($user->fresh()->preferredLocale())->toBe('de');
});

it('uses a stored user locale when the session has none', function () {
    $user = applicant(['locale' => 'de']);

    $this->actingAs($user)
        ->get(route('home'))
        ->assertOk()
        ->assertSessionHas('locale', 'de')
        ->assertSee(__('catalog.hero_heading', locale: 'de'));
});

it('keeps the filament admin on the default locale without a switcher', function () {
    $this->from(route('home'))
        ->get(route('locale.switch', 'de'))
        ->assertSessionHas('locale', 'de');

    $this->get('/admin/login')
        ->assertOk()
        ->assertDontSee(route('locale.switch', 'de'), false);

    expect(app()->getLocale())->toBe('en');
});

it('switches locale from a query parameter on a public page', function () {
    $this->get(route('home', ['locale' => 'de']))
        ->assertOk()
        ->assertSessionHas('locale', 'de')
        ->assertSee(__('catalog.hero_heading', locale: 'de'));
});

it('ignores an unavailable query locale', function () {
    $this->get(route('home', ['locale' => 'fr']))
        ->assertOk()
        ->assertSee(__('catalog.hero_heading'))
        ->assertDontSee(__('catalog.hero_heading', locale: 'de'));
});

it('does not redirect to an external referer after switching locale', function () {
    $this->withHeader('referer', 'https://evil.example/phish')
        ->get(route('locale.switch', 'de'))
        ->assertRedirect(route('home'))
        ->assertSessionHas('locale', 'de');
});
