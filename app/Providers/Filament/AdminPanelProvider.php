<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard;
use App\Filament\Widgets\CategoryViewsChart;
use App\Filament\Widgets\NewsStatsOverview;
use App\Filament\Widgets\WelcomeBannerWidget;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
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
            ->brandName('TIGAENAMPULUH.ONLINE')
            ->brandLogo(fn (): HtmlString => new HtmlString('
                <div class="t360-brand-lockup">
                    <span class="t360-brand-title">TIGAENAMPULUH<span style="color:#C41E22;">.ONLINE</span></span>
                    <span class="t360-brand-sub">Lihat Indonesia dari Semua Sudut - 360°</span>
                </div>
            '))
            ->brandLogoHeight('3rem')
            ->favicon('/images/logo-sosmed.jpg')
            ->colors([
                'primary' => Color::Red,
            ])
            ->navigationItems([
                NavigationItem::make('Portal Publik')
                    ->url('/', shouldOpenInNewTab: true)
                    ->icon('heroicon-o-globe-alt')
                    ->sort(10),
                NavigationItem::make('Pesan Masuk')
                    ->group('Kontak Kami')
                    ->url('/admin/messages')
                    ->icon('heroicon-o-envelope')
                    ->badge(fn () => \Illuminate\Support\Facades\Schema::hasTable('messages')
                        ? (\App\Models\Message::where('is_read', false)->count() ?: null)
                        : null)
                    ->sort(14),
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString('
                    <style>
                        .t360-brand-lockup {
                            display: flex;
                            flex-direction: column;
                            line-height: 1.18;
                            padding: 2px 0;
                        }
                        .t360-brand-title {
                            font-size: 16px;
                            font-weight: 800;
                            letter-spacing: -0.01em;
                            color: #111827;
                        }
                        .t360-brand-sub {
                            font-size: 11px;
                            font-weight: 700;
                            color: #374151;
                            margin-top: 2px;
                        }
                        .dark .t360-brand-title {
                            color: #F9FAFB;
                        }
                        .dark .t360-brand-sub {
                            color: #D1D5DB;
                        }
                        .fi-sidebar-header {
                            height: auto !important;
                            min-height: 4.5rem;
                            padding-top: 0.75rem;
                            padding-bottom: 0.75rem;
                        }
                    </style>
                    <link rel="stylesheet" href="/css/news-editor.css?v=2">
                    <script src="/js/news-editor.js?v=2"></script>
                ')
            )
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
                fn (): string => Blade::render('
                    <div class="mt-6 text-center">
                        <a href="/" class="inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-lg shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-600 dark:hover:bg-gray-700 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            <span>Kembali ke Halaman Utama</span>
                        </a>
                    </div>
                ')
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->pages([
                Dashboard::class,
            ])
            ->widgets([
                WelcomeBannerWidget::class,
                NewsStatsOverview::class,
                CategoryViewsChart::class,
            ])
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
