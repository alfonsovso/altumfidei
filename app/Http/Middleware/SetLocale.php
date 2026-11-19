<?php

namespace App\Http\Middleware;

use App\Support\Locales;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const SESSION_KEY = 'locale';

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->hasSession() ? $request->session()->get(self::SESSION_KEY) : null;

        if (! Locales::isSupported($locale)) {
            $locale = $request->getPreferredLanguage(Locales::supported()) ?? config('app.locale');
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
