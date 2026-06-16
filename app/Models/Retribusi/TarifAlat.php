<?php

namespace App\Models\Retribusi;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Versi tarif resmi untuk alat berat (berbasis Perda + masa berlaku).
 */
class TarifAlat extends Model
{
    use HasFactory, Auditable;

    protected $table = 'm_tarif_alat';

    protected $fillable = [
        'alat_berat_id',
        'tarif_per_jam',
        'tarif_per_hari',
        'tarif_mobilisasi_per_km',
        'dasar_hukum',
        'nomor_perda',
        'berlaku_mulai',
        'berlaku_sampai',
        'is_aktif',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tarif_per_jam' => 'integer',
        'tarif_per_hari' => 'integer',
        'tarif_mobilisasi_per_km' => 'integer',
        'berlaku_mulai' => 'date',
        'berlaku_sampai' => 'date',
        'is_aktif' => 'boolean',
    ];

    public function alat()
    {
        return $this->belongsTo(AlatBerat::class, 'alat_berat_id');
    }
}
