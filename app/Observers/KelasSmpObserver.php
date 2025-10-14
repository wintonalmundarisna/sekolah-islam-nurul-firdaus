<?php

namespace App\Observers;

use App\Models\KelasSmp;
use Illuminate\Support\Facades\DB;

class KelasSmpObserver
{
    /**
     * Handle the KelasSmp "created" event.
     */
    public function created(KelasSmp $kelasSmp): void
    {
        //
    }

    public function updated(KelasSmp $kelasSmp): void
    {
        if ($kelasSmp->isDirty('rombel')) {
            $oldRombel = $kelasSmp->getOriginal('rombel');
            $newRombel = $kelasSmp->rombel;

            DB::table('peserta_didik_smps')
                ->where('rombel-saat-ini', $oldRombel)
                ->update(['rombel-saat-ini' => $newRombel]);
        }
    }

    public function deleted(KelasSmp $kelasSmp): void
    {
        $rombel = $kelasSmp->rombel;

        DB::table('peserta_didik_smps')
            ->where('rombel-saat-ini', $rombel)
            ->update(['rombel-saat-ini' => null]);
    }

    /**
     * Handle the KelasSmp "restored" event.
     */
    public function restored(KelasSmp $kelasSmp): void
    {
        //
    }

    /**
     * Handle the KelasSmp "force deleted" event.
     */
    public function forceDeleted(KelasSmp $kelasSmp): void
    {
        //
    }
}
