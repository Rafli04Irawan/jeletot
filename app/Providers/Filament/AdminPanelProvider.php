<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
// use Filament\Widgets\FilamentInfoWidget; // bisa diaktifkan kalau perlu
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->authGuard('web') // pakai guard web
            ->colors([
                'primary' => Color::Amber,
                'gray'    => Color::Slate,
            ])
            

            // ✅ auto discover semua resource di folder app/Filament/Resources
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')

            // ✅ auto discover pages di folder app/Filament/Pages
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')

            // daftar page tambahan
            ->pages([
                Dashboard::class,
            ])

            // ✅ auto discover widgets di folder app/Filament/Widgets
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')

            // daftar widget tambahan
            ->widgets([
                AccountWidget::class,
                // FilamentInfoWidget::class,
            ])

            // middleware global
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])

            // middleware auth (untuk cek login)
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
