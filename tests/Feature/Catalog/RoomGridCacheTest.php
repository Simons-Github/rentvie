<?php

use App\Actions\Application\AcceptApplicationAction;
use App\Livewire\RoomIndex;
use App\Models\Application;
use App\Models\Room;
use App\Services\Catalog\RoomGridCache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

it('rehydrates eager-loaded relations from a serialized grid page', function () {
    Room::factory()->published()->create(['title' => 'Serialized Altbau']);

    $page = app(RoomGridCache::class)->paginate([], 1);
    $rehydrated = unserialize(serialize($page));

    expect($rehydrated->first()->title)->toBe('Serialized Altbau')
        ->and($rehydrated->first()->property->district->label())->not->toBeEmpty()
        ->and($rehydrated->first()->relationLoaded('coverImage'))->toBeTrue()
        ->and($rehydrated->first()->relationLoaded('amenities'))->toBeTrue();
});

it('does not query rooms again while the grid cache is warm', function () {
    $room = Room::factory()->published()->create(['title' => 'Cached Altbau room']);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Cached Altbau room');

    DB::enableQueryLog();

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Cached Altbau room');

    $roomQueries = collect(DB::getQueryLog())
        ->filter(fn (array $query): bool => str_contains($query['query'], 'from `rooms`'))
        ->count();

    DB::disableQueryLog();

    expect($roomQueries)->toBe(0)
        ->and($room->fresh()->title)->toBe('Cached Altbau room');
});

it('keeps separate cache entries per filter combination', function () {
    $visible = Room::factory()->published()->create([
        'title' => 'Filter-cache single',
        'monthly_rent_cents' => 70000,
    ]);
    $hidden = Room::factory()->published()->studio()->create([
        'title' => 'Filter-cache studio',
        'monthly_rent_cents' => 140000,
    ]);

    Livewire::test(RoomIndex::class)
        ->assertSee($visible->title)
        ->assertSee($hidden->title)
        ->set('max_price', 800)
        ->assertSee($visible->title)
        ->assertDontSee($hidden->title);

    $this->get(route('home'))
        ->assertSee($visible->title)
        ->assertSee($hidden->title);
});

it('drops a room from the cached grid when it is unpublished', function () {
    $room = Room::factory()->published()->create(['title' => 'Soon hidden loft']);

    $this->get(route('home'))->assertSee('Soon hidden loft');

    $room->update(['is_published' => false]);

    $this->get(route('home'))->assertDontSee('Soon hidden loft');
});

it('drops occupied rooms from the cached grid after accept', function () {
    Storage::fake('local');

    $room = Room::factory()->published()->create(['title' => 'About to be taken']);
    $application = Application::factory()->for($room)->create();

    $this->get(route('home'))->assertSee('About to be taken');

    app(AcceptApplicationAction::class)->handle($application, admin());

    $this->get(route('home'))->assertDontSee('About to be taken');
});

it('bumps the grid cache version on inventory writes', function () {
    expect(RoomGridCache::version())->toBe(1);

    Room::factory()->published()->create();

    expect(RoomGridCache::version())->toBeGreaterThan(1);
});
