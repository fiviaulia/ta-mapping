<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoOdp extends Model
{
    // Explicit table name (optional)
    protected $table = 'fo_odps';

    // Mass‐assignable fields
    protected $fillable = [
        'lokasi_id',
        'kabel_odc_id',
        'nama_odp',
        'tipe_splitter',
    ];

    /**
     * Relation back to FoLokasi.
     */
    public function lokasi()
    {
        return $this->belongsTo(FoLokasi::class, 'lokasi_id');
    }

    /**
     * Relation back to FoKabelOdc.
     */
    public function kabelOdc()
    {
        return $this->belongsTo(FoKabelOdc::class, 'kabel_odc_id');
    }
}
