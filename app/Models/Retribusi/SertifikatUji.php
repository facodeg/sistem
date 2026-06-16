<?php

namespace App\Models\Retribusi;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SertifikatUji extends Model
{
    use HasFactory;

    protected $table = 't_sertifikat_uji';

    protected $fillable = [
        'nomor_sertifikat',
        'permohonan_id',
        'versi',
        'direvisi_dari_id',
        'diterbitkan_oleh_user_id',
        'tanggal_terbit',
        'hasil_uji_json',
        'kesimpulan',
        'file_pdf_path',
        'status',
        'diunduh_pada',
        'diunduh_oleh_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tanggal_terbit' => 'date',
        'hasil_uji_json' => 'array',
        'versi' => 'integer',
        'diunduh_pada' => 'datetime',
    ];

    public function permohonan()
    {
        return $this->belongsTo(PermohonanUji::class, 'permohonan_id');
    }

    public function revisiDari()
    {
        return $this->belongsTo(SertifikatUji::class, 'direvisi_dari_id');
    }

    public function penerbit()
    {
        return $this->belongsTo(User::class, 'diterbitkan_oleh_user_id');
    }
}
