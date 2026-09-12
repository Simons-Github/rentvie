<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Support\PreferredLocale;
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
        $queryLocale = $request->query('locale');
        if (is_string($queryLocale) && PreferredLocale::isAvailable($queryLocale)) {
            PreferredLocale::persist($request, $queryLocale);

            return $queryLocale;
        }

        $sessionLocale = $request->session()->get('locale');
        if (is_string($sessionLocale) && PreferredLocale::isAvailable($sessionLocale)) {
            return $sessionLocale;
        }

        $user = $request->user();
        if ($user instanceof User && PreferredLocale::isAvailable($user->locale)) {
            $request->session()->put('locale', $user->locale);

            return $user->locale;
        }

        return config('app.locale');
    }

    private function isAdminRequest(Request $request): bool
    {
        return $request->is('admin', 'admin/*');
    }
}
