<?php

namespace App\Traits;

use App\Observers\AuditObserver;

/**
 * Trait Auditable — dipasang pada model yang memerlukan audit trail (Req 10).
 *
 * Model yang menggunakan trait ini otomatis mencatat:
 * - created: data baru
 * - updated: diff field yang berubah (kecuali timestamps)
 * - deleted: data yang dihapus
 */
trait Auditable
{
    public static function bootAuditable(): void
    {
        static::observe(AuditObserver::class);
    }
}
