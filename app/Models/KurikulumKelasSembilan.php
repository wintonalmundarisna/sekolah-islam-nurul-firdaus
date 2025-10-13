<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KurikulumKelasSembilan extends Model
{
    use HasFactory;
    protected $table = 'kurikulum_kelas_sembilan';
    protected $guarded = ['id'];
}
