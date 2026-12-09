<?php

namespace App\Providers\Filament;

use App\Filament\NavigationGroup;
use App\Http\Middleware\SetLocale;
use App\Support\Locales;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Actions\Action;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup as FilamentNavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/**
 * Panel for the super-admin, admin and user roles (they sign in at the unified /login).
 */
class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            // No panel login page: everyone signs in at /login (Fortify), then is routed by role.
            ->brandName('Altum Fidei')
            ->brandLogo(fn () => view('filament.brand'))
            ->brandLogoHeight('2.25rem')
            ->favicon(asset('favicon.svg'))
            ->font('EB Garamond')
            // Sacred palette: pontifical gold, Sistine lapis, cardinal crimson.
            ->colors([
                'primary' => Color::hex('#B08D3C'),
                'gray' => Color::Stone,
                'info' => Color::hex('#3B5089'),
                'success' => Color::hex('#3F6E5E'),
                'warning' => Color::hex('#C9A227'),
                'danger' => Color::hex('#7A1E23'),
            ])
            ->darkMode()
            ->sidebarCollapsibleOnDesktop()
            // Labels are closures so they are translated at render time (after SetLocale runs).
            ->navigationGroups(collect(NavigationGroup::cases())->mapWithKeys(
                fn (NavigationGroup $group): array => [$group->name => FilamentNavigationGroup::make(fn (): string => $group->getLabel())],
            )->all())
            ->navigationItems([
                // Right below "Dashboard" (sort -2): link back to the public website.
                NavigationItem::make('visit-site')
                    ->label(fn (): string => __('admin.nav.visit_site'))
                    ->icon(Heroicon::OutlinedGlobeAlt)
                    ->url(fn (): string => route('home'))
                    ->sort(-1),
            ])
            ->userMenuItems(array_map(
                fn (string $locale): Action => Action::make('locale-'.$locale)
                    ->label(Locales::labels()[$locale])
                    ->icon(Heroicon::OutlinedLanguage)
                    ->url(fn (): string => route('locale.switch', $locale))
                    ->visible(fn (): bool => Locales::hasChoice() && Locales::isSupported($locale)),
                Locales::all(),
            ))
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => Blade::render(<<<'HTML'
                    <link rel="preconnect" href="https://fonts.bunny.net">
                    <link href="https://fonts.bunny.net/css?family=cinzel:400,500,600" rel="stylesheet">
                    <style>
                        .fi-header-heading, .fi-simple-header-heading, .fi-section-header-heading, .fi-modal-heading, .fi-sidebar-group-label {
                            font-family: "Cinzel", serif; letter-spacing: .06em; font-weight: 500;
                        }
                        .fi-sidebar-group-label { font-size: .7rem; text-transform: uppercase; letter-spacing: .18em; color: #b08d3c; }
                        .fi-topbar, .fi-sidebar-header { border-top: 3px solid #b08d3c; }
                        .fi-body { background-image: radial-gradient(ellipse 80% 40% at 50% -10%, rgb(176 141 60 / .08), transparent 70%); }
                    </style>
                HTML),
            )
            ->plugins([
                FilamentShieldPlugin::make()
                    ->navigationGroup(NavigationGroup::Administration)
                    ->navigationSort(2),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                SetLocale::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
