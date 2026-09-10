<?php

use App\Enums\ListingKind;
use App\Enums\RoomType;
use App\Livewire\RoomIndex;
use App\Models\District;
use App\Models\Property;
use App\Models\Room;
use Livewire\Livewire;

it('shows published rooms on the home grid', function () {
    $visible = Room::factory()->published()->create(['title' => 'Visible Altbau room']);
    Room::factory()->unpublished()->create(['title' => 'Hidden draft room']);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Visible Altbau room')
        ->assertDontSee('Hidden draft room')
        ->assertSee($visible->monthlyRentFormatted())
        ->assertSee('all-inclusive', false);
});

it('returns 404 for unpublished room details', function () {
    $room = Room::factory()->unpublished()->create();

    $this->get(route('rooms.show', $room))->assertNotFound();
});

it('renders unique seo tags on a published room', function () {
    $room = Room::factory()->published()->create([
        'title' => 'Canal-view single with tall windows',
    ]);

    $this->get(route('rooms.show', $room))
        ->assertOk()
        ->assertSee('Canal-view single with tall windows — '.config('app.name'), false)
        ->assertSee('Registration possible')
        ->assertSee('all-inclusive', false);
});

it('filters rooms by district, type, kind and price', function () {
    $neubau = District::factory()->create(['number' => 7, 'name' => 'Neubau', 'slug' => '7-neubau']);
    $leopoldstadt = District::factory()->create(['number' => 2, 'name' => 'Leopoldstadt', 'slug' => '2-leopoldstadt']);

    $wg = Property::factory()->published()->create([
        'district_id' => $neubau->id,
        'kind' => ListingKind::SharedFlat,
    ]);
    $apartment = Property::factory()->published()->create([
        'district_id' => $leopoldstadt->id,
        'kind' => ListingKind::Apartment,
    ]);

    $cheapSingle = Room::factory()->published()->create([
        'property_id' => $wg->id,
        'title' => 'Cheap Neubau single',
        'type' => RoomType::Single,
        'monthly_rent_cents' => 70000,
    ]);
    $studio = Room::factory()->published()->create([
        'property_id' => $apartment->id,
        'title' => 'Leopoldstadt studio loft',
        'type' => RoomType::Studio,
        'monthly_rent_cents' => 130000,
    ]);

    Livewire::test(RoomIndex::class)
        ->assertSee($cheapSingle->title)
        ->assertSee($studio->title)
        ->set('district', $neubau->id)
        ->assertSee($cheapSingle->title)
        ->assertDontSee($studio->title)
        ->set('district', '')
        ->set('type', RoomType::Studio->value)
        ->assertSee($studio->title)
        ->assertDontSee($cheapSingle->title)
        ->set('type', '')
        ->set('kind', ListingKind::SharedFlat->value)
        ->assertSee($cheapSingle->title)
        ->assertDontSee($studio->title)
        ->set('kind', '')
        ->set('min_price', 1000)
        ->assertSee($studio->title)
        ->assertDontSee($cheapSingle->title)
        ->set('min_price', '')
        ->set('max_price', 800)
        ->assertSee($cheapSingle->title)
        ->assertDontSee($studio->title);
});

it('hides rooms that are not yet available on the selected date', function () {
    $soon = Room::factory()->published()->create([
        'title' => 'Ready this week',
        'available_from' => now()->toDateString(),
    ]);
    $later = Room::factory()->published()->create([
        'title' => 'Ready next month',
        'available_from' => now()->addMonth()->toDateString(),
    ]);

    Livewire::test(RoomIndex::class)
        ->assertSee($soon->title)
        ->assertSee($later->title)
        ->set('available_from', now()->toDateString())
        ->assertSee($soon->title)
        ->assertDontSee($later->title);
});
