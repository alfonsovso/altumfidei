<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The customer area (starter kit) is only for customers; panel roles go to Filament.
 */
class RedirectPanelUsers
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user instanceof User && $user->isPanelUser()) {
            return redirect()->route('filament.admin.pages.dashboard');
        }

        return $next($request);
    }
}
