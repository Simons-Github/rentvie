<?php

namespace App\Filament\Resources\Properties\RelationManagers;

use App\Filament\Resources\Rooms\RoomResource;
use Filament\Resources\RelationManagers\RelationManager;

class RoomsRelationManager extends RelationManager
{
    protected static string $relationship = 'rooms';

    protected static ?string $relatedResource = RoomResource::class;
}
