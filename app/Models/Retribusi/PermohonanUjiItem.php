<?php

namespace App\Models\Retribusi;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermohonanUjiItem extends Model
{
    use HasFactory;

    protected $table = 't_permohonan_uji_item';

    protected $fillable = [
        'permohonan_id',
        'jenis_uji_id',
        'jumlah_sampel',
        'tarif_satuan_snapshot',
        'deskripsi_sampel',
    ];

    protected $casts = [
        'jumlah_sampel' => 'integer',
        'tarif_satuan_snapshot' => 'integer',
    ];

    public function permohonan()
    {
        return $this->belongsTo(PermohonanUji::class, 'permohonan_id');
    }

    public function jenisUji()
    {
        return $this->belongsTo(JenisUji::class, 'jenis_uji_id');
    }
}
