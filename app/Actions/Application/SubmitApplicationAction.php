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
use RuntimeException;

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
        $alreadyOpen = Application::query()
            ->where('user_id', $user->id)
            ->where('room_id', $room->id)
            ->open()
            ->exists();

        if ($alreadyOpen) {
            throw ValidationException::withMessages([
                'form' => __('application.errors.duplicate'),
            ]);
        }

        if (! $this->availability->isAvailable($room, $payload['desired_move_in'])) {
            throw ValidationException::withMessages([
                'desired_move_in' => __('application.errors.unavailable'),
            ]);
        }

        if (count($payload['documents']) < 1 || count($payload['documents']) > 3) {
            throw ValidationException::withMessages([
                'form' => __('application.errors.documents'),
            ]);
        }

        foreach ($payload['documents'] as $document) {
            $this->assertAllowedDocumentMime($document['file']);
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
                $mime = $this->assertAllowedDocumentMime($file);
                $disk = (string) config('filesystems.default');
                $path = $file->store('application-documents/'.$application->id, $disk);

                if (! is_string($path) || $path === '') {
                    throw new RuntimeException("Failed to store application document for application [{$application->id}].");
                }

                $application->documents()->create([
                    'type' => $document['type'],
                    'disk' => $disk,
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime' => $mime,
                    'size' => $file->getSize(),
                ]);
            }

            return $application->load('documents');
        });

        $user->notify((new ApplicationSubmittedNotification($application))->afterCommit());

        return $application;
    }

    private function assertAllowedDocumentMime(UploadedFile $file): string
    {
        $mime = $file->getMimeType();

        if (! is_string($mime) || ! in_array($mime, ['application/pdf', 'image/jpeg', 'image/png'], true)) {
            throw ValidationException::withMessages([
                'form' => __('application.errors.documents'),
            ]);
        }

        return $mime;
    }
}
