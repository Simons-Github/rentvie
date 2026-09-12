<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;

final class PreferredLocale
{
    /**
     * @return list<string>
     */
    public static function available(): array
    {
        return config('app.available_locales');
    }

    public static function isAvailable(?string $locale): bool
    {
        return is_string($locale) && in_array($locale, self::available(), true);
    }

    public static function persist(Request $request, string $locale): void
    {
        if (! self::isAvailable($locale)) {
            return;
        }

        $request->session()->put('locale', $locale);

        $user = $request->user();

        if ($user instanceof User && $user->locale !== $locale) {
            $user->forceFill(['locale' => $locale])->save();
        }
    }

    public static function syncAuthenticated(Request $request): void
    {
        $user = $request->user();

        if (! $user instanceof User) {
            return;
        }

        $sessionLocale = $request->session()->get('locale');

        if (is_string($sessionLocale) && self::isAvailable($sessionLocale)) {
            self::persist($request, $sessionLocale);

            return;
        }

        if (self::isAvailable($user->locale)) {
            $request->session()->put('locale', $user->locale);
        }
    }
}
