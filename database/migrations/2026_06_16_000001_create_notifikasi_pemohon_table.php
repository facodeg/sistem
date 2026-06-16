<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel notifikasi pemohon (Req 3.3 / Task 9).
 * Menyimpan notifikasi in-app ke pemohon saat status berubah.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('t_notifikasi_pemohon')) {
            Schema::create('t_notifikasi_pemohon', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('pemohon_user_id');
                $table->string('judul', 200);
                $table->text('pesan');
                $table->string('tipe', 50)->default('info'); // info|status_berubah|dokumen_terbit|pembayaran
                $table->string('ref_type', 100)->nullable(); // morph type
                $table->unsignedBigInteger('ref_id')->nullable(); // morph id
                $table->timestamp('dibaca_pada')->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->index('pemohon_user_id');
                $table->index(['ref_type', 'ref_id']);
                $table->index('dibaca_pada');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('t_notifikasi_pemohon');
    }
};
