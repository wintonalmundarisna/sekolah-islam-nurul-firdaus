<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KurikulumKelasTigaTk extends Model
{
    use HasFactory;
    protected $table = 'kurikulum_kelas_tiga_tks';
    protected $guarded = ['id'];
}
