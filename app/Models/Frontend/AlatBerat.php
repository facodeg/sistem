<?php

namespace App\Models\Frontend;

use Illuminate\Database\Eloquent\Model;

class AlatBerat extends Model
{
    protected $table = 'm_alat_berat';

    protected $fillable = [
        'kode_alat',
        'nama',
        'jenis',
        'kapasitas',
        'merek',
        'tahun_buat',
        'nomor_polisi',
        'kondisi',
        'status',
        'tarif_per_jam',
        'tarif_per_hari',
        'tarif_mobilisasi_per_km',
        'unit_id',
        'foto_path',
        'keterangan',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tahun_buat' => 'integer',
        'tarif_per_jam' => 'integer',
        'tarif_per_hari' => 'integer',
        'tarif_mobilisasi_per_km' => 'integer',
    ];
}
