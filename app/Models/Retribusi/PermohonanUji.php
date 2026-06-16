<?php

namespace App\Models\Retribusi;

use App\Models\Data\DataUnit;
use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PermohonanUji extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 't_permohonan_uji';

    protected $fillable = [
        'nomor_registrasi',
        'pemohon_user_id',
        'pemohon_nama',
        'pemohon_identitas_tipe',
        'pemohon_identitas_nomor',
        'pemohon_alamat',
        'pemohon_kontak',
        'pemohon_email',
        'unit_id',
        'nama_proyek',
        'lokasi_proyek',
        'deskripsi_material',
        'tanggal_penerimaan_sampel',
        'front_office_user_id',
        'status',
        'tanggal_pengajuan',
        'catatan_penolakan',
        'catatan',
        'estimasi_biaya_json',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tanggal_penerimaan_sampel' => 'date',
        'tanggal_pengajuan' => 'datetime',
        'estimasi_biaya_json' => 'array',
    ];

    public function unit()
    {
        return $this->belongsTo(DataUnit::class, 'unit_id');
    }

    public function items()
    {
        return $this->hasMany(PermohonanUjiItem::class, 'permohonan_id');
    }

    public function skrd()
    {
        return $this->hasOne(UjiSkrd::class, 'permohonan_id');
    }

    public function sertifikat()
    {
        return $this->hasMany(SertifikatUji::class, 'permohonan_id');
    }

    public function frontOffice()
    {
        return $this->belongsTo(User::class, 'front_office_user_id');
    }

    public function beritaAcaraSurvey()
    {
        return $this->morphOne(BeritaAcaraSurvey::class, 'permohonan', 'permohonan_type', 'permohonan_id');
    }
}
