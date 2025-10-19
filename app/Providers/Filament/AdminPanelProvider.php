<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Navigation\NavigationGroup;
use App\Filament\Resources\GuruResource;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Navigation\NavigationBuilder;
use Filament\Enums\ThemeMode;
use Hasnayeen\Themes\Http\Middleware\SetTheme;
use App\Filament\Widgets\ExcelCacheCleanerWidget;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->colors([
                'primary' => Color::Lime,
            ])
            ->login(\Filament\Pages\Auth\Login::class)
            // ->login(\Filament\Pages\Auth\Register::class)
            ->profile()
            // ->middleware(['auth'])
            ->darkModeBrandLogo(asset('assets/logo-new.png'))
            ->brandLogo(asset('assets/logo-new.png'))
            ->favicon(asset('assets/fav-icon.png'))
            ->brandName('NUFIS')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path(path: 'Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                // Widgets\AccountWidget::class,
                // Widgets\FilamentInfoWidget::class,
                \App\Filament\Widgets\CustomAccountWidget::class,
                ExcelCacheCleanerWidget::class,
                Widgets\StatsOverviewWidget::class,
                // Widgets\FasilitasChart::class,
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
            ])
            ->navigationGroups([
                'Program Sekolah SD',
                'Kurikulum SD',
                'Kesiswaan SD',
                'Informasi SD',
                'Galeri SD',
                'SPMB SD',
                'Pindah Panel',
                // 'Peserta Didik',
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            
            ->navigationItems([
                NavigationItem::make('TK')
                    ->url('/tk') // atau route ke panel TK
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


// done
