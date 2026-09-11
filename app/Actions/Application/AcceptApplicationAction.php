<?php

namespace App\Actions\Application;

use App\Enums\ApplicationStatus;
use App\Exceptions\ApplicationNotReviewableException;
use App\Exceptions\RoomAlreadyOccupiedException;
use App\Jobs\GenerateLeaseContractJob;
use App\Models\Application;
use App\Models\Lease;
use App\Models\Room;
use App\Models\User;
use App\Notifications\ApplicationAcceptedNotification;
use App\Notifications\ApplicationRejectedNotification;
use App\Services\Availability\AvailabilityService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class AcceptApplicationAction
{
    public function __construct(private AvailabilityService $availability) {}

    public function handle(Application $application, User $reviewer): Lease
    {
        $attempts = 0;

        while (true) {
            $attempts++;

            try {
                return $this->attempt($application, $reviewer);
            } catch (QueryException $exception) {
                if ($this->isDeadlock($exception) && $attempts < 2) {
                    continue;
                }

                if ($this->isOccupancyUniqueViolation($exception)) {
                    throw new RoomAlreadyOccupiedException(previous: $exception);
                }

                throw $exception;
            }
        }
    }

    private function attempt(Application $application, User $reviewer): Lease
    {
        $rejected = [];

        $lease = DB::transaction(function () use ($application, $reviewer, &$rejected): Lease {
            $room = Room::query()
                ->whereKey($application->room_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedApplication = Application::query()
                ->whereKey($application->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($room->occupyingLease()->exists()) {
                throw new RoomAlreadyOccupiedException;
            }

            if (! $lockedApplication->status->isOpen()) {
                throw new ApplicationNotReviewableException;
            }

            $lease = $this->availability->occupy($room, $lockedApplication);

            $lockedApplication->update([
                'status' => ApplicationStatus::Accepted,
                'reviewed_at' => now(),
                'reviewed_by' => $reviewer->id,
            ]);

            $siblings = Application::query()
                ->with('user')
                ->open()
                ->where('room_id', $room->id)
                ->whereKeyNot($lockedApplication->id)
                ->lockForUpdate()
                ->get();

            foreach ($siblings as $sibling) {
                $sibling->update([
                    'status' => ApplicationStatus::Rejected,
                    'reviewed_at' => now(),
                    'reviewed_by' => $reviewer->id,
                    'rejection_reason' => 'Another applicant was accepted for this room.',
                ]);
                $rejected[] = $sibling;
            }

            return $lease;
        });

        $application->refresh();
        $application->loadMissing('user');
        $application->user->notify((new ApplicationAcceptedNotification($application))->afterCommit());

        foreach ($rejected as $sibling) {
            $sibling->loadMissing('user');
            $sibling->user->notify((new ApplicationRejectedNotification($sibling))->afterCommit());
        }

        GenerateLeaseContractJob::dispatch($lease)->afterCommit();

        return $lease;
    }

    private function isDeadlock(QueryException $exception): bool
    {
        return $exception->getCode() === '40001' || (int) $exception->errorInfo[1] === 1213;
    }

    private function isOccupancyUniqueViolation(QueryException $exception): bool
    {
        $sqlState = (string) $exception->getCode();
        $driverCode = (int) ($exception->errorInfo[1] ?? 0);
        $message = $exception->getMessage();

        return ($sqlState === '23000' || $driverCode === 1062)
            && str_contains($message, 'occupies_room');
    }
}
