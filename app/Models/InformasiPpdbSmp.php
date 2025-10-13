<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InformasiPpdbSmp extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $table = 'informasi_ppdb_smps';
}
