<?php

namespace App\Http\Controllers;

use App\Actions\Community\CancelCommunityEventRsvpAction;
use App\Actions\Community\RsvpToCommunityEventAction;
use App\Exceptions\EventFullException;
use App\Exceptions\EventNotRsvpableException;
use App\Models\CommunityEvent;
use Illuminate\Http\RedirectResponse;

class CommunityEventRsvpController extends Controller
{
    public function store(CommunityEvent $communityEvent, RsvpToCommunityEventAction $action): RedirectResponse
    {
        abort_unless($communityEvent->is_published, 404);

        $this->authorize('rsvp', $communityEvent);

        try {
            $action->handle($communityEvent, auth()->user());
        } catch (EventFullException) {
            return back()->with('error', __('community.rsvp_full'));
        } catch (EventNotRsvpableException) {
            return back()->with('error', __('community.rsvp_unavailable'));
        }

        return back()->with('status', __('community.rsvp_confirmed'));
    }

    public function destroy(CommunityEvent $communityEvent, CancelCommunityEventRsvpAction $action): RedirectResponse
    {
        abort_unless($communityEvent->is_published, 404);

        $this->authorize('cancelRsvp', $communityEvent);

        try {
            $action->handle($communityEvent, auth()->user());
        } catch (EventNotRsvpableException) {
            return back()->with('error', __('community.rsvp_unavailable'));
        }

        return back()->with('status', __('community.rsvp_cancelled'));
    }
}
