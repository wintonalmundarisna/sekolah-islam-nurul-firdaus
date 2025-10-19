<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Filament\Navigation\NavigationGroup;
use Filament\Facades\Filament;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use App\Http\Responses\LoginResponse as CustomLoginResponse;
use Filament\Widgets\AccountWidget;
use App\Observers\PesertaDidikTkObserver;
use App\Observers\PesertaDidikObserver;
use App\Observers\PesertaDidikSmpObserver;
use App\Models\PesertaDidikTk;
use App\Models\PesertaDidik;
use App\Models\PesertaDidikSmp;
use App\Models\KelasTk;
use App\Models\Kelas;
use App\Models\KelasSmp;
use App\Observers\KelasTkObserver;
use App\Observers\KelasObserver;
use App\Observers\KelasSmpObserver;
// use Illuminate\Database\Eloquent\Model;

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

        // cek n+1 dengan mencegah lazy loading penyebab n+1
        // Model::preventLazyLoading(! $this->app->isProduction());

        // untuk hitung jumlah_siswa pada kelasTk
        PesertaDidikTk::observe(PesertaDidikTkObserver::class);
        PesertaDidik::observe(PesertaDidikObserver::class);
        PesertaDidikSmp::observe(PesertaDidikSmpObserver::class);

        // ketika rombel pada kelas dihapus, maka rombel-saat-ini pada peserta didik lakukan ini
        KelasTk::observe(KelasTkObserver::class);
        Kelas::observe(KelasObserver::class);
        KelasSmp::observe(KelasSmpObserver::class);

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
