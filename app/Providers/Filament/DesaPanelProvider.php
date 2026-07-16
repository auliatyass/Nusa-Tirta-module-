<?php
namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Filament\Desa\Pages\Dashboard;

class DesaPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('desa')
            ->path('desa')
            ->colors([
                'primary' => '#16A34A',
            ])
            ->font('Poppins')
            ->brandName('Nusa Tirta - Desa')
            ->discoverResources(in: app_path('Filament/Desa/Resources'), for: 'App\\Filament\\Desa\\Resources')
            ->discoverPages(in: app_path('Filament/Desa/Pages'), for: 'App\\Filament\\Desa\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Desa/Widgets'), for: 'App\\Filament\\Desa\\Widgets')
            ->widgets([])
            ->navigationItems([
                NavigationItem::make('Keluar')
                    ->icon('heroicon-o-arrow-left-on-rectangle')
                    ->sort(9999)
                    ->url('/desa/logout'),
            ])
            ->renderHook(
                'panels::body.start',
                fn () => '
                <style>
                    .fi-sidebar { border-right: 4px solid #e5e7eb !important; }
                    .fi-sidebar-item-button.fi-active,
                    .fi-sidebar-item-button[aria-current="page"] {
                        background-color: rgba(22, 163, 74, 0.12) !important;
                        border-radius: 8px !important;
                        border-left: 4px solid #16A34A !important;
                        color: #16A34A !important;
                        font-weight: 700 !important;
                    }
                    .fi-sidebar-item-button.fi-active svg,
                    .fi-sidebar-item-button[aria-current="page"] svg {
                        color: #16A34A !important;
                    }
                </style>
                <script>
                document.addEventListener("DOMContentLoaded", function() {
                    function attachSignOutConfirm() {
                        document.querySelectorAll("a[href=\'/desa/logout\']").forEach(function(el) {
                            if (!el.dataset.bound) {
                                el.dataset.bound = "true";
                                el.addEventListener("click", function(e) {
                                    e.preventDefault();
                                    if (confirm("Anda yakin ingin keluar?")) {
                                        window.location.href = "/desa/logout";
                                    }
                                });
                            }
                        });
                    }
                    attachSignOutConfirm();
                    const observer = new MutationObserver(attachSignOutConfirm);
                    observer.observe(document.body, { childList: true, subtree: true });
                });
                </script>',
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