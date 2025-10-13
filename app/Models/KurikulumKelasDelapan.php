<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KurikulumKelasDelapan extends Model
{
    use HasFactory;
    protected $table = 'kurikulum_kelas_delapan';
    protected $guarded = ['id'];
}
