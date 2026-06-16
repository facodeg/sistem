<?php

namespace App\Models\Frontend;

use Illuminate\Database\Eloquent\Model;

class JenisUji extends Model
{
    protected $table = 'm_jenis_uji';

    protected $fillable = [
        'kode_uji',
        'nama_uji',
        'kategori',
        'metode_standar',
        'satuan',
        'tarif_satuan',
        'deskripsi',
        'unit_id',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tarif_satuan' => 'integer',
        'is_active' => 'boolean',
    ];
}
