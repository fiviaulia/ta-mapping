<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\FoLokasi;

class FoOdc extends Model
{
    protected $table = 'fo_odcs';

    protected $fillable = [
        'lokasi_id',
        'nama_odc',
        'tipe_splitter',
    ];

    public function lokasi()
    {
        return $this->belongsTo(FoLokasi::class, 'lokasi_id');
    }
}
