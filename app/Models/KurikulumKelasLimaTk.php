<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KurikulumKelasLimaTk extends Model
{
    use HasFactory;
    protected $table = 'kurikulum_kelas_lima_tks';
    protected $guarded = ['id'];
}
