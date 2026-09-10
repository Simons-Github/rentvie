<?php

namespace App\Actions\Application;

use App\Enums\ApplicationStatus;
use App\Enums\DocumentType;
use App\Models\Application;
use App\Models\Room;
use App\Models\User;
use App\Notifications\ApplicationSubmittedNotification;
use App\Services\Availability\AvailabilityService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SubmitApplicationAction
{
    public function __construct(private AvailabilityService $availability) {}

    /**
     * @param  array{
     *     desired_move_in: string,
     *     desired_duration_months: int,
     *     motivation: string,
     *     documents: array<int, array{type: DocumentType, file: UploadedFile}>
     * }  $payload
     */
    public function handle(User $user, Room $room, array $payload): Application
    {
        if (! $this->availability->isAvailable($room, $payload['desired_move_in'])) {
            throw ValidationException::withMessages([
                'desired_move_in' => 'This room is no longer available for the selected move-in date.',
            ]);
        }

        if (count($payload['documents']) < 1 || count($payload['documents']) > 3) {
            throw ValidationException::withMessages([
                'documents' => 'Please upload between 1 and 3 documents.',
            ]);
        }

        $allowedMimes = ['application/pdf', 'image/jpeg', 'image/png'];

        foreach ($payload['documents'] as $document) {
            $detectedMimes = array_filter([
                $document['file']->getMimeType(),
                $document['file']->getClientMimeType(),
            ]);

            if (array_intersect($detectedMimes, $allowedMimes) === []) {
                throw ValidationException::withMessages([
                    'documents' => 'Documents must be PDF, JPG, or PNG files.',
                ]);
            }
        }

        $application = DB::transaction(function () use ($user, $room, $payload): Application {
            $application = Application::query()->create([
                'user_id' => $user->id,
                'room_id' => $room->id,
                'desired_move_in' => $payload['desired_move_in'],
                'desired_duration_months' => $payload['desired_duration_months'],
                'motivation' => $payload['motivation'],
                'status' => ApplicationStatus::Submitted,
            ]);

            foreach ($payload['documents'] as $document) {
                $file = $document['file'];
                $path = $file->store('application-documents/'.$application->id, 'local');

                $application->documents()->create([
                    'type' => $document['type'],
                    'disk' => 'local',
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime' => $file->getMimeType() ?: $file->getClientMimeType(),
                    'size' => $file->getSize(),
                ]);
            }

            return $application->load('documents');
        });

        $user->notify((new ApplicationSubmittedNotification($application))->afterCommit());

        return $application;
    }
}
