<?php

namespace App\Filament\Smp\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\PesertaDidikSmp;

class SiswaChart extends ChartWidget
{
    protected static ?string $heading = 'Data Siswa per Rombel';
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $data = PesertaDidikSmp::select('rombel-saat-ini')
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
