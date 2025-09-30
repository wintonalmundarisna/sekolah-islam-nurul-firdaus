<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KurikulumKelasEnamTk extends Model
{
    use HasFactory;
    protected $table = 'kurikulum_kelas_enam_tks';
    protected $guarded = ['id'];
}
