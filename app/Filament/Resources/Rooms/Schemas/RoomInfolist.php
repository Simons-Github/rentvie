<?php

namespace App\Filament\Resources\Rooms\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RoomInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Room')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('title'),
                        TextEntry::make('property.name'),
                        TextEntry::make('type'),
                        TextEntry::make('monthly_rent_cents')
                            ->formatStateUsing(fn ($state) => '€'.number_format(((int) $state) / 100, 0, '.', '')),
                        TextEntry::make('available_from')->date(),
                        IconEntry::make('is_published')->boolean(),
                        TextEntry::make('description')->columnSpanFull(),
                    ]),
            ]);
    }
}
