<?php

namespace App\Filament\Resources\Leases\Schemas;

use App\Models\Lease;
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
                Section::make('Payment')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('paid_at')->dateTime()->placeholder('—'),
                        TextEntry::make('deposit_amount')
                            ->label('Deposit')
                            ->formatStateUsing(fn ($state, Lease $record) => $record->formattedEuroAmount((int) ($state ?? $record->deposit_cents))),
                        TextEntry::make('first_month_rent_amount')
                            ->label('First month rent')
                            ->formatStateUsing(fn ($state, Lease $record) => $record->formattedEuroAmount((int) ($state ?? $record->monthly_rent_cents))),
                        TextEntry::make('stripe_checkout_session_id')->placeholder('—'),
                    ]),
            ]);
    }
}
