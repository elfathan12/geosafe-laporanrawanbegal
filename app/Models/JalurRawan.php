<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JalurRawan extends Model
{

    protected $fillable = ['nama_jalan', 'tingkat_kerawanan', 'keterangan', 'geojson', 'status'];
}