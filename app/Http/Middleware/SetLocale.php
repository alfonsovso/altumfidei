<?php

namespace App\Http\Middleware;

use App\Support\Locales;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Spanish first: the site is shown in Spanish unless the visitor picked another enabled language.
 */
class SetLocale
{
    public const SESSION_KEY = 'locale';

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->hasSession() ? $request->session()->get(self::SESSION_KEY) : null;

        app()->setLocale(Locales::isSupported($locale) ? $locale : Locales::PRIMARY);

        return $next($request);
    }
}
