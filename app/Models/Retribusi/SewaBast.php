<?php

namespace App\Models\Retribusi;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SewaBast extends Model
{
    use HasFactory;

    protected $table = 't_sewa_bast';

    protected $fillable = [
        'nomor_bast',
        'permohonan_id',
        'alat_berat_id',
        'operator_user_id',
        'jenis',
        'tanggal_serah',
        'kondisi_serah_json',
        'lokasi_serah',
        'latitude',
        'longitude',
        'penerima_nama',
        'penerima_kontak',
        'tanda_tangan_operator_path',
        'tanda_tangan_pemohon_path',
        'file_pdf_path',
        'catatan',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tanggal_serah' => 'datetime',
        'kondisi_serah_json' => 'array',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function permohonan()
    {
        return $this->belongsTo(PermohonanSewa::class, 'permohonan_id');
    }

    public function alat()
    {
        return $this->belongsTo(AlatBerat::class, 'alat_berat_id');
    }

    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_user_id');
    }
}
