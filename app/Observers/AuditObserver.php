<?php

namespace App\Observers;

use App\Models\Retribusi\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

/**
 * Observer audit trail (Req 10).
 * Mencatat created/updated/deleted pada entitas penting.
 * Hanya menyimpan diff field yang berubah (mengecualikan timestamps).
 */
class AuditObserver
{
    /** Kolom yang dikecualikan dari tracking. */
    private const EXCLUDED_COLUMNS = [
        'created_at', 'updated_at', 'deleted_at', 'remember_token',
    ];

    public function created(Model $model): void
    {
        $this->log($model, 'created', null, $this->filterAttributes($model->getAttributes()));
    }

    public function updated(Model $model): void
    {
        $dirty = $model->getDirty();
        $filteredDirty = $this->filterFields($dirty);

        if (empty($filteredDirty)) {
            return; // Hanya timestamps berubah, skip
        }

        $original = [];
        foreach (array_keys($filteredDirty) as $key) {
            $original[$key] = $model->getOriginal($key);
        }

        $this->log($model, 'updated', $original, $filteredDirty);
    }

    public function deleted(Model $model): void
    {
        $this->log($model, 'deleted', $this->filterAttributes($model->getAttributes()), null);
    }

    /**
     * Catat percobaan akses tidak sah (dipanggil dari middleware).
     */
    public static function catatAksesDitolak(string $auditableType, ?int $auditableId = null, ?string $keterangan = null): void
    {
        AuditLog::create([
            'user_type' => Auth::check() ? get_class(Auth::user()) : null,
            'user_id' => Auth::id(),
            'aksi' => 'akses_ditolak',
            'auditable_type' => $auditableType,
            'auditable_id' => $auditableId ?? 0,
            'perubahan_json' => $keterangan ? ['keterangan' => $keterangan] : null,
            'ip' => Request::ip(),
            'user_agent' => substr(Request::userAgent() ?? '', 0, 500),
            'created_at' => now(),
        ]);
    }

    private function log(Model $model, string $aksi, ?array $old, ?array $new): void
    {
        $perubahan = null;
        if ($old !== null || $new !== null) {
            $perubahan = array_filter(['old' => $old, 'new' => $new]);
        }

        AuditLog::create([
            'user_type' => Auth::check() ? get_class(Auth::user()) : null,
            'user_id' => Auth::id(),
            'aksi' => $aksi,
            'auditable_type' => get_class($model),
            'auditable_id' => $model->getKey() ?? 0,
            'perubahan_json' => $perubahan,
            'ip' => Request::ip(),
            'user_agent' => substr(Request::userAgent() ?? '', 0, 500),
            'created_at' => now(),
        ]);
    }

    private function filterFields(array $fields): array
    {
        return array_diff_key($fields, array_flip(self::EXCLUDED_COLUMNS));
    }

    private function filterAttributes(array $attributes): array
    {
        return array_diff_key($attributes, array_flip(self::EXCLUDED_COLUMNS));
    }
}
