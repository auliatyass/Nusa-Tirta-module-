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

class KasirPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('kasir')
            ->path('kasir')
            ->colors([
                'primary' => '#0D9488',
            ])
            ->font('Poppins')
            ->darkMode(false)
	    ->brandName('Nusa Tirta - Kasir')
            ->discoverResources(in: app_path('Filament/Kasir/Resources'), for: 'App\\Filament\\Kasir\\Resources')
            ->discoverPages(in: app_path('Filament/Kasir/Pages'), for: 'App\\Filament\\Kasir\\Pages')
            ->pages([
                \App\Filament\Kasir\Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Kasir/Widgets'), for: 'App\\Filament\\Kasir\\Widgets')
            ->widgets([])
            ->navigationItems([
                NavigationItem::make('Keluar')
                    ->icon('heroicon-o-arrow-left-on-rectangle')
                    ->sort(99)
                    ->url('/kasir/logout'),
            ])
->renderHook(
    'panels::body.start',
    fn () => '<style>
        .fi-sidebar { border-right: 2px solid #e5e7eb !important; }
        .fi-sidebar-item-button.fi-active,
        .fi-sidebar-item-button[aria-current="page"] {
            background-color: rgba(13, 148, 136, 0.12) !important;
            border-radius: 8px !important;
            border-left: 4px solid #0D9488 !important;
            color: #0D9488 !important;
            font-weight: 700 !important;
        }
        .fi-sidebar-item-button.fi-active svg,
        .fi-sidebar-item-button[aria-current="page"] svg {
            color: #0D9488 !important;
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