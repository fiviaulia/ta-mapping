<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoLokasi extends Model
{
    protected $table = 'fo_lokasis';

    protected $fillable = [
        'nama_lokasi',
        'deskripsi',
        'latitude',
        'longitude',
    ];
}
