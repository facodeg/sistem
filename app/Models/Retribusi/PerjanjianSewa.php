<?php

namespace App\Models\Retribusi;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerjanjianSewa extends Model
{
    use HasFactory;

    protected $table = 't_perjanjian_sewa';

    protected $fillable = [
        'nomor_perjanjian', 'permohonan_id', 'tanggal_terbit', 'dibuat_oleh_user_id',
        'pihak_pertama_nama', 'pihak_pertama_jabatan',
        'pihak_kedua_nama', 'pihak_kedua_jabatan',
        'objek_perjanjian', 'hak_kewajiban_upt', 'hak_kewajiban_pemohon',
        'ketentuan_denda', 'ketentuan_lain', 'lampiran_json',
        'nilai_kontrak', 'status', 'ditandatangani_pada', 'ditandatangani_oleh_user_id',
        'tanda_tangan_upt_path', 'tanda_tangan_pemohon_path',
        'file_pdf_path', 'catatan',
        'created_by', 'updated_by',
    ];

    protected $casts = [
        'tanggal_terbit' => 'date',
        'ditandatangani_pada' => 'datetime',
        'lampiran_json' => 'array',
        'nilai_kontrak' => 'integer',
    ];

    public function permohonan()
    {
        return $this->belongsTo(PermohonanSewa::class, 'permohonan_id');
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_user_id');
    }

    public function penandatangan()
    {
        return $this->belongsTo(User::class, 'ditandatangani_oleh_user_id');
    }
}
