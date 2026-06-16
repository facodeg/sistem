<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Penjadwalan & kapasitas laboratorium (Req 6).
 * - m_kapasitas_lab: kuota harian per jenis uji / unit.
 * - t_jadwal_uji   : alokasi pengujian pada tanggal tertentu + prioritas.
 * Idempoten: tabel hanya dibuat bila belum ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('m_kapasitas_lab')) {
            Schema::create('m_kapasitas_lab', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('jenis_uji_id')->nullable(); // null = berlaku umum
                $table->unsignedBigInteger('unit_id')->nullable();
                $table->unsignedInteger('kuota_harian')->default(0);
                $table->date('berlaku_mulai')->nullable();
                $table->date('berlaku_sampai')->nullable();
                $table->boolean('is_aktif')->default(true);
                $table->timestamps();

                $table->index(['jenis_uji_id', 'is_aktif'], 'idx_kap_lab_jenis');
            });
        }

        if (!Schema::hasTable('t_jadwal_uji')) {
            Schema::create('t_jadwal_uji', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('permohonan_uji_id');
                $table->unsignedBigInteger('jenis_uji_id');
                $table->date('tanggal_uji');
                $table->unsignedInteger('jumlah_sampel')->default(1);
                $table->unsignedInteger('prioritas')->default(5); // 1=tertinggi
                $table->enum('status', ['terjadwal', 'proses', 'selesai', 'batal'])->default('terjadwal');
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();

                $table->index(['jenis_uji_id', 'tanggal_uji'], 'idx_jadwal_uji_kuota');
                $table->index(['permohonan_uji_id'], 'idx_jadwal_uji_pmh');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('t_jadwal_uji');
        Schema::dropIfExists('m_kapasitas_lab');
    }
};
