<?php

namespace App\Http\Controllers;

use App\Actions\Application\WithdrawApplicationAction;
use App\Models\Application;
use Illuminate\Http\RedirectResponse;

class ApplicationController extends Controller
{
    public function withdraw(Application $application, WithdrawApplicationAction $action): RedirectResponse
    {
        $this->authorize('withdraw', $application);

        $action->handle($application);

        return back()->with('status', __('application.flash_withdrawn'));
    }
}
