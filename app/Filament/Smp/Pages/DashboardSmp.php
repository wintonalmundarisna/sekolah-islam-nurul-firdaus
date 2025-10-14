<?php

namespace App\Filament\Smp\Pages;

use App\Filament\Smp\Resources\SmpResource;
use Filament\Pages\Page;
use Filament\Widgets\Widget;
use Filament\Facades\Filament;
use Filament\Widgets\WidgetConfiguration;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Support\Facades\FilamentIcon;
use Filament\Pages\Dashboard as BaseDashboard;
use App\Filament\Widgets\ExcelCacheCleanerWidget;

class DashboardSmp extends Page
{
    protected static string $resource = SmpResource::class;

    protected static string $view = 'filament.smp.resources.smp-resource.pages.dashboard-smp';

    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationLabel = 'Dashboard';

    public static function getNavigationLabel(): string
    {
        return static::$navigationLabel ??
            static::$title ??
            __('Dashboard SMP');
    }

    // public static function getNavigationIcon(): ?string
    // {
    //     return static::$navigationIcon
    //         ?? FilamentIcon::resolve('panels::pages.dashboard-tk.navigation-item')
    //         ?? (Filament::hasTopNavigation() ? 'heroicon-m-home' : 'heroicon-o-home');
    // }

    // public static function getRoutePath(): string
    // {
    //     return static::$routePath;
    // }

    /**
     * @return array<class-string<Widget> | WidgetConfiguration>
     */
    public function getWidgets(): array
    {
        return Filament::getWidgets();
    }

    /**
     * @return array<class-string<Widget> | WidgetConfiguration>
     */
    public function getVisibleWidgets(): array
    {
        return $this->filterVisibleWidgets($this->getWidgets());
    }

    /**
     * @return int | string | array<string, int | string | null>
     */
    public function getColumns(): int | string | array
    {
        return 2;
    }

    public function getTitle(): string | Htmlable
    {
        // return static::$title ?? __('filament-panels::pages/dashboard.title');
        return static::$title ?? __('Dashboard SMP');
    }

    // use HasWidgets;

    protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Widgets\CustomAccountWidget::class,
            \App\Filament\Widgets\ExcelCacheCleanerWidget::class,
            \App\Filament\Smp\Widgets\StatsOverview::class,
            \App\Filament\Smp\Widgets\SiswaChart::class,
        ];
    }
}
