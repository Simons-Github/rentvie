<?php

namespace App\Filament\Resources\Applications\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')->relationship('user', 'name')->disabled(),
                Select::make('room_id')->relationship('room', 'title')->disabled(),
                DatePicker::make('desired_move_in')->disabled(),
                TextInput::make('desired_duration_months')->disabled(),
                Textarea::make('motivation')->disabled()->columnSpanFull(),
            ]);
    }
}
