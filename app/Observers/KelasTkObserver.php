<?php

namespace App\Observers;

use App\Models\KelasTk;
use Illuminate\Support\Facades\DB;

class KelasTkObserver
{
    /**
     * Handle the KelasTk "created" event.
     */
    public function created(KelasTk $kelasTk): void
    {
        //
    }

    public function updated(KelasTk $kelasTk): void
    {
        if ($kelasTk->isDirty('rombel')) {
            $oldRombel = $kelasTk->getOriginal('rombel');
            $newRombel = $kelasTk->rombel;

            DB::table('peserta_didik_tks')
                ->where('rombel-saat-ini', $oldRombel)
                ->update(['rombel-saat-ini' => $newRombel]);
        }
    }

    public function deleted(KelasTk $kelasTk): void
    {
        $rombel = $kelasTk->rombel;

        DB::table('peserta_didik_tks')
            ->where('rombel-saat-ini', $rombel)
            ->update(['rombel-saat-ini' => null]);
    }

    /**
     * Handle the KelasTk "restored" event.
     */
    public function restored(KelasTk $kelasTk): void
    {
        //
    }

    /**
     * Handle the KelasTk "force deleted" event.
     */
    public function forceDeleted(KelasTk $kelasTk): void
    {
        //
    }
}
