<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tambah snapshot referensi versi tarif pada SKRD (Req 1.3).
 * Idempoten: kolom hanya ditambah bila belum ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('t_sewa_skrd') && !Schema::hasColumn('t_sewa_skrd', 'tarif_versi_ref_json')) {
            Schema::table('t_sewa_skrd', function (Blueprint $table) {
                $table->json('tarif_versi_ref_json')->nullable()->after('rincian_json');
            });
        }

        if (Schema::hasTable('t_uji_skrd') && !Schema::hasColumn('t_uji_skrd', 'tarif_versi_ref_json')) {
            Schema::table('t_uji_skrd', function (Blueprint $table) {
                $table->json('tarif_versi_ref_json')->nullable()->after('rincian_json');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('t_sewa_skrd', 'tarif_versi_ref_json')) {
            Schema::table('t_sewa_skrd', fn (Blueprint $t) => $t->dropColumn('tarif_versi_ref_json'));
        }
        if (Schema::hasColumn('t_uji_skrd', 'tarif_versi_ref_json')) {
            Schema::table('t_uji_skrd', fn (Blueprint $t) => $t->dropColumn('tarif_versi_ref_json'));
        }
    }
};
