<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\File;
use Livewire\Attributes\On;

class ExcelCacheCleanerWidget extends Widget
{
    protected static string $view = 'filament.widgets.excel-cache-cleaner-widget';

    // public function getCacheStats(): array
    // {
    //     $dataPath = storage_path('framework/cache/data');
    //     $excelPath = storage_path('framework/cache/laravel-excel');
    
    //     $files = collect()
    //         ->merge(File::exists($dataPath) ? File::allFiles($dataPath) : [])
    //         ->merge(File::exists($excelPath) ? File::allFiles($excelPath) : []);
    
    //     $totalSize = $files->sum(fn ($file) => $file->getSize());
    //     $latestFile = $files->sortByDesc(fn ($file) => $file->getMTime())->first();
    
    //     return [
    //         'jumlah_file' => $files->count(),
    //         'ukuran_total' => number_format($totalSize / 1024, 2) . ' KB',
    //         'terbaru' => $latestFile ? date('Y-m-d H:i:s', $latestFile->getMTime()) : 'Tidak ada',
    //     ];
    // }

    public function getCacheStats(): array
    {
        $paths = [
            storage_path('framework/cache/data'),
            storage_path('framework/cache/laravel-excel'),
            storage_path('app/filament-import'),
            storage_path('app/livewire-tmp'),
        ];

        $files = collect();

        foreach ($paths as $path) {
            if (File::exists($path)) {
                $files = $files->merge(File::allFiles($path));
            }
        }

        $totalSize = $files->sum(fn ($file) => $file->getSize());
        $latestFile = $files->sortByDesc(fn ($file) => $file->getMTime())->first();

        return [
            'jumlah_file' => $files->count(),
            'ukuran_total' => number_format($totalSize / 1024, 2) . ' KB',
            'terbaru' => $latestFile ? date('Y-m-d H:i:s', $latestFile->getMTime()) : 'Tidak ada',
        ];
    }

    
    // public function cleanCache(): void
    // {
    //     $dataPath = storage_path('framework/cache/data');
    //     $excelPath = storage_path('framework/cache/laravel-excel');

    //     $files = collect()
    //         ->merge(File::exists($dataPath) ? File::allFiles($dataPath) : [])
    //         ->merge(File::exists($excelPath) ? File::allFiles($excelPath) : []);

    //     foreach ($files as $file) {
    //         File::delete($file);
    //     }

    //     $this->dispatch('cacheCleaned');
    // }

    public function cleanCache(): void
    {
        $paths = [
            storage_path('framework/cache/data'),
            storage_path('framework/cache/laravel-excel'),
            storage_path('app/filament-import'),
            storage_path('app/livewire-tmp'),
        ];

        foreach ($paths as $path) {
            if (File::exists($path)) {
                foreach (File::allFiles($path) as $file) {
                    File::delete($file);
                }
            }
        }

        $this->dispatch('cacheCleaned');
    }

}

// done
