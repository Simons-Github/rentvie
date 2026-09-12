<?php

namespace App\Http\Controllers;

use App\Models\CommunityEvent;
use Illuminate\View\View;

class CommunityController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $events = CommunityEvent::query()
            ->published()
            ->upcoming()
            ->withCount('rsvps')
            ->when($user, fn ($query) => $query->with(['rsvps' => fn ($rsvps) => $rsvps->where('user_id', $user->id)]))
            ->get();

        $pastEvents = CommunityEvent::query()
            ->published()
            ->past()
            ->limit(6)
            ->get();

        return view('community.index', [
            'events' => $events,
            'pastEvents' => $pastEvents,
            'isResident' => $user?->isResident() ?? false,
        ]);
    }
}
