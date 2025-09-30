<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KurikulumKelasSatuTk extends Model
{
    use HasFactory;
    protected $table = 'kurikulum_kelas_satu_tks';
    protected $guarded = ['id'];
}
