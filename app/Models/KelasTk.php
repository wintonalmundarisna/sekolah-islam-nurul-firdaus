<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Models\GuruTk;

class KelasTk extends Model
{
    use HasFactory;
    protected $table = 'kelas_tks';
    protected $guarded = ['id'];


    // kelas ini dimiliki oleh satu guru sebagai wali kelas
    public function waliKelas()
    {
        return $this->belongsTo(GuruTk::class, 'guru_tk_id');
    }
}
