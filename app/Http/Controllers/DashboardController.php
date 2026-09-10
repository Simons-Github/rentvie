<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $applications = auth()->user()
            ->applications()
            ->with(['room.property.district', 'lease', 'documents'])
            ->latest()
            ->get();

        return view('dashboard', compact('applications'));
    }
}
