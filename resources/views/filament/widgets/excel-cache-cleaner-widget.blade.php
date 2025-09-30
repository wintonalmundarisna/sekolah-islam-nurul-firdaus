<x-filament::widget>
    @php $stats = $this->getCacheStats(); @endphp

    <div class="bg-white border border-gray-200/50 dark:border-black/50 dark:bg-gray-900 shadow-md rounded-lg p-6 space-y-4">

        <div class="flex items-center space-x-3">
            <svg class="w-7 h-7 text-yellow-500" fill="none" stroke="currentColor" stroke-width="2" 
                 viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" 
                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0a2 2 0 00-2-2H9a2 2 0 00-2 2m10 0H5"></path>
            </svg>
            <h5 class="text-md font-semibold text-gray-800 dark:text-gray-100">Sampah Excel</h5>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-gray-700 dark:text-gray-200">
            <p>📁 <span class="font-medium">Jumlah File:</span> <strong>{{ $stats['jumlah_file'] }}</strong></p>
            <p>💾 <span class="font-medium">Ukuran Total:</span> <strong>{{ $stats['ukuran_total'] }}</strong></p>
            {{-- <p>🕒 <span class="font-medium">File Terbaru:</span> <strong>{{ $stats['terbaru'] }}</strong></p> --}}
        </div>

        <x-filament::button wire:click="cleanCache" color="danger" class="mt-4">
            🧹 Bersihkan Sampah
        </x-filament::button>

        <div wire:poll.5s>
            @if(session()->has('cacheCleaned'))
                <p class="text-green-600 mt-3 transition duration-300 ease-in-out">
                    ✅ Sampah berhasil dibersihkan!
                </p>
            @endif
        </div>
    </div>
</x-filament::widget>

{{-- done --}}