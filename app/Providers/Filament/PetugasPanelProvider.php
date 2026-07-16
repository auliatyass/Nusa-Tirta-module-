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

class PetugasPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('petugas')
            ->path('petugas')
            ->colors([
                'primary' => '#EA580C',
            ])
            ->font('Poppins')
            ->darkMode(false)
            ->brandName('Nusa Tirta - Petugas Lapangan')
            ->discoverResources(in: app_path('Filament/Petugas/Resources'), for: 'App\\Filament\\Petugas\\Resources')
            ->discoverPages(in: app_path('Filament/Petugas/Pages'), for: 'App\\Filament\\Petugas\\Pages')
            ->pages([
                \App\Filament\Petugas\Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Petugas/Widgets'), for: 'App\\Filament\\Petugas\\Widgets')
            ->widgets([])
            ->navigationItems([
                NavigationItem::make('Keluar')
                    ->icon('heroicon-o-arrow-left-on-rectangle')
                    ->sort(99)
                    ->url('/petugas/logout'),
            ])
            ->renderHook(
                'panels::body.start',
                fn () => '
                <style>
                    .fi-sidebar { border-right: 2px solid #e5e7eb !important; }
                    .fi-sidebar-item-button.fi-active,
                    .fi-sidebar-item-button[aria-current="page"] {
                        background-color: rgba(234, 88, 12, 0.12) !important;
                        border-radius: 8px !important;
                        border-left: 4px solid #EA580C !important;
                        color: #EA580C !important;
                        font-weight: 700 !important;
                    }
                    .fi-sidebar-item-button.fi-active svg,
                    .fi-sidebar-item-button[aria-current="page"] svg {
                        color: #EA580C !important;
                    }
                    .fi-header-heading {
                        font-size: 26px !important;
                        font-weight: 700 !important;
                    }
                </style>
                <script>
                document.addEventListener("DOMContentLoaded", function() {
                    function attachSignOutConfirm() {
                        document.querySelectorAll("a[href=\'/petugas/logout\']").forEach(function(el) {
                            if (!el.dataset.bound) {
                                el.dataset.bound = "true";
                                el.addEventListener("click", function(e) {
                                    e.preventDefault();
                                    if (confirm("Anda yakin ingin keluar?")) {
                                        window.location.href = "/petugas/logout";
                                    }
                                });
                            }
                        });
                    }
                    attachSignOutConfirm();

                    function enlargePageTitle() {
                        document.querySelectorAll("h1, h2").forEach(function(el) {
                            if (el.textContent.trim() === "Dashboard") {
                                el.style.fontSize = "28px";
                                el.style.fontWeight = "700";
                            }
                        });
                    }
                    enlargePageTitle();

                    const observer = new MutationObserver(function() {
                        attachSignOutConfirm();
                        enlargePageTitle();
                    });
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