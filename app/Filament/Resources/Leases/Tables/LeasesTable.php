<?php

namespace App\Filament\Resources\Leases\Tables;

use App\Enums\LeaseStatus;
use App\Models\Lease;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class LeasesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->searchable(),
                TextColumn::make('room.title')->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (LeaseStatus $state): string => match ($state) {
                        LeaseStatus::PaymentPending => 'warning',
                        LeaseStatus::Active => 'success',
                        LeaseStatus::Signed => 'info',
                        LeaseStatus::Void => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (LeaseStatus $state) => $state->label()),
                TextColumn::make('payment')
                    ->label('Payment')
                    ->badge()
                    ->state(fn (Lease $record): string => match ($record->status) {
                        LeaseStatus::PaymentPending => 'Pending',
                        LeaseStatus::Active => 'Paid',
                        LeaseStatus::Signed => 'Awaiting payment',
                        default => '—',
                    })
                    ->color(fn (Lease $record): string => match ($record->status) {
                        LeaseStatus::PaymentPending => 'warning',
                        LeaseStatus::Active => 'success',
                        LeaseStatus::Signed => 'info',
                        default => 'gray',
                    }),
                TextColumn::make('paid_at')
                    ->dateTime()
                    ->placeholder('—'),
                TextColumn::make('starts_on')->date(),
                TextColumn::make('ends_on')->date(),
            ])
            ->filters([
                SelectFilter::make('status')->options(
                    collect(LeaseStatus::cases())->mapWithKeys(fn (LeaseStatus $status) => [$status->value => $status->label()])
                ),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ]);
    }
}
