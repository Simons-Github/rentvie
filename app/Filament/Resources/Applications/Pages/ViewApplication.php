<?php

namespace App\Filament\Resources\Applications\Pages;

use App\Actions\Application\AcceptApplicationAction;
use App\Actions\Application\RejectApplicationAction;
use App\Enums\ApplicationStatus;
use App\Exceptions\ApplicationNotReviewableException;
use App\Exceptions\RoomAlreadyOccupiedException;
use App\Filament\Resources\Applications\ApplicationResource;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewApplication extends ViewRecord
{
    protected static string $resource = ApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('accept')
                ->label('Accept')
                ->color('success')
                ->requiresConfirmation()
                ->authorize('review')
                ->visible(fn (): bool => $this->record->status->isOpen())
                ->action(function (): void {
                    try {
                        app(AcceptApplicationAction::class)->handle($this->record, auth()->user());
                        Notification::make()->title('Application accepted')->success()->send();
                    } catch (RoomAlreadyOccupiedException|ApplicationNotReviewableException $exception) {
                        Notification::make()->title($exception->getMessage())->danger()->send();
                    }

                    $this->record->refresh();
                }),
            Action::make('reject')
                ->label('Decline')
                ->color('danger')
                ->authorize('review')
                ->visible(fn (): bool => $this->record->status->isOpen())
                ->schema([
                    Textarea::make('reason')->label('Reason')->required()->maxLength(1000),
                ])
                ->action(function (array $data): void {
                    try {
                        app(RejectApplicationAction::class)->handle($this->record, auth()->user(), $data['reason']);
                        Notification::make()->title('Application declined')->success()->send();
                    } catch (ApplicationNotReviewableException $exception) {
                        Notification::make()->title($exception->getMessage())->danger()->send();
                    }

                    $this->record->refresh();
                }),
        ];
    }

    public function mount(int|string $record): void
    {
        parent::mount($record);

        if ($this->record->status === ApplicationStatus::Submitted) {
            $this->record->update(['status' => ApplicationStatus::UnderReview]);
            $this->record->refresh();
        }
    }
}
