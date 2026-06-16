<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel audit trail terpusat (Req 10 / Task 10).
 * Mencatat semua perubahan pada entitas penting secara immutable.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('t_audit_log')) {
            Schema::create('t_audit_log', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('user_type', 100)->nullable(); // guard type (User/UserExternal)
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('aksi', 30); // created|updated|deleted|akses_ditolak
                $table->string('auditable_type', 150); // model class
                $table->unsignedBigInteger('auditable_id');
                $table->json('perubahan_json')->nullable(); // {old:{...}, new:{...}}
                $table->string('ip', 45)->nullable();
                $table->string('user_agent', 500)->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->index(['auditable_type', 'auditable_id'], 'idx_audit_entity');
                $table->index('user_id', 'idx_audit_user');
                $table->index('created_at', 'idx_audit_time');
                $table->index('aksi', 'idx_audit_aksi');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('t_audit_log');
    }
};
