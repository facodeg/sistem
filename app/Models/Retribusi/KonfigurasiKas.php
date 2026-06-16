<?php

namespace App\Models\Retribusi;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Konfigurasi rekening kas daerah & kode rekening PAD (Req 8.1).
 */
class KonfigurasiKas extends Model
{
    use HasFactory;

    protected $table = 'm_konfigurasi_kas';

    protected $fillable = [
        'unit_id',
        'layanan',
        'kode_rekening_pad',
        'nomor_rekening_kas',
        'bank_kas',
        'is_aktif',
    ];

    protected $casts = [
        'is_aktif' => 'boolean',
    ];

    /**
     * Resolusi konfigurasi kas paling sesuai untuk layanan/unit tertentu.
     * Prioritas: cocok layanan+unit > cocok layanan > global.
     */
    public static function resolusi(?string $layanan = null, ?int $unitId = null): ?self
    {
        $q = static::where('is_aktif', true);

        // skor preferensi sederhana
        $cocok = (clone $q)->where('layanan', $layanan)->where('unit_id', $unitId)->first()
            ?? (clone $q)->where('layanan', $layanan)->whereNull('unit_id')->first()
            ?? (clone $q)->whereNull('layanan')->whereNull('unit_id')->first()
            ?? (clone $q)->first();

        return $cocok;
    }
}
