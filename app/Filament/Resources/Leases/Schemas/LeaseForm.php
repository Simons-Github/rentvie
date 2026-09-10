<?php

namespace App\Filament\Resources\Leases\Schemas;

use App\Enums\LeaseStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class LeaseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('status')
                    ->options(collect(LeaseStatus::cases())->mapWithKeys(fn (LeaseStatus $status) => [$status->value => $status->label()]))
                    ->required(),
                DatePicker::make('starts_on')->disabled(),
                DatePicker::make('ends_on')->disabled(),
            ]);
    }
}
