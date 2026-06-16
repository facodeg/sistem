<?php

namespace App\Models\Retribusi;

use App\Models\Auth\UserExternal;
use Illuminate\Database\Eloquent\Model;

/**
 * Notifikasi in-app untuk pemohon (Req 3.3).
 */
class NotifikasiPemohon extends Model
{
    public $timestamps = false;

    protected $table = 't_notifikasi_pemohon';

    protected $fillable = [
        'pemohon_user_id',
        'judul',
        'pesan',
        'tipe',
        'ref_type',
        'ref_id',
        'dibaca_pada',
        'created_at',
    ];

    protected $casts = [
        'dibaca_pada' => 'datetime',
        'created_at' => 'datetime',
    ];

    public function pemohon()
    {
        return $this->belongsTo(UserExternal::class, 'pemohon_user_id');
    }

    public function referensi()
    {
        return $this->morphTo('ref', 'ref_type', 'ref_id');
    }

    public function tandaiDibaca(): self
    {
        if (!$this->dibaca_pada) {
            $this->update(['dibaca_pada' => now()]);
        }
        return $this;
    }

    /**
     * Scope: notifikasi belum dibaca.
     */
    public function scopeBelumDibaca($query)
    {
        return $query->whereNull('dibaca_pada');
    }
}
