<?php

use App\Enums\ApplicationStatus;
use App\Enums\LeaseStatus;
use App\Filament\Resources\Applications\Pages\ListApplications;
use App\Filament\Resources\Applications\Pages\ViewApplication;
use App\Models\Application;
use App\Models\Lease;
use App\Models\Room;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

it('lists applications for an admin', function () {
    $application = Application::factory()->create();

    $this->actingAs(admin());

    Livewire::test(ListApplications::class)
        ->assertOk()
        ->assertSee($application->room->title);
});

it('accepts an application from filament and occupies the room', function () {
    Storage::fake('local');

    $room = Room::factory()->published()->create();
    $winner = Application::factory()->for($room)->for(applicant(), 'user')->create();
    $loser = Application::factory()->for($room)->for(applicant(), 'user')->create();

    $this->actingAs(admin());

    Livewire::test(ViewApplication::class, ['record' => $winner->getRouteKey()])
        ->assertOk()
        ->callAction('accept');

    expect($winner->fresh()->status)->toBe(ApplicationStatus::Accepted)
        ->and($loser->fresh()->status)->toBe(ApplicationStatus::Rejected)
        ->and(Lease::query()->where('room_id', $room->id)->where('status', LeaseStatus::Sent)->count())->toBe(1);
});

it('rejects an application from filament with a reason', function () {
    $application = Application::factory()->create();

    $this->actingAs(admin());

    Livewire::test(ViewApplication::class, ['record' => $application->getRouteKey()])
        ->callAction('reject', data: ['reason' => 'We selected another applicant.'])
        ->assertHasNoActionErrors();

    expect($application->fresh()->status)->toBe(ApplicationStatus::Rejected)
        ->and($application->fresh()->rejection_reason)->toBe('We selected another applicant.');
});
