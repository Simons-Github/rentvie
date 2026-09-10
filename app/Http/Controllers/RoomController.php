<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function show(Room $room): View
    {
        $room->load(['property.district', 'amenities', 'images']);

        abort_unless($room->is_published && $room->property->is_published, 404);

        return view('rooms.show', compact('room'));
    }

    public function apply(Room $room): View
    {
        $this->authorize('apply', $room);

        $room->load(['property.district']);

        abort_unless($room->is_published && $room->property->is_published && ! $room->isOccupied(), 404);

        return view('rooms.apply', compact('room'));
    }
}
