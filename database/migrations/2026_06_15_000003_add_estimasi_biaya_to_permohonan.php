<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tambah kolom snapshot estimasi biaya pada permohonan (Req 2.5).
 * Idempoten: kolom hanya ditambah bila belum ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('t_permohonan_sewa') && !Schema::hasColumn('t_permohonan_sewa', 'estimasi_biaya_json')) {
            Schema::table('t_permohonan_sewa', function (Blueprint $table) {
                $table->json('estimasi_biaya_json')->nullable()->after('deskripsi_pekerjaan');
            });
        }

        if (Schema::hasTable('t_permohonan_uji') && !Schema::hasColumn('t_permohonan_uji', 'estimasi_biaya_json')) {
            Schema::table('t_permohonan_uji', function (Blueprint $table) {
                $table->json('estimasi_biaya_json')->nullable()->after('deskripsi_material');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('t_permohonan_sewa', 'estimasi_biaya_json')) {
            Schema::table('t_permohonan_sewa', fn (Blueprint $t) => $t->dropColumn('estimasi_biaya_json'));
        }
        if (Schema::hasColumn('t_permohonan_uji', 'estimasi_biaya_json')) {
            Schema::table('t_permohonan_uji', fn (Blueprint $t) => $t->dropColumn('estimasi_biaya_json'));
        }
    }
};
