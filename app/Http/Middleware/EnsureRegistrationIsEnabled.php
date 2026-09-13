<?php

namespace App\Http\Middleware;

use App\Support\PortfolioDemo;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRegistrationIsEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(PortfolioDemo::registrationEnabled(), 404);

        return $next($request);
    }
}
