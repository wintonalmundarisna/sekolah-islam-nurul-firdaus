<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KegiatanTahunanSmp extends Model
{
    use HasFactory;
    protected $table = 'kegiatan_tahunan_smps';
    protected $guarded = ['id'];
}
