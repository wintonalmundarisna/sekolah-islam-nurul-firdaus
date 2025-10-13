<?php

namespace App\Filament\Smp\Widgets;

use App\Models\GuruSmp;
use App\Models\PesertaDidikSmp;
use App\Models\TenagaKependidikanSmp;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $jmlTendik = TenagaKependidikanSmp::count();
        $tendikLaki = TenagaKependidikanSmp::where('jk', 'L')->count();
        $tendikP = TenagaKependidikanSmp::where('jk', 'P')->count();

        $jmlGuru = GuruSmp::count();
        $guruLaki = GuruSmp::where('jk', 'L')->count();
        $guruP = GuruSmp::where('jk', 'P')->count();

        $jmlSiswa = PesertaDidikSmp::count();
        $siswaLaki = PesertaDidikSmp::where('jk', 'Laki-laki')->count();
        $siswaP = PesertaDidikSmp::where('jk', 'Perempuan')->count();

        return [
            Stat::make('Jumlah Tenaga Pendidik', $jmlTendik)
                ->description("Laki-Laki: $tendikLaki | Perempuan: $tendikP")
                ->icon('heroicon-o-academic-cap')
                ->chart([1, 1])            
                ->color('danger'),
            Stat::make('Jumlah Guru', $jmlGuru)
                ->description("Laki-Laki: $guruLaki | Perempuan: $guruP")
                ->icon('heroicon-o-users')
                ->chart([1, 1])            
                ->color('warning'),
            Stat::make('Jumlah Peserta Didik', $jmlSiswa)
                ->description("Laki-Laki: $siswaLaki | Perempuan: $siswaP")
                ->icon('heroicon-o-user-group')
                ->chart([1, 1])            
                ->color('success'),
        ];
    }
}
