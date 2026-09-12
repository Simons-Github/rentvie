<?php

use App\Models\Amenity;

it('translates known amenity slugs in german', function () {
    $amenity = Amenity::factory()->create([
        'name' => 'Washing machine',
        'slug' => 'washing-machine',
    ]);

    app()->setLocale('de');

    expect($amenity->label())->toBe('Waschmaschine');
});

it('falls back to the stored name when no translation exists', function () {
    $amenity = Amenity::factory()->create([
        'name' => 'Rooftop terrace',
        'slug' => 'rooftop-terrace',
    ]);

    app()->setLocale('de');

    expect($amenity->label())->toBe('Rooftop terrace');
});
