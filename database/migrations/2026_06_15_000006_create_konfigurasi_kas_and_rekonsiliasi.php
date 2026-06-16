<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Konfigurasi rekening kas/PAD (Req 8.1) & kolom rekonsiliasi pembayaran (Req 8.2).
 * Idempoten.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('m_konfigurasi_kas')) {
            Schema::create('m_konfigurasi_kas', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('unit_id')->nullable();      // null = global
                $table->string('layanan', 20)->nullable();             // sewa|uji|null(semua)
                $table->string('kode_rekening_pad', 50)->nullable();
                $table->string('nomor_rekening_kas', 50)->nullable();
                $table->string('bank_kas', 100)->nullable();
                $table->boolean('is_aktif')->default(true);
                $table->timestamps();

                $table->index(['layanan', 'unit_id', 'is_aktif'], 'idx_kas_lookup');
            });
        }

        foreach (['t_sewa_pembayaran', 't_uji_pembayaran'] as $tabel) {
            if (Schema::hasTable($tabel) && !Schema::hasColumn($tabel, 'status_rekonsiliasi')) {
                Schema::table($tabel, function (Blueprint $table) {
                    $table->enum('status_rekonsiliasi', ['belum', 'proses', 'selesai'])
                        ->default('belum')->after('dicocokkan_pada');
                    $table->text('catatan_rekonsiliasi')->nullable()->after('status_rekonsiliasi');
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['t_sewa_pembayaran', 't_uji_pembayaran'] as $tabel) {
            if (Schema::hasColumn($tabel, 'status_rekonsiliasi')) {
                Schema::table($tabel, function (Blueprint $table) {
                    $table->dropColumn(['status_rekonsiliasi', 'catatan_rekonsiliasi']);
                });
            }
        }
        Schema::dropIfExists('m_konfigurasi_kas');
    }
};
