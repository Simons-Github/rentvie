<?php

namespace App\Filament\Resources\Properties\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PropertyInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Property')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name'),
                        TextEntry::make('district.name'),
                        TextEntry::make('kind'),
                        TextEntry::make('street_address'),
                        IconEntry::make('registration_possible')->boolean(),
                        IconEntry::make('is_published')->boolean(),
                    ]),
            ]);
    }
}
