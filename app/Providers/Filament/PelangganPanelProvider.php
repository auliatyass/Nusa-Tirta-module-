<?php
namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\PanelProvider;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class PelangganPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('pelanggan')
            ->path('pelanggan')
            ->colors([
                'primary' => '#7C3AED',
            ])
            ->font('Poppins')
            ->darkMode(false)
            ->brandName('Nusa Tirta - Pelanggan')
            ->discoverResources(in: app_path('Filament/Pelanggan/Resources'), for: 'App\\Filament\\Pelanggan\\Resources')
            ->discoverPages(in: app_path('Filament/Pelanggan/Pages'), for: 'App\\Filament\\Pelanggan\\Pages')
            ->pages([
                \App\Filament\Pelanggan\Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Pelanggan/Widgets'), for: 'App\\Filament\\Pelanggan\\Widgets')
            ->widgets([])
            ->navigationItems([
                NavigationItem::make('Keluar')
                    ->icon('heroicon-o-arrow-left-on-rectangle')
                    ->sort(99)
                    ->url('/pelanggan/logout'),
            ])
            ->renderHook(
                'panels::body.start',
                fn () => '
                <style>
                    .fi-sidebar { border-right: 2px solid #e5e7eb !important; }
                    .fi-sidebar-item-button.fi-active,
                    .fi-sidebar-item-button[aria-current="page"] {
                        background-color: rgba(124, 58, 237, 0.12) !important;
                        border-radius: 8px !important;
                        border-left: 4px solid #7C3AED !important;
                        color: #7C3AED !important;
                        font-weight: 700 !important;
                    }
                    .fi-sidebar-item-button.fi-active svg,
                    .fi-sidebar-item-button[aria-current="page"] svg {
                        color: #7C3AED !important;
                    }
                </style>',
            )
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
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}