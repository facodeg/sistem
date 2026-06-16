<?php

namespace App\Models\Retribusi;

use App\Models\Data\DataUnit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AlatBerat extends Model
{
    use HasFactory, SoftDeletes;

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
        'tarif_per_jam' => 'integer',
        'tarif_per_hari' => 'integer',
        'tarif_mobilisasi_per_km' => 'integer',
        'tahun_buat' => 'integer',
    ];

    public function unit()
    {
        return $this->belongsTo(DataUnit::class, 'unit_id');
    }

    public function permohonans()
    {
        return $this->hasMany(PermohonanSewa::class, 'alat_berat_id');
    }
}
