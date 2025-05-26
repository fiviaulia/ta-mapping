<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoKabelOdc extends Model
{
    // Explicit table name (optional)
    protected $table = 'fo_kabel_odcs';

    // Mass‐assignable fields
    protected $fillable = [
        'odc_id',
        'nama_kabel_odc',
        'tipe_kabel',
        'panjang_kabel',
        'jumlah_tube',
        'jumlah_core',
    ];

    /**
     * Relation back to FoOdc.
     */
    public function odc()
    {
        return $this->belongsTo(FoOdc::class, 'odc_id');
    }
}
