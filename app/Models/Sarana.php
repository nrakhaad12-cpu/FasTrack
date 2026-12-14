<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sarana extends Model
{
    protected $table = 'saranas';

    protected $fillable = [
        'gambar',
        'nama_sarana',
        'jenis',
        'kondisi',
        'lokasi',
    ];
}
