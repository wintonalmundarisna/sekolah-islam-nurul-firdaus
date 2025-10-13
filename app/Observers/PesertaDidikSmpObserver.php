<?php

namespace App\Observers;

use App\Models\PesertaDidikSmp;
use App\Models\KelasSmp;
use Illuminate\Support\Facades\DB;

class PesertaDidikSmpObserver
{
    public function created(PesertaDidikSmp $pesertaDidikSmp): void
    {
        $rombel = $pesertaDidikSmp['rombel-saat-ini'];

        if (!empty($rombel)) {
            DB::table('kelas_smps')
                ->where('rombel', $rombel)
                ->update([
                    'jumlah_siswa' => DB::raw('COALESCE(jumlah_siswa, 0) + 1')
                ]);
        }
    }

    public function updated(PesertaDidikSmp $pesertaDidikSmp): void
    {
        if ($pesertaDidikSmp->isDirty('rombel-saat-ini')) {
            $oldRombel = $pesertaDidikSmp->getOriginal('rombel-saat-ini');
            $newRombel = $pesertaDidikSmp['rombel-saat-ini'];

            if (!empty($oldRombel)) {
                DB::table('kelas_smps')
                    ->where('rombel', $oldRombel)
                    ->update([
                        'jumlah_siswa' => DB::raw('GREATEST(COALESCE(jumlah_siswa, 0) - 1, 0)')
                    ]);
            }

            if (!empty($newRombel)) {
                DB::table('kelas_smps')
                    ->where('rombel', $newRombel)
                    ->update([
                        'jumlah_siswa' => DB::raw('COALESCE(jumlah_siswa, 0) + 1')
                    ]);
            }
        }
    }

    public function deleted(PesertaDidikSmp $pesertaDidikSmp): void
    {
        $rombel = $pesertaDidikSmp['rombel-saat-ini'];

        if (!empty($rombel)) {
            DB::table('kelas_smps')
                ->where('rombel', $rombel)
                ->update([
                    'jumlah_siswa' => DB::raw('GREATEST(COALESCE(jumlah_siswa, 0) - 1, 0)')
                ]);
        }
    }
}
