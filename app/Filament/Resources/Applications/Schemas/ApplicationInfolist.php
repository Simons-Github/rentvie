<?php

namespace App\Filament\Resources\Applications\Schemas;

use App\Models\Application;
use App\Models\ApplicationDocument;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ApplicationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Application')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('user.name'),
                        TextEntry::make('user.email'),
                        TextEntry::make('room.title'),
                        TextEntry::make('status'),
                        TextEntry::make('desired_move_in')->date(),
                        TextEntry::make('desired_duration_months'),
                        TextEntry::make('motivation')->columnSpanFull(),
                        TextEntry::make('rejection_reason')->columnSpanFull(),
                        TextEntry::make('documents_list')
                            ->label('Documents')
                            ->html()
                            ->state(function (Application $record): string {
                                if ($record->documents->isEmpty()) {
                                    return 'None';
                                }

                                return $record->documents
                                    ->map(fn (ApplicationDocument $document): string => sprintf(
                                        '<a class="underline" href="%s">%s</a>',
                                        e(route('application-documents.show', $document)),
                                        e($document->original_name.' ('.$document->type->label().')'),
                                    ))
                                    ->implode('<br>');
                            })
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
