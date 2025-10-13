<?php

namespace App\Observers;

use App\Models\Kelas;
use Illuminate\Support\Facades\DB;

class KelasObserver
{
    /**
     * Handle the Kelas "created" event.
     */
    public function created(Kelas $kelas): void
    {
        //
    }

    // ketika rombel pada kelas diubah, maka rombel-saat-ini pada tabel peserta didik juga diubah
    public function updated(Kelas $kelas): void
    {
        if ($kelas->isDirty('rombel')) {
            $oldRombel = $kelas->getOriginal('rombel');
            $newRombel = $kelas->rombel;

            DB::table('peserta_didiks')
                ->where('rombel-saat-ini', $oldRombel)
                ->update(['rombel-saat-ini' => $newRombel]);
        }
    }


    // ketika rombel pada kelas dihapus, maka rombel-saat-ini pada tabel peserta didik juga dihapus
    public function deleted(Kelas $kelas): void
    {
        $rombel = $kelas->rombel;

        DB::table('peserta_didiks')
            ->where('rombel-saat-ini', $rombel)
            ->update(['rombel-saat-ini' => null]);
    }

    /**
     * Handle the Kelas "restored" event.
     */
    public function restored(Kelas $kelas): void
    {
        //
    }

    /**
     * Handle the Kelas "force deleted" event.
     */
    public function forceDeleted(Kelas $kelas): void
    {
        //
    }
}
