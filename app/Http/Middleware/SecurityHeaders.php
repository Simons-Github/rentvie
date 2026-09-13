<?php

namespace App\Http\Middleware;

use App\Support\PortfolioDemo;
use App\Support\VideoTourUrl;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        if ($this->isPdf($response)) {
            // Chrome's PDF viewer navigates the iframe internally. A full CSP or
            // X-Frame-Options on the PDF document blanks the dashboard preview.
            $response->headers->remove('X-Frame-Options');
            $response->headers->set('Content-Security-Policy', "frame-ancestors 'self'");

            return $response;
        }

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Content-Security-Policy', $this->contentSecurityPolicy());

        if (! PortfolioDemo::isIndexable()) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }

    private function isPdf(Response $response): bool
    {
        return str_contains(strtolower((string) $response->headers->get('Content-Type')), 'application/pdf');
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
            "object-src 'self' blob:",
            'frame-src \'self\' blob: https://www.openstreetmap.org '.implode(' ', VideoTourUrl::allowedFrameHosts()),
            "connect-src {$connectSrc}",
        ]);
    }
}
