<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        // Hapus header X-Powered-By sebelum response dikirim
        header_remove('X-Powered-By');

        $response = $next($request);
        $response->headers->remove('X-Powered-By');

        // Header keamanan dasar (opsional, membantu merapikan alert ZAP)
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        return $response;
    }
}