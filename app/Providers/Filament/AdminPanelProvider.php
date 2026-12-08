<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\MonthlyRevenueChart;
use App\Filament\Widgets\SalesByCategoryChart;
use App\Filament\Widgets\StatsOverviewWidget;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('Reloo')
            ->darkMode(false)
            ->colors([
                'primary' => Color::hex('#5B21E6'),
            ])
            ->navigationItems([
                NavigationItem::make('Lihat toko publik')
                    ->url('/')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->sort(100),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                StatsOverviewWidget::class,
                MonthlyRevenueChart::class,
                SalesByCategoryChart::class,
            ])
            ->renderHook(
                PanelsRenderHook::STYLES_AFTER,
                fn (): HtmlString => new HtmlString(<<<'HTML'
                    <style>
                        .fi-body {
                            background-color: #FAFAFA;
                        }

                        .fi-sidebar {
                            background-color: #0F0F10 !important;
                            border-right: 1px solid #232326;
                        }

                        .fi-sidebar-header {
                            border-bottom: 1px solid #232326;
                        }

                        .fi-sidebar .fi-logo,
                        .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > .fi-sidebar-item-label,
                        .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > .fi-icon {
                            color: #EDEDED !important;
                        }

                        .fi-sidebar-group-label,
                        .fi-sidebar-item-label,
                        .fi-sidebar-item-btn > .fi-icon,
                        .fi-sidebar-group-btn > .fi-icon {
                            color: #85858B !important;
                        }

                        .fi-sidebar-item.fi-active > .fi-sidebar-item-btn {
                            background-color: #1E1E21 !important;
                            border: 1px solid #232326;
                        }

                        .fi-sidebar-item.fi-sidebar-item-has-url > .fi-sidebar-item-btn:hover,
                        .fi-sidebar-item.fi-sidebar-item-has-url > .fi-sidebar-item-btn:focus-visible {
                            background-color: #1E1E21 !important;
                        }

                        .fi-sidebar-item.fi-sidebar-item-has-url > .fi-sidebar-item-btn:hover > .fi-sidebar-item-label,
                        .fi-sidebar-item.fi-sidebar-item-has-url > .fi-sidebar-item-btn:hover > .fi-icon {
                            color: #EDEDED !important;
                        }

                        .fi-sidebar-footer {
                            border-top-color: #232326 !important;
                        }
                    </style>
                HTML),
            )
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
