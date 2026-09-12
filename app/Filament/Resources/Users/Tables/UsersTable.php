<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('locale')->badge(),
                TextColumn::make('roles.name')->badge(),
                TextColumn::make('created_at')->since(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
