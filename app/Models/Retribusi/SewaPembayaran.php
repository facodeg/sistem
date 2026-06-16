<?php

namespace App\Models\Retribusi;

use App\Models\Auth\User;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SewaPembayaran extends Model
{
    use HasFactory, Auditable;

    protected $table = 't_sewa_pembayaran';

    protected $fillable = [
        'skrd_id',
        'kanal',
        'nomor_referensi',
        'tanggal_bayar',
        'jumlah_bayar',
        'bukti_bayar_path',
        'status',
        'dicatat_oleh_user_id',
        'rekonsiliator_user_id',
        'dicocokkan_pada',
        'status_rekonsiliasi',
        'catatan_rekonsiliasi',
        'catatan',
    ];

    protected $casts = [
        'tanggal_bayar' => 'datetime',
        'dicocokkan_pada' => 'datetime',
        'jumlah_bayar' => 'integer',
    ];

    public function skrd()
    {
        return $this->belongsTo(SewaSkrd::class, 'skrd_id');
    }

    public function pencatat()
    {
        return $this->belongsTo(User::class, 'dicatat_oleh_user_id');
    }

    public function rekonsiliator()
    {
        return $this->belongsTo(User::class, 'rekonsiliator_user_id');
    }

    public function tbp()
    {
        return $this->morphOne(Tbp::class, 'pembayaran', 'pembayaran_type', 'pembayaran_id');
    }
}
