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
use App\Filament\Pages\Auth\Login;
use App\Filament\Pages\Auth\Register;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->registration(Register::class)
            ->colors([
                'primary' => '#1E3A8A',
                'warning' => '#F59E0B',
                'gray' => Color::Gray,
            ])
            ->font('Poppins')
            ->brandName('Nusa Tirta - Super Admin')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])
            ->navigationItems([
                NavigationItem::make('Keluar')
                    ->icon('heroicon-o-arrow-left-on-rectangle')
                    ->sort(99)
                    ->url('/admin/logout'),
            ])
            ->renderHook(
                'panels::body.start',
                fn () => '
                <style>
                    .fi-sidebar { border-right: 2px solid #e5e7eb !important; }
                    .fi-sidebar-item-button.fi-active,
                    .fi-sidebar-item-button[aria-current="page"] {
                        background-color: rgba(30, 58, 138, 0.12) !important;
                        border-radius: 8px !important;
                        border-left: 4px solid #1E3A8A !important;
                        color: #1E3A8A !important;
                        font-weight: 700 !important;
                    }
                    .fi-sidebar-item-button.fi-active svg,
                    .fi-sidebar-item-button[aria-current="page"] svg {
                        color: #1E3A8A !important;
                    }
                </style>
                <script>
                document.addEventListener("DOMContentLoaded", function() {
                    function attachLogoutConfirm() {
                        document.querySelectorAll("a[href=\'/admin/logout\']").forEach(function(el) {
                            if (!el.dataset.logoutBound) {
                                el.dataset.logoutBound = "true";
                                el.addEventListener("click", function(e) {
                                    e.preventDefault();
                                    if (confirm("Apakah yakin ingin keluar?")) {
                                        window.location.href = "/admin/logout";
                                    }
                                });
                            }
                        });
                    }
                    attachLogoutConfirm();
                    const observer = new MutationObserver(attachLogoutConfirm);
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