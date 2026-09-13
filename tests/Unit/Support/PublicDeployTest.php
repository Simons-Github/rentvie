<?php

use App\Support\PublicDeploy;

it('allows the default local and testing configuration', function () {
    PublicDeploy::assertSafeToServe();

    expect(true)->toBeTrue();
});

it('refuses debug mode outside local and testing', function () {
    $this->app['env'] = 'production';
    config(['app.debug' => true]);

    expect(fn () => PublicDeploy::assertSafeToServe())
        ->toThrow(RuntimeException::class, 'APP_DEBUG');
});

it('refuses a publicly served private disk outside local and testing', function () {
    $this->app['env'] = 'staging';
    config([
        'app.debug' => false,
        'filesystems.disks.local.serve' => true,
    ]);

    expect(fn () => PublicDeploy::assertSafeToServe())
        ->toThrow(RuntimeException::class, 'FILESYSTEM_DISK_SERVE');
});
