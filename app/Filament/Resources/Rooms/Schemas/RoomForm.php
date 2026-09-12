<?php

namespace App\Filament\Resources\Rooms\Schemas;

use App\Enums\RoomType;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class RoomForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Room')
                    ->columns(2)
                    ->schema([
                        Select::make('property_id')
                            ->relationship('property', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug((string) $state))),
                        TextInput::make('slug')->required()->unique(ignoreRecord: true),
                        Select::make('type')
                            ->options(collect(RoomType::cases())->mapWithKeys(fn (RoomType $type) => [$type->value => $type->label()]))
                            ->required(),
                        TextInput::make('monthly_rent_cents')
                            ->label('Monthly rent (EUR)')
                            ->numeric()
                            ->required()
                            ->formatStateUsing(fn ($state) => $state === null ? null : number_format(((int) $state) / 100, 2, '.', ''))
                            ->dehydrateStateUsing(fn ($state) => (int) round(((float) $state) * 100)),
                        TextInput::make('deposit_cents')
                            ->label('Deposit (EUR)')
                            ->numeric()
                            ->required()
                            ->formatStateUsing(fn ($state) => $state === null ? null : number_format(((int) $state) / 100, 2, '.', ''))
                            ->dehydrateStateUsing(fn ($state) => (int) round(((float) $state) * 100)),
                        TextInput::make('size_sqm')->numeric()->minValue(1),
                        DatePicker::make('available_from')->required(),
                        TextInput::make('video_tour_url')
                            ->url()
                            ->maxLength(255)
                            ->helperText('YouTube or Vimeo URL. Watch and share links are converted to an embed on the room page.'),
                        Toggle::make('is_published')->default(false),
                        Textarea::make('description')->required()->columnSpanFull()->rows(6),
                        Select::make('amenities')
                            ->relationship('amenities', 'name')
                            ->multiple()
                            ->preload()
                            ->columnSpanFull(),
                    ]),
                Section::make('Photos')
                    ->schema([
                        Repeater::make('images')
                            ->relationship()
                            ->schema([
                                Hidden::make('disk')->default('public'),
                                TextInput::make('external_url')->label('Photo URL')->url(),
                                FileUpload::make('path')
                                    ->disk('public')
                                    ->directory('rooms')
                                    ->image()
                                    ->maxSize(4096),
                                Toggle::make('is_cover'),
                                TextInput::make('sort_order')->numeric()->default(0),
                            ])
                            ->defaultItems(1)
                            ->columns(2),
                    ]),
            ]);
    }
}
