<?php

namespace App\Http\Middleware;

use App\Support\VideoTourUrl;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        if (! str_contains((string) $response->headers->get('Content-Type'), 'application/pdf')) {
            $response->headers->set('Content-Security-Policy', $this->contentSecurityPolicy());
        }

        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }

    private function contentSecurityPolicy(): string
    {
        $styleSrc = "'self' 'unsafe-inline' https://fonts.bunny.net";
        $scriptSrc = "'self' 'unsafe-inline' 'unsafe-eval'";
        $connectSrc = "'self'";

        if (app()->environment('local')) {
            $viteHttp = 'http://127.0.0.1:5173 http://localhost:5173';
            $viteWs = 'ws://127.0.0.1:5173 ws://localhost:5173';
            $styleSrc .= " {$viteHttp}";
            $scriptSrc .= " {$viteHttp}";
            $connectSrc .= " {$viteHttp} {$viteWs}";
        }

        return implode('; ', [
            "default-src 'self'",
            "img-src 'self' data: https:",
            "style-src {$styleSrc}",
            "font-src 'self' https://fonts.bunny.net data:",
            "script-src {$scriptSrc}",
            'frame-src \'self\' https://www.openstreetmap.org '.implode(' ', VideoTourUrl::allowedFrameHosts()),
            "connect-src {$connectSrc}",
        ]);
    }
}
