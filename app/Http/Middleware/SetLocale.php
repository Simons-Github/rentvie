<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $this->isAdminRequest($request)
            ? config('app.locale')
            : $this->resolveLocale($request);

        app()->setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }

    private function resolveLocale(Request $request): string
    {
        $available = config('app.available_locales');

        $queryLocale = $request->query('locale');
        if (is_string($queryLocale) && in_array($queryLocale, $available, true)) {
            $request->session()->put('locale', $queryLocale);

            return $queryLocale;
        }

        $sessionLocale = $request->session()->get('locale');
        if (is_string($sessionLocale) && in_array($sessionLocale, $available, true)) {
            return $sessionLocale;
        }

        return config('app.locale');
    }

    private function isAdminRequest(Request $request): bool
    {
        return $request->is('admin', 'admin/*');
    }
}
