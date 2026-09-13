<?php

use App\Support\PortfolioDemo;

it('enables registration only in local and testing', function () {
    expect(PortfolioDemo::registrationEnabled())->toBeTrue();

    $this->app['env'] = 'production';

    expect(PortfolioDemo::registrationEnabled())->toBeFalse();
});

it('defaults to sample documents outside local and testing', function () {
    expect(PortfolioDemo::usesSampleDocuments())->toBeFalse();

    $this->app['env'] = 'staging';

    expect(PortfolioDemo::usesSampleDocuments())->toBeTrue();
});

it('honours an explicit sample-documents override only in local and testing', function () {
    config(['rentvie.sample_documents_only' => true]);

    expect(PortfolioDemo::usesSampleDocuments())->toBeTrue();

    config(['rentvie.sample_documents_only' => false]);

    expect(PortfolioDemo::usesSampleDocuments())->toBeFalse();
});

it('keeps sample documents on outside local and testing even if the override is false', function () {
    config(['rentvie.sample_documents_only' => false]);
    $this->app['env'] = 'production';

    expect(PortfolioDemo::usesSampleDocuments())->toBeTrue();
});
