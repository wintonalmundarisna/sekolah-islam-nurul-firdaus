<?php

namespace App\Filament\TK\Widgets;

use App\Models\GuruTk;
use App\Models\PesertaDidikTk;
use App\Models\TenagaKependidikanTk;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Support\Enums\IconPosition;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $jmlTendik = TenagaKependidikanTk::count();
        $tendikLaki = TenagaKependidikanTk::where('jk', 'L')->count();
        $tendikP = TenagaKependidikanTk::where('jk', 'P')->count();

        $jmlGuru = GuruTk::count();
        $guruLaki = GuruTk::where('jk', 'L')->count();
        $guruP = GuruTk::where('jk', 'P')->count();

        $jmlSiswa = PesertaDidikTk::count();
        $siswaLaki = PesertaDidikTk::where('jk', 'Laki-laki')->count();
        $siswaP = PesertaDidikTk::where('jk', 'Perempuan')->count();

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
