<?php

namespace App\Models\Retribusi;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Audit Log — entri immutable (Req 10).
 * Tidak menyediakan route edit/delete untuk pengguna umum.
 */
class AuditLog extends Model
{
    public $timestamps = false;

    protected $table = 't_audit_log';

    protected $fillable = [
        'user_type',
        'user_id',
        'aksi',
        'auditable_type',
        'auditable_id',
        'perubahan_json',
        'ip',
        'user_agent',
        'created_at',
    ];

    protected $casts = [
        'perubahan_json' => 'array',
        'created_at' => 'datetime',
    ];

    public function auditable()
    {
        return $this->morphTo('auditable', 'auditable_type', 'auditable_id');
    }

    /**
     * Scope: filter berdasarkan entitas.
     */
    public function scopeUntukEntitas($query, string $type, int $id)
    {
        return $query->where('auditable_type', $type)->where('auditable_id', $id);
    }

    /**
     * Scope: filter berdasarkan aktor.
     */
    public function scopeOlehUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope: filter berdasarkan rentang waktu.
     */
    public function scopePeriode($query, $dari, $sampai)
    {
        return $query->whereBetween('created_at', [$dari, $sampai]);
    }

    /**
     * Scope: filter berdasarkan jenis aksi.
     */
    public function scopeAksi($query, string $aksi)
    {
        return $query->where('aksi', $aksi);
    }
}
