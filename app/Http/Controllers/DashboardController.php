<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $applications = auth()->user()
            ->applications()
            ->with(['room.property.district', 'room.coverImage', 'lease.user', 'documents'])
            ->latest()
            ->get();

        if (request('checkout') === 'success' && ! session()->has('status')) {
            session()->now('status', __('dashboard.payment.flash_submitted'));
        }

        if (request('checkout') === 'cancelled' && ! session()->has('status')) {
            session()->now('status', __('dashboard.payment.flash_cancelled'));
        }

        return view('dashboard', compact('applications'));
    }
}
