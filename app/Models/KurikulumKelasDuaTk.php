<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KurikulumKelasDuaTk extends Model
{
    use HasFactory;
    protected $table = 'kurikulum_kelas_dua_tks';
    protected $guarded = ['id'];
}
