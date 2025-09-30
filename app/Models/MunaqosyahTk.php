<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MunaqosyahTk extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $table = 'munaqosyah_tks';
    public static function booted()
    {
        static::deleted(function ($guru) {
            if ($guru->dokumentasi) {
                Storage::disk('public')->delete($guru->dokumentasi);
            }
        });

        static::updating(function ($guru) {
            if ($guru->getOriginal('dokumentasi')) {
                if ($guru->isDirty('dokumentasi')) {
                    Storage::disk('public')->delete($guru->getOriginal('dokumentasi'));
                }
            }
        });
    }
}
