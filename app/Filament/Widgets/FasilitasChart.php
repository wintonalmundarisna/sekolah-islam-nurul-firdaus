<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
// use App\Models\Fasilitas;
use App\Models\PesertaDidik;

class FasilitasChart extends ChartWidget
{
    protected static ?string $heading = 'Data Siswa per Rombel';
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $data = \App\Models\PesertaDidik::select('rombel-saat-ini')
            ->groupBy('rombel-saat-ini')
            ->selectRaw('count(*) as jumlah')
            ->get();
    
        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Siswa per Rombel',
                    'data' => $data->pluck('jumlah'),
                ],
            ],
            'labels' => $data->pluck('rombel-saat-ini'),
        ];
    }
    

    protected function getType(): string
    {
        return 'bar';
    }
}
