<?php

namespace App\Filament\Resources\Leases\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LeaseInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Lease')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('user.name'),
                        TextEntry::make('room.title'),
                        TextEntry::make('status'),
                        TextEntry::make('starts_on')->date(),
                        TextEntry::make('ends_on')->date(),
                        TextEntry::make('monthly_rent_cents')
                            ->formatStateUsing(fn ($state) => '€'.number_format(((int) $state) / 100, 0, '.', '')),
                        TextEntry::make('signed_at')->dateTime()->placeholder('—'),
                        TextEntry::make('signature_name')->placeholder('—'),
                    ]),
            ]);
    }
}
