<?php

namespace App\Services\Availability;

use App\Enums\LeaseStatus;
use App\Exceptions\RoomAlreadyOccupiedException;
use App\Models\Application;
use App\Models\Lease;
use App\Models\Room;
use Illuminate\Support\Carbon;

class AvailabilityService
{
    public function isAvailable(Room $room, Carbon|string $moveIn): bool
    {
        $room->loadMissing('property');

        if (! $room->is_published || ! $room->property?->is_published) {
            return false;
        }

        $moveInDate = Carbon::parse($moveIn)->startOfDay();

        if ($room->available_from->gt($moveInDate)) {
            return false;
        }

        return ! $room->occupyingLease()->exists();
    }

    public function occupy(Room $room, Application $application): Lease
    {
        if ($room->occupyingLease()->exists()) {
            throw new RoomAlreadyOccupiedException;
        }

        return Lease::query()->create([
            'application_id' => $application->id,
            'room_id' => $room->id,
            'user_id' => $application->user_id,
            'starts_on' => $application->desired_move_in,
            'ends_on' => $application->proposedEndsOn(),
            'monthly_rent_cents' => $room->monthly_rent_cents,
            'deposit_cents' => $room->deposit_cents,
            'status' => LeaseStatus::PendingSignature,
        ]);
    }
}
