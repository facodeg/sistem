<?php

namespace App\Models\Retribusi;

use App\Models\Data\DataUnit;
use App\Models\Auth\User;
use App\Models\Auth\UserExternal;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PermohonanSewa extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $table = 't_permohonan_sewa';

    protected $fillable = [
        'nomor_registrasi',
        'pemohon_user_id',
        'pemohon_nama',
        'pemohon_identitas_tipe',
        'pemohon_identitas_nomor',
        'pemohon_alamat',
        'pemohon_kontak',
        'pemohon_email',
        'alat_berat_id',
        'unit_id',
        'lokasi_pakai',
        'tanggal_mulai',
        'tanggal_selesai',
        'estimasi_jam_operasional',
        'jarak_mobilisasi_km',
        'deskripsi_pekerjaan',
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
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'tanggal_pengajuan' => 'datetime',
        'estimasi_jam_operasional' => 'float',
        'jarak_mobilisasi_km' => 'float',
        'estimasi_biaya_json' => 'array',
    ];

    public function alat()
    {
        return $this->belongsTo(AlatBerat::class, 'alat_berat_id');
    }

    public function unit()
    {
        return $this->belongsTo(DataUnit::class, 'unit_id');
    }

    public function pemohon()
    {
        return $this->belongsTo(UserExternal::class, 'pemohon_user_id');
    }

    public function frontOffice()
    {
        return $this->belongsTo(User::class, 'front_office_user_id');
    }

    public function skrd()
    {
        return $this->hasOne(SewaSkrd::class, 'permohonan_id');
    }

    public function bast()
    {
        return $this->hasMany(SewaBast::class, 'permohonan_id');
    }

    public function beritaAcaraSurvey()
    {
        return $this->morphOne(BeritaAcaraSurvey::class, 'permohonan', 'permohonan_type', 'permohonan_id');
    }

    public function perjanjian()
    {
        return $this->hasOne(PerjanjianSewa::class, 'permohonan_id');
    }

    /**
     * Status yang menganggap alat sedang "occupied" (belum selesai / belum dibatalkan).
     */
    public const STATUS_OCCUPYING = [
        'Diajukan', 'Disurvey', 'SKRD_Terbit', 'Diverifikasi', 'Disetujui_PA', 'Dibayar',
    ];

    /**
     * Cari permohonan lain yang bentrok untuk alat yang sama.
     * Overlap rule: existing.mulai <= new.selesai AND existing.selesai >= new.mulai.
     *
     * @param  int         $alatId
     * @param  string|\Carbon\Carbon  $mulai  tanggal mulai kandidat
     * @param  string|\Carbon\Carbon  $selesai  tanggal selesai kandidat
     * @param  int|null    $excludeId  permohonan id yang dikecualikan (untuk edit)
     * @return \Illuminate\Support\Collection<PermohonanSewa>
     */
    public static function checkConflict(int $alatId, $mulai, $selesai, ?int $excludeId = null)
    {
        $mulai = \Carbon\Carbon::parse($mulai)->toDateString();
        $selesai = \Carbon\Carbon::parse($selesai)->toDateString();

        $q = self::where('alat_berat_id', $alatId)
            ->whereIn('status', self::STATUS_OCCUPYING)
            ->whereDate('tanggal_mulai', '<=', $selesai)
            ->whereDate('tanggal_selesai', '>=', $mulai);

        if ($excludeId) {
            $q->where('id', '!=', $excludeId);
        }

        return $q->get();
    }
}
