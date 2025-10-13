<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesanSmp extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $table = 'pesan_smps';

}
