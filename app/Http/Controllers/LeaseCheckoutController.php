<?php

namespace App\Http\Controllers;

use App\Actions\Lease\CreateLeaseCheckoutSessionAction;
use App\Models\Lease;
use Illuminate\Http\RedirectResponse;

class LeaseCheckoutController extends Controller
{
    public function store(Lease $lease, CreateLeaseCheckoutSessionAction $action): RedirectResponse
    {
        $this->authorize('checkout', $lease);

        $session = $action->handle($lease, auth()->user());

        return redirect()->away($session->url);
    }
}
