<?php

use App\Jobs\GenerateLeaseContractJob;
use App\Models\Lease;
use App\Models\User;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Gate;

it('forbids guests from opening the Horizon dashboard', function () {
    $this->get('/horizon')->assertForbidden();
});

it('forbids applicants from opening the Horizon dashboard', function () {
    $this->actingAs(applicant())
        ->get('/horizon')
        ->assertForbidden();
});

it('lets admins open the Horizon dashboard', function () {
    $this->actingAs(admin())
        ->get('/horizon')
        ->assertOk()
        ->assertSee('Laravel', false)
        ->assertSee('Horizon');
});

it('grants the viewHorizon gate only to admins', function () {
    expect(Gate::forUser(admin())->allows('viewHorizon'))->toBeTrue()
        ->and(Gate::forUser(applicant())->allows('viewHorizon'))->toBeFalse()
        ->and(Gate::forUser(new User)->allows('viewHorizon'))->toBeFalse();
});

it('keeps redis reservations longer than the lease pdf job timeout', function () {
    $job = new GenerateLeaseContractJob(new Lease);
    $horizonTimeout = (int) config('horizon.defaults.supervisor-1.timeout');
    $retryAfter = (int) config('queue.connections.redis.retry_after');

    expect($horizonTimeout)->toBeGreaterThan($job->timeout)
        ->and($retryAfter)->toBeGreaterThan($horizonTimeout);
});

it('snapshots horizon metrics every five minutes without overlapping', function () {
    $event = collect(app(Schedule::class)->events())
        ->first(fn ($event): bool => str_contains((string) $event->command, 'horizon:snapshot'));

    expect($event)->not->toBeNull()
        ->and($event->expression)->toBe('*/5 * * * *')
        ->and($event->withoutOverlapping)->toBeTrue();
});
