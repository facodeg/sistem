<?php

namespace App\Models\Retribusi;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BeritaAcaraSurvey extends Model
{
    use HasFactory;

    protected $table = 't_berita_acara_survey';

    protected $fillable = [
        'nomor_bas',
        'permohonan_type',
        'permohonan_id',
        'tanggal_survey',
        'surveyor_user_id',
        'lokasi_survey',
        'latitude',
        'longitude',
        'hasil_survey',
        'rekomendasi',
        'keputusan',
        'parameter_teknis_json',
        'foto_path',
        'file_pdf_path',
        'created_by',
    ];

    protected $casts = [
        'tanggal_survey' => 'date',
        'parameter_teknis_json' => 'array',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function permohonan()
    {
        return $this->morphTo('permohonan', 'permohonan_type', 'permohonan_id');
    }

    public function surveyor()
    {
        return $this->belongsTo(User::class, 'surveyor_user_id');
    }
}
