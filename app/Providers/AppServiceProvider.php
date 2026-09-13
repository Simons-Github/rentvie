<?php

namespace App\Providers;

use App\Listeners\HandleStripeWebhook;
use App\Payments\LeaseCheckoutGateway;
use App\Payments\StripeLeaseCheckoutGateway;
use App\Services\Catalog\RoomGridCache;
use App\Support\PublicDeploy;
use App\Support\StripeTestMode;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Cashier\Events\WebhookReceived;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(LeaseCheckoutGateway::class, StripeLeaseCheckoutGateway::class);
    }

    public function boot(): void
    {
        Model::preventLazyLoading($this->app->environment('testing'));

        PublicDeploy::assertSafeToServe();
        StripeTestMode::assertConfiguredKeysAreTestMode();

        if (config('rentvie.force_https')) {
            URL::forceScheme('https');
        }

        RoomGridCache::observeInventory();

        Event::listen(WebhookReceived::class, HandleStripeWebhook::class);

        RateLimiter::for('applications', function (Request $request) {
            return Limit::perMinute(5)->by((string) ($request->user()?->id ?: $request->ip()));
        });

        RateLimiter::for('leases', function (Request $request) {
            return Limit::perMinute(10)->by((string) ($request->user()?->id ?: $request->ip()));
        });

        RateLimiter::for('community', function (Request $request) {
            return Limit::perMinute(10)->by((string) ($request->user()?->id ?: $request->ip()));
        });

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(10)->by(Str::transliterate(
                Str::lower($request->string('email')).'|'.$request->ip()
            ));
        });

        RateLimiter::for('register', function (Request $request) {
            return Limit::perMinute(5)->by(Str::transliterate(
                Str::lower($request->string('email')).'|'.$request->ip()
            ));
        });
    }
}
