<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Master tarif retribusi berversi (Req 1).
 * Menyimpan tarif resmi berbasis Perda dengan masa berlaku & status aktif,
 * sehingga estimasi biaya dan SKRD selalu memakai tarif yang sah dan tertelusur.
 *
 * Idempoten: tabel hanya dibuat bila belum ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('m_tarif_alat')) {
            Schema::create('m_tarif_alat', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('alat_berat_id');
                $table->unsignedBigInteger('tarif_per_jam')->default(0);
                $table->unsignedBigInteger('tarif_per_hari')->default(0);
                $table->unsignedBigInteger('tarif_mobilisasi_per_km')->default(0);
                $table->string('dasar_hukum', 255)->nullable();
                $table->string('nomor_perda', 120)->nullable();
                $table->date('berlaku_mulai');
                $table->date('berlaku_sampai')->nullable();
                $table->boolean('is_aktif')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();

                $table->index(['alat_berat_id', 'is_aktif', 'berlaku_mulai'], 'idx_tarif_alat_berlaku');
            });
        }

        if (!Schema::hasTable('m_tarif_uji')) {
            Schema::create('m_tarif_uji', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('jenis_uji_id');
                $table->unsignedBigInteger('tarif_satuan')->default(0);
                $table->string('dasar_hukum', 255)->nullable();
                $table->string('nomor_perda', 120)->nullable();
                $table->date('berlaku_mulai');
                $table->date('berlaku_sampai')->nullable();
                $table->boolean('is_aktif')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();

                $table->index(['jenis_uji_id', 'is_aktif', 'berlaku_mulai'], 'idx_tarif_uji_berlaku');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('m_tarif_uji');
        Schema::dropIfExists('m_tarif_alat');
    }
};
