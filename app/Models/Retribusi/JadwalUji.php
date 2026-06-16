<?php

namespace App\Models\Retribusi;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Alokasi jadwal pengujian laboratorium (Req 6).
 */
class JadwalUji extends Model
{
    use HasFactory;

    protected $table = 't_jadwal_uji';

    /** Status yang dianggap memakai kuota. */
    public const STATUS_AKTIF = ['terjadwal', 'proses'];

    protected $fillable = [
        'permohonan_uji_id',
        'jenis_uji_id',
        'tanggal_uji',
        'jumlah_sampel',
        'prioritas',
        'status',
        'created_by',
    ];

    protected $casts = [
        'tanggal_uji' => 'date',
        'jumlah_sampel' => 'integer',
        'prioritas' => 'integer',
    ];

    public function permohonan()
    {
        return $this->belongsTo(PermohonanUji::class, 'permohonan_uji_id');
    }

    public function jenisUji()
    {
        return $this->belongsTo(JenisUji::class, 'jenis_uji_id');
    }
}
