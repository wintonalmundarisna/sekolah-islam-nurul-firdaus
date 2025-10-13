<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KegiatanTahunanTk extends Model
{
    use HasFactory;
    protected $table = 'kegiatan_tahunan_tks';
    protected $guarded = ['id'];
}
