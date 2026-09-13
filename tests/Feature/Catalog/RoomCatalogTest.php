<?php

use App\Actions\Application\AcceptApplicationAction;
use App\Enums\ListingKind;
use App\Enums\RoomType;
use App\Livewire\RoomIndex;
use App\Models\Application;
use App\Models\District;
use App\Models\Property;
use App\Models\Room;
use Database\Seeders\DemoListingSeeder;
use Database\Seeders\DistrictSeeder;
use Illuminate\Support\Facades\Storage;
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

it('embeds a youtube video tour and ignores unknown urls', function () {
    $room = Room::factory()->published()->create([
        'title' => 'Canal-view single with tall windows',
        'video_tour_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
    ]);

    $this->get(route('rooms.show', $room))
        ->assertOk()
        ->assertSee('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', false)
        ->assertSee(__('rooms.video_tour'))
        ->assertDontSee(__('rooms.video_coming_soon'));
});

it('shows a coming soon state when the video tour url is missing or unsafe', function () {
    $room = Room::factory()->published()->create([
        'video_tour_url' => 'https://evil.example/watch?v=dQw4w9WgXcQ',
    ]);

    $this->get(route('rooms.show', $room))
        ->assertOk()
        ->assertSee(__('rooms.video_coming_soon'))
        ->assertDontSee('evil.example', false);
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

it('shows cover photos for the demo studio listings', function () {
    $this->seed(DistrictSeeder::class);
    $this->seed(DemoListingSeeder::class);

    $kitchenette = Room::query()
        ->where('slug', 'move-in-ready-studio-with-kitchenette')
        ->with('coverImage')
        ->firstOrFail();
    $compact = Room::query()
        ->where('slug', 'compact-studio-for-a-first-vienna-year')
        ->with('coverImage')
        ->firstOrFail();

    expect($kitchenette->coverImage?->url())
        ->toStartWith('https://images.unsplash.com/photo-')
        ->and($compact->coverImage?->url())
        ->toStartWith('https://images.unsplash.com/photo-')
        ->and($kitchenette->coverImage->url())
        ->not->toBe($compact->coverImage->url());

    $this->get(route('rooms.show', $kitchenette))
        ->assertOk()
        ->assertSee($kitchenette->coverImage->url())
        ->assertDontSee(asset('images/room-placeholder.svg'));

    $this->get(route('rooms.show', $compact))
        ->assertOk()
        ->assertSee($compact->coverImage->url())
        ->assertDontSee(asset('images/room-placeholder.svg'));
});

it('shows a reserved note instead of apply on an occupied published room', function () {
    Storage::fake('local');

    $room = Room::factory()->published()->create(['title' => 'Already taken courtyard']);
    $application = Application::factory()->for($room)->create();

    app(AcceptApplicationAction::class)->handle($application, admin());

    $this->get(route('rooms.show', $room))
        ->assertOk()
        ->assertSee('Already taken courtyard')
        ->assertSee(__('rooms.reserved'))
        ->assertDontSee(__('rooms.apply_cta'));
});

it('returns 404 for a published room on an unpublished property', function () {
    $property = Property::factory()->draft()->create();
    $room = Room::factory()->create([
        'property_id' => $property->id,
        'is_published' => true,
        'title' => 'Hidden draft-house loft',
    ]);

    $this->get(route('rooms.show', $room))->assertNotFound();

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Hidden draft-house loft');
});

it('shows the empty filter state when no rooms match', function () {
    Room::factory()->published()->create([
        'title' => 'Expensive studio loft',
        'monthly_rent_cents' => 180000,
    ]);

    Livewire::test(RoomIndex::class)
        ->set('max_price', 1)
        ->assertSee(__('catalog.empty'))
        ->assertDontSee('Expensive studio loft');
});

it('paginates the public room grid', function () {
    Room::factory()->published()->count(10)->create();

    Livewire::test(RoomIndex::class)
        ->assertSee(__('catalog.page', ['current' => 1, 'last' => 2]))
        ->call('nextPage')
        ->assertSee(__('catalog.page', ['current' => 2, 'last' => 2]));
});
