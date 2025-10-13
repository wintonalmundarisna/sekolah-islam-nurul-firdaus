<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Models\KelasTk;


class GuruTk extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $table = 'guru_tks';
    // protected $primaryKey = 'id';

    // ketika terjadi sesuatu pada model ini, maka hapus gambar di storage
    // di laravel doc namanya model event
    public static function booted()
    {
        static::deleted(function ($guru) {
            if ($guru->foto) {
                    Storage::disk('public')->delete($guru->foto);
            }
        });

        static::updating(function ($guru) {
            if ($guru->getOriginal('foto')) {
                if ($guru->isDirty('foto')) {
                    Storage::disk('public')->delete($guru->getOriginal('foto'));
                }
            }
        });
    }

    // satu guru bisa punya banyak kelas
    public function kelasYangDiampu()
    {
        return $this->hasMany(KelasTk::class, 'guru_tk_id');
    }

}
