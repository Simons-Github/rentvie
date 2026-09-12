<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoListingSeeder;

it('refuses to seed demo accounts outside local and testing', function () {
    $original = $this->app['env'];
    $this->app['env'] = 'production';

    try {
        expect(fn () => app(DemoListingSeeder::class)->run())
            ->toThrow(RuntimeException::class, 'DemoListingSeeder must only run in local or testing environments.');
    } finally {
        $this->app['env'] = $original;
    }

    expect(User::query()->where('email', 'admin@rentvie.test')->exists())->toBeFalse();
});

it('skips the demo listing seeder outside local and testing', function () {
    $original = $this->app['env'];
    $this->app['env'] = 'staging';

    try {
        app(DatabaseSeeder::class)->run();
    } finally {
        $this->app['env'] = $original;
    }

    expect(User::query()->where('email', 'admin@rentvie.test')->exists())->toBeFalse();
});
