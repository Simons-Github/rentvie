<?php

namespace App\Filament\Resources\CommunityEvents;

use App\Enums\CommunityEventKind;
use App\Filament\Resources\CommunityEvents\Pages\ManageCommunityEvents;
use App\Models\CommunityEvent;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CommunityEventResource extends Resource
{
    protected static ?string $model = CommunityEvent::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|\UnitEnum|null $navigationGroup = 'Community';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug((string) $state))),
                TextInput::make('slug')->required()->maxLength(255)->unique(ignoreRecord: true),
                Select::make('kind')
                    ->options(collect(CommunityEventKind::cases())->mapWithKeys(
                        fn (CommunityEventKind $kind) => [$kind->value => $kind->label()]
                    ))
                    ->required(),
                DateTimePicker::make('starts_at')->required()->seconds(false),
                TextInput::make('location')->required()->maxLength(255),
                TextInput::make('capacity')->numeric()->minValue(1)->nullable(),
                Toggle::make('residents_only')->default(false),
                Toggle::make('is_published')->default(false),
                Textarea::make('description')->required()->columnSpanFull()->rows(5),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('starts_at')->dateTime()->sortable(),
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('kind')->badge()->formatStateUsing(
                    fn (CommunityEventKind $state): string => $state->label()
                ),
                TextColumn::make('location')->toggleable(),
                TextColumn::make('rsvps_count')->counts('rsvps')->label('RSVPs'),
                IconColumn::make('residents_only')->boolean(),
                IconColumn::make('is_published')->boolean(),
            ])
            ->defaultSort('starts_at')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCommunityEvents::route('/'),
        ];
    }
}
