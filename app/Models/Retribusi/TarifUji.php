<?php

namespace App\Models\Retribusi;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Versi tarif resmi untuk jenis uji laboratorium (berbasis Perda + masa berlaku).
 */
class TarifUji extends Model
{
    use HasFactory;

    protected $table = 'm_tarif_uji';

    protected $fillable = [
        'jenis_uji_id',
        'tarif_satuan',
        'dasar_hukum',
        'nomor_perda',
        'berlaku_mulai',
        'berlaku_sampai',
        'is_aktif',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tarif_satuan' => 'integer',
        'berlaku_mulai' => 'date',
        'berlaku_sampai' => 'date',
        'is_aktif' => 'boolean',
    ];

    public function jenisUji()
    {
        return $this->belongsTo(JenisUji::class, 'jenis_uji_id');
    }
}
