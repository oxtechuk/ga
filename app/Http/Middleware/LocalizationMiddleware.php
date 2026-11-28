<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LocalizationMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = Session::get('applocale')
            ?? Session::get('locale')
            ?? $request->cookie('applocale')
            ?? $request->cookie('locale')
            ?? 'ar';

        if (!in_array($locale, ['ar', 'en'])) {
            $locale = 'ar';
        }

        App::setLocale($locale);

        if (!Session::has('applocale') || Session::get('applocale') !== $locale) {
            Session::put('applocale', $locale);
            Session::put('locale', $locale);
        }

        $response = $next($request);

        if ($request->cookie('applocale') !== $locale) {
            $response->headers->setCookie(cookie('applocale', $locale, 60 * 24 * 365, '/', null, null, false));
        }

        return $response;
    }
}

