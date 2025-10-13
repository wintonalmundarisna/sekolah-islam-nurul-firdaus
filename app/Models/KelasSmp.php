<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Models\GuruSmp;

class KelasSmp extends Model
{
    use HasFactory;
    protected $table = 'kelas_smps';
    protected $guarded = ['id'];

    // kelas ini dimiliki oleh satu guru sebagai wali kelas
    public function waliKelas()
    {
        return $this->belongsTo(GuruSmp::class, 'guru_smp_id');
    }
}
