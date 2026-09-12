<?php

namespace App\Http\Controllers;

use App\Support\PreferredLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function __invoke(Request $request, string $locale): RedirectResponse
    {
        abort_unless(PreferredLocale::isAvailable($locale), 404);

        PreferredLocale::persist($request, $locale);

        return $this->redirectBack($request);
    }

    private function redirectBack(Request $request): RedirectResponse
    {
        $origin = $request->getSchemeAndHttpHost();
        $previous = $request->headers->get('referer');

        $isSameOrigin = is_string($previous)
            && (str_starts_with($previous, $origin.'/') || $previous === $origin);

        return redirect()->to($isSameOrigin ? $previous : route('home'));
    }
}
