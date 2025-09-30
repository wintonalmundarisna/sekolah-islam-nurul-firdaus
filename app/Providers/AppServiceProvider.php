<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Filament\Navigation\NavigationGroup;
use Filament\Facades\Filament;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use App\Http\Responses\LoginResponse as CustomLoginResponse;
use Filament\Widgets\AccountWidget;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        AccountWidget::macro('getLogoutUrl', function () {
            // arahkan ke logout admin (bisa dipakai panel lain juga)
            return url('/admin/logout');
        });
    
        // matikan Livewire action bawaan supaya ga tabrakan
        AccountWidget::macro('getLogoutAction', function () {
            return null;
        });
        
    }

    // public $singletons = [
    //     LoginResponse::class => CustomLoginResponse::class,
    // ];
}
