<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TitikRawan extends Model
{
    protected $fillable = ['nama_jalan', 'keterangan', 'latitude', 'longitude', 'tingkat_kerawanan'];
}
