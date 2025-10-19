<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
// use Filament\Widgets;
use Filament\TK\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Navigation\NavigationItem;
use Filament\Enums\ThemeMode;
use Hasnayeen\Themes\Http\Middleware\SetTheme;
use App\Filament\Widgets\ExcelCacheCleanerWidget;

class TKPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('tk')
            ->path('tk')
            // ->login()
            // ->middleware(['auth'])
            ->colors([
                'primary' => Color::Cyan,
            ])
            ->profile()
            ->darkModeBrandLogo(asset('assets/logo-new.png'))
            ->brandLogo(asset('assets/logo-new.png'))
            ->favicon(asset('assets/fav-icon.png'))
            ->brandName('NUFIS')
            ->discoverResources(in: app_path('Filament/TK/Resources'), for: 'App\\Filament\\TK\\Resources')
            ->discoverPages(in: app_path('Filament/TK/Pages'), for: 'App\\Filament\\TK\\Pages')
            ->pages([
                // Pages\Dashboard::class,
                \App\Filament\TK\Pages\DashboardTk::class,
            ])
            ->discoverWidgets(in: app_path('Filament/TK/Widgets'), for: 'App\\Filament\\TK\\Widgets')
            // ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                \App\Filament\Widgets\CustomAccountWidget::class,
                \App\Filament\Widgets\ExcelCacheCleanerWidget::class,
                \App\Filament\TK\Widgets\StatsOverview::class,
                \App\Filament\TK\Widgets\SiswaChart::class,
            ])
            ->plugin(
                \Hasnayeen\Themes\ThemesPlugin::make()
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
                SetTheme::class
                // 'web',
                // Authenticate::class,
            ])
            ->navigationGroups([
                'Program Sekolah TK',
                'Kurikulum TK',
                'Kesiswaan TK',
                'Informasi TK',
                'Galeri TK',
                'SPMB TK',
                'Pindah Panel',
                // 'Peserta Didik',
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->navigationItems([
                NavigationItem::make('SD')
                    ->url('/admin') // atau route ke panel TK
                    ->icon('heroicon-o-academic-cap')
                    ->group('Pindah Panel')
                    ->sort(1), // opsional, untuk urutan
            ])
            ->navigationItems([
                NavigationItem::make('SMP')
                    ->url('/smp') // atau route ke panel TK
                    ->icon('heroicon-o-academic-cap')
                    ->group('Pindah Panel')
                    ->sort(2), // opsional, untuk urutan
            ]);
    }
}
