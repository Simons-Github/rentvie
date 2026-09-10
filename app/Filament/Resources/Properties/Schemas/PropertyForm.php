<?php

namespace App\Filament\Resources\Properties\Schemas;

use App\Enums\ListingKind;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PropertyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Listing')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug((string) $state))),
                        TextInput::make('slug')->required()->unique(ignoreRecord: true),
                        Select::make('district_id')
                            ->relationship('district', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('kind')
                            ->options(collect(ListingKind::cases())->mapWithKeys(fn (ListingKind $kind) => [$kind->value => $kind->label()]))
                            ->required(),
                        Toggle::make('registration_possible')->default(true),
                        Toggle::make('is_published')->default(false),
                    ]),
                Section::make('Address')
                    ->columns(2)
                    ->schema([
                        TextInput::make('street_address')->required()->maxLength(255),
                        TextInput::make('postal_code')->required()->maxLength(16),
                        TextInput::make('latitude')->numeric(),
                        TextInput::make('longitude')->numeric(),
                        Textarea::make('community_note')->columnSpanFull(),
                    ]),
            ]);
    }
}
