<?php

use App\Models\CommunityEvent;
use App\Models\Room;
use App\Models\User;
use Database\Seeders\CommunityEventSeeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ShowcaseSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Hash;

it('returns 404 for registration outside local and testing', function () {
    $this->app['env'] = 'production';

    $this->get('/register')->assertNotFound();

    $this->withoutMiddleware(ValidateCsrfToken::class)
        ->post('/register', [
            'name' => 'Stranger',
            'email' => 'stranger@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])
        ->assertNotFound();

    expect(User::query()->where('email', 'stranger@example.com')->exists())->toBeFalse();
});

it('hides the register CTA and shows the demo banner in production', function () {
    $this->app['env'] = 'production';

    $this->get(route('home'))
        ->assertOk()
        ->assertSee(__('nav.demo_banner'))
        ->assertDontSee(__('nav.create_account'), false)
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});

it('sends noindex headers and a disallowing robots file by default', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
        ->assertSee('name="robots" content="noindex, nofollow"', false);

    $this->get('/robots.txt')
        ->assertOk()
        ->assertSee('Disallow: /', false);
});

it('allows indexing when explicitly enabled', function () {
    config(['rentvie.indexable' => true]);

    $this->get(route('home'))
        ->assertOk()
        ->assertHeaderMissing('X-Robots-Tag')
        ->assertDontSee('name="robots" content="noindex, nofollow"', false);

    $this->get('/robots.txt')
        ->assertOk()
        ->assertSee("User-agent: *\nDisallow:\n", false);
});

it('refuses to seed community events outside local and testing', function () {
    $original = $this->app['env'];
    $this->app['env'] = 'production';

    try {
        expect(fn () => app(CommunityEventSeeder::class)->run())
            ->toThrow(RuntimeException::class, 'CommunityEventSeeder must only run in local or testing environments.');
    } finally {
        $this->app['env'] = $original;
    }

    expect(CommunityEvent::query()->exists())->toBeFalse();
});

it('skips demo listings and community events when seeding outside local and testing', function () {
    $original = $this->app['env'];
    $this->app['env'] = 'staging';

    try {
        app(DatabaseSeeder::class)->run();
    } finally {
        $this->app['env'] = $original;
    }

    expect(User::query()->where('email', 'admin@rentvie.test')->exists())->toBeFalse()
        ->and(Room::query()->exists())->toBeFalse()
        ->and(CommunityEvent::query()->exists())->toBeFalse();
});

it('seeds showcase inventory with a strong operator password', function () {
    config([
        'rentvie.showcase.admin_email' => 'ops@example.com',
        'rentvie.showcase.admin_password' => 'correct-horse-battery',
        'rentvie.showcase.applicant_password' => 'applicant-demo',
    ]);

    $this->app['env'] = 'production';

    app(ShowcaseSeeder::class)->run();

    $admin = User::query()->where('email', 'ops@example.com')->first();
    $maya = User::query()->where('email', 'maya@example.com')->first();

    expect($admin)->not->toBeNull()
        ->and($admin->isAdmin())->toBeTrue()
        ->and(Hash::check('correct-horse-battery', $admin->password))->toBeTrue()
        ->and(Hash::check('password', $admin->password))->toBeFalse()
        ->and($maya)->not->toBeNull()
        ->and($maya->isApplicant())->toBeTrue()
        ->and(Hash::check('applicant-demo', $maya->password))->toBeTrue()
        ->and(Room::query()->published()->exists())->toBeTrue()
        ->and(CommunityEvent::query()->exists())->toBeTrue();
});

it('rejects a showcase operator password of password', function () {
    config([
        'rentvie.showcase.admin_email' => 'ops@example.com',
        'rentvie.showcase.admin_password' => 'password',
        'rentvie.showcase.applicant_password' => 'applicant-demo',
    ]);

    expect(fn () => app(ShowcaseSeeder::class)->run())
        ->toThrow(RuntimeException::class, 'SHOWCASE_ADMIN_PASSWORD');
});

it('keeps the private local disk from being http served', function () {
    expect(config('filesystems.disks.local.serve'))->toBeFalse();
});

it('shows the demo banner on the filament login page', function () {
    $this->get('/admin/login')
        ->assertOk()
        ->assertSee(__('nav.demo_banner'));
});
