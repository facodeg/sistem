<?php

namespace App\Models\Retribusi;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Kuota harian pengujian laboratorium per jenis uji / unit (Req 6).
 */
class KapasitasLab extends Model
{
    use HasFactory;

    protected $table = 'm_kapasitas_lab';

    protected $fillable = [
        'jenis_uji_id',
        'unit_id',
        'kuota_harian',
        'berlaku_mulai',
        'berlaku_sampai',
        'is_aktif',
    ];

    protected $casts = [
        'kuota_harian' => 'integer',
        'berlaku_mulai' => 'date',
        'berlaku_sampai' => 'date',
        'is_aktif' => 'boolean',
    ];

    public function jenisUji()
    {
        return $this->belongsTo(JenisUji::class, 'jenis_uji_id');
    }
}
