<?php

namespace App\Observers;

use App\Models\PesertaDidik;
use App\Models\Kelas;
use Illuminate\Support\Facades\DB;

class PesertaDidikObserver
{
    // ketika create siswa, maka jumlah_siswa pada tabel kelas di increment
    public function created(PesertaDidik $pesertaDidik): void
    {
        $rombel = $pesertaDidik['rombel-saat-ini'];

        if (!empty($rombel)) {
            DB::table('kelas')
                ->where('rombel', $rombel)
                ->update([
                    'jumlah_siswa' => DB::raw('COALESCE(jumlah_siswa, 0) + 1')
                ]);
        }
    }

    // ketika create siswa, maka jumlah_siswa pada tabel kelas di update juga
    public function updated(PesertaDidik $pesertaDidik): void
    {
        if ($pesertaDidik->isDirty('rombel-saat-ini')) {
            $oldRombel = $pesertaDidik->getOriginal('rombel-saat-ini');
            $newRombel = $pesertaDidik['rombel-saat-ini'];

            if (!empty($oldRombel)) {
                DB::table('kelas')
                    ->where('rombel', $oldRombel)
                    ->update([
                        'jumlah_siswa' => DB::raw('GREATEST(COALESCE(jumlah_siswa, 0) - 1, 0)')
                    ]);
            }

            if (!empty($newRombel)) {
                DB::table('kelas')
                    ->where('rombel', $newRombel)
                    ->update([
                        'jumlah_siswa' => DB::raw('COALESCE(jumlah_siswa, 0) + 1')
                    ]);
            }
        }
    }

    // ketika create siswa, maka jumlah_siswa pada tabel kelas di decrement
    public function deleted(PesertaDidik $pesertaDidik): void
    {
        $rombel = $pesertaDidik['rombel-saat-ini'];

        if (!empty($rombel)) {
            DB::table('kelas')
                ->where('rombel', $rombel)
                ->update([
                    'jumlah_siswa' => DB::raw('GREATEST(COALESCE(jumlah_siswa, 0) - 1, 0)')
                ]);
        }
    }
}
