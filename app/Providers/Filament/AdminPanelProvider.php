<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard;
use App\Filament\Widgets\MonthlyRevenueChart;
use App\Filament\Widgets\RecentOrdersWidget;
use App\Filament\Widgets\SalesByCategoryChart;
use App\Filament\Widgets\StatsOverviewWidget;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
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
            ->brandLogo(fn (): HtmlString => new HtmlString(
                '<div style="display:flex;align-items:center;gap:10px;min-width:0;">'
                .'<img src="'.e(asset('images/brand/reloo-icon.png')).'" alt="Reloo" style="width:28px;height:28px;object-fit:contain;border-radius:6px;flex-shrink:0;" />'
                .'<div style="min-width:0;line-height:1.1;">'
                .'<img src="'.e(asset('images/brand/reloo-horizontal-white.png')).'" alt="Reloo" style="height:16px;width:auto;object-fit:contain;display:block;" />'
                .'<span style="display:block;margin-top:3px;font-size:11px;line-height:14px;font-weight:400;color:#85858B;">Admin studio</span>'
                .'</div>'
                .'</div>'
            ))
            ->brandLogoHeight('2.25rem')
            ->font('Instrument Sans')
            ->darkMode(false)
            ->colors([
                'primary' => Color::hex('#5B21E6'),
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
                RecentOrdersWidget::class,
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString(<<<'HTML'
                    <link rel="preconnect" href="https://fonts.googleapis.com" />
                    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
                    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@400;500;600&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet" />
                HTML),
            )
            ->renderHook(
                PanelsRenderHook::SIDEBAR_FOOTER,
                fn (): HtmlString => new HtmlString(view('filament.partials.sidebar-footer')->render()),
            )
            ->renderHook(
                PanelsRenderHook::STYLES_AFTER,
                fn (): HtmlString => new HtmlString(<<<'HTML'
                    <style>
                        .fi-body {
                            background-color: #FAFAFA;
                            color: #171717;
                            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
                        }

                        .fi-topbar {
                            background-color: #FFFFFF;
                            border-bottom: 1px solid #E5E5E7;
                            box-shadow: none;
                        }

                        .fi-header-heading {
                            font-size: 18px !important;
                            line-height: 24px !important;
                            font-weight: 500 !important;
                            letter-spacing: -0.01em !important;
                            color: #171717 !important;
                        }

                        .fi-header-actions .fi-btn.fi-color-primary {
                            background-color: #171717 !important;
                            color: #FFFFFF !important;
                            border-color: #171717 !important;
                        }

                        .fi-header-actions .fi-btn.fi-color-primary:hover {
                            background-color: #2B2B2E !important;
                        }

                        .fi-sidebar {
                            background-color: #0F0F10 !important;
                            border-right: 1px solid #232326;
                        }

                        .fi-sidebar-header {
                            border-bottom: 1px solid #232326;
                            background-color: #0F0F10 !important;
                        }

                        .fi-sidebar-item-btn {
                            position: relative;
                            border-radius: 8px !important;
                            border: 1px solid transparent;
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
                            border: 1px solid #232326 !important;
                        }

                        .fi-sidebar-item.fi-active > .fi-sidebar-item-btn::before {
                            content: '';
                            position: absolute;
                            left: 0;
                            top: 8px;
                            bottom: 8px;
                            width: 3px;
                            border-radius: 2px;
                            background-color: #5B21E6;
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
                            border-top: 1px solid #232326 !important;
                            padding: 12px !important;
                        }

                        .fi-wi-stats-overview-stat,
                        .fi-section,
                        .fi-ta-ctn,
                        .reloo-graphite-card {
                            background-color: #FFFFFF !important;
                            border: 1px solid #E5E5E7 !important;
                            border-radius: 16px !important;
                            box-shadow: none !important;
                        }

                        .fi-wi-stats-overview-stat-value {
                            font-family: 'Geist Mono', monospace !important;
                            font-variant-numeric: tabular-nums !important;
                            font-size: 26px !important;
                            line-height: 34px !important;
                            font-weight: 500 !important;
                            letter-spacing: -0.015em !important;
                            color: #171717 !important;
                        }

                        .fi-wi-stats-overview-stat-label {
                            font-size: 13px !important;
                            color: #737373 !important;
                        }

                        .reloo-mono,
                        .font-mono,
                        .tnum {
                            font-family: 'Geist Mono', monospace;
                            font-variant-numeric: tabular-nums;
                            font-feature-settings: "tnum" 1;
                        }

                        .u-status-dot {
                            display: inline-flex;
                            align-items: center;
                            gap: 8px;
                            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
                            font-weight: 500;
                        }

                        .u-status-dot--tag {
                            padding: 4px 8px;
                            border-radius: 6px;
                            border-width: 1px;
                            border-style: solid;
                        }

                        .u-dot {
                            width: 6px;
                            height: 6px;
                            border-radius: 9999px;
                            flex-shrink: 0;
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
