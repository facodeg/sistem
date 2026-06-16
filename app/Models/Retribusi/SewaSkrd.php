<?php

namespace App\Models\Retribusi;

use App\Models\Auth\User;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SewaSkrd extends Model
{
    use HasFactory, Auditable;

    protected $table = 't_sewa_skrd';

    protected $fillable = [
        'nomor_skrd',
        'permohonan_id',
        'tanggal_terbit',
        'tanggal_jatuh_tempo',
        'subtotal_sewa',
        'biaya_mobilisasi',
        'biaya_tambahan',
        'biaya_tambahan_items_json',
        'total_rupiah',
        'rincian_json',
        'tarif_versi_ref_json',
        'status_skrd',
        'diterbitkan_oleh_user_id',
        'file_pdf_path',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tanggal_terbit' => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'subtotal_sewa' => 'integer',
        'biaya_mobilisasi' => 'integer',
        'biaya_tambahan' => 'integer',
        'biaya_tambahan_items_json' => 'array',
        'total_rupiah' => 'integer',
        'rincian_json' => 'array',
        'tarif_versi_ref_json' => 'array',
    ];

    public function permohonan()
    {
        return $this->belongsTo(PermohonanSewa::class, 'permohonan_id');
    }

    public function pembayaran()
    {
        return $this->hasMany(SewaPembayaran::class, 'skrd_id');
    }

    public function penerbit()
    {
        return $this->belongsTo(User::class, 'diterbitkan_oleh_user_id');
    }

    public function verifikasi()
    {
        return $this->morphMany(SkrdVerifikasi::class, 'skrd', 'skrd_type', 'skrd_id');
    }

    public function verifikasiOleh(string $peran): ?SkrdVerifikasi
    {
        return $this->verifikasi->firstWhere('peran', $peran);
    }

    public function sts()
    {
        return $this->morphOne(Sts::class, 'skrd', 'skrd_type', 'skrd_id');
    }
}
