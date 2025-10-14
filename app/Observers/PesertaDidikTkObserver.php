<?php

namespace App\Observers;

use App\Models\PesertaDidikTk;
use App\Models\KelasTk;
use Illuminate\Support\Facades\DB;


class PesertaDidikTkObserver
{
    public function created(PesertaDidikTk $pesertaDidikTk): void
    {
        $rombel = $pesertaDidikTk['rombel-saat-ini'];

        if (!empty($rombel)) {
            DB::table('kelas_tks')
                ->where('rombel', $rombel)
                ->update([
                    'jumlah_siswa' => DB::raw('COALESCE(jumlah_siswa, 0) + 1')
                ]);
        }
    }

    public function updated(PesertaDidikTk $pesertaDidikTk): void
    {
        if ($pesertaDidikTk->isDirty('rombel-saat-ini')) {
            $oldRombel = $pesertaDidikTk->getOriginal('rombel-saat-ini');
            $newRombel = $pesertaDidikTk['rombel-saat-ini'];

            if (!empty($oldRombel)) {
                DB::table('kelas_tks')
                    ->where('rombel', $oldRombel)
                    ->update([
                        'jumlah_siswa' => DB::raw('GREATEST(COALESCE(jumlah_siswa, 0) - 1, 0)')
                    ]);
            }

            if (!empty($newRombel)) {
                DB::table('kelas_tks')
                    ->where('rombel', $newRombel)
                    ->update([
                        'jumlah_siswa' => DB::raw('COALESCE(jumlah_siswa, 0) + 1')
                    ]);
            }
        }
    }

    public function deleted(PesertaDidikTk $pesertaDidikTk): void
    {
        $rombel = $pesertaDidikTk['rombel-saat-ini'];

        if (!empty($rombel)) {
            DB::table('kelas_tks')
                ->where('rombel', $rombel)
                ->update([
                    'jumlah_siswa' => DB::raw('GREATEST(COALESCE(jumlah_siswa, 0) - 1, 0)')
                ]);
        }
    }
}
