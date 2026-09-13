<?php

use App\Support\PreferredLocale;

it('accepts only configured locales', function () {
    expect(PreferredLocale::available())->toBe(['en', 'de'])
        ->and(PreferredLocale::isAvailable('en'))->toBeTrue()
        ->and(PreferredLocale::isAvailable('de'))->toBeTrue()
        ->and(PreferredLocale::isAvailable('fr'))->toBeFalse()
        ->and(PreferredLocale::isAvailable(null))->toBeFalse()
        ->and(PreferredLocale::isAvailable(''))->toBeFalse();
});

it('does not persist an unavailable locale', function () {
    $request = request();
    $request->setLaravelSession($this->app['session.store']);

    PreferredLocale::persist($request, 'fr');

    expect($request->session()->get('locale'))->toBeNull();
});

it('persists an available locale on the session and authenticated user', function () {
    $user = applicant(['locale' => 'en']);
    $this->actingAs($user);

    $request = request();
    $request->setLaravelSession($this->app['session.store']);
    $request->setUserResolver(fn () => $user);

    PreferredLocale::persist($request, 'de');

    expect($request->session()->get('locale'))->toBe('de')
        ->and($user->fresh()->locale)->toBe('de');
});
