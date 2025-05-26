<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoClientFtth extends Model
{
    protected $table = 'fo_client_ftths';

    protected $fillable = [
        'lokasi_id',
        'kabel_odp_id',
        'nama_client',
        'alamat',
    ];

    public function lokasi()
    {
        return $this->belongsTo(FoLokasi::class, 'lokasi_id');
    }

    public function kabelOdp()
    {
        return $this->belongsTo(FoKabelOdp::class, 'kabel_odp_id');
    }
}
