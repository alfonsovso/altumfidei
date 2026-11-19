<?php

namespace App\Http\Responses;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Laravel\Fortify\Contracts\TwoFactorLoginResponse as TwoFactorLoginResponseContract;

/**
 * Single sign-in for every role: after /login, panel roles (super-admin, admin, user)
 * land in Filament and customers in the starter-kit area.
 */
class LoginResponse implements LoginResponseContract, TwoFactorLoginResponseContract
{
    /**
     * @param  Request  $request
     */
    public function toResponse($request): JsonResponse|RedirectResponse
    {
        if ($request->wantsJson()) {
            return response()->json(['two_factor' => false]);
        }

        $user = $request->user();
        $isPanelUser = $user instanceof User && $user->isPanelUser();
        $home = $isPanelUser ? route('filament.admin.pages.dashboard') : route('dashboard');

        $intended = $request->session()->pull('url.intended');
        $adminPath = '/'.trim(filament()->getPanel('admin')->getPath(), '/');
        $intendsAdmin = is_string($intended) && str_starts_with((string) parse_url($intended, PHP_URL_PATH), $adminPath);

        // Customers are never sent to the panel; panel users only follow intended panel URLs.
        if (is_string($intended) && $intendsAdmin === $isPanelUser) {
            return redirect()->to($intended);
        }

        return redirect()->to($home);
    }
}
