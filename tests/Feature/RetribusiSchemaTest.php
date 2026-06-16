<?php

namespace Tests\Feature;

use App\Models\Component\Role;
use App\Models\Data\DataUnit;
use App\Models\Retribusi\AlatBerat;
use App\Models\Retribusi\JenisUji;
use Database\Seeders\RetribusiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\Concerns\SkipsOnProductionDatabase;
use Tests\TestCase;

/**
 * Menguji migrasi fondasi & seeder retribusi menghasilkan skema dan data awal.
 *
 * GUARD KEAMANAN: lihat trait SkipsOnProductionDatabase — test ini hanya berjalan
 * pada basis data uji terisolasi (otomatis skip bila mengarah ke produksi).
 */
class RetribusiSchemaTest extends TestCase
{
    use RefreshDatabase;
    use SkipsOnProductionDatabase;

    /** @test */
    public function migrasi_membuat_tabel_inti_retribusi(): void
    {
        $tabel = [
            'm_alat_berat', 'm_jenis_uji',
            't_permohonan_sewa', 't_permohonan_uji', 't_permohonan_uji_item',
            't_sewa_skrd', 't_uji_skrd', 't_skrd_verifikasi',
            't_sewa_pembayaran', 't_uji_pembayaran', 't_sts', 't_tbp',
            't_berita_acara_survey', 't_sewa_bast', 't_perjanjian_sewa', 't_sertifikat_uji',
            't_nota_dinas_transfer',
        ];

        foreach ($tabel as $t) {
            $this->assertTrue(Schema::hasTable($t), "Tabel $t seharusnya ada setelah migrasi.");
        }

        // Kolom kunci sesuai model
        $this->assertTrue(Schema::hasColumn('m_alat_berat', 'tarif_per_hari'));
        $this->assertTrue(Schema::hasColumn('t_sewa_skrd', 'total_rupiah'));
        $this->assertTrue(Schema::hasColumn('t_permohonan_sewa', 'nomor_registrasi'));

        // Tabel master tarif berversi (Req 1)
        $this->assertTrue(Schema::hasTable('m_tarif_alat'));
        $this->assertTrue(Schema::hasTable('m_tarif_uji'));
    }

    /** @test */
    public function seeder_mengisi_peran_unit_dan_contoh_data(): void
    {
        $this->seed(RetribusiSeeder::class);

        foreach (['admin', 'front_office', 'surveyor', 'kepala_upt', 'ppk_skpd', 'pa', 'bendahara'] as $peran) {
            $this->assertDatabaseHas('m_roles', ['name' => $peran]);
        }

        $this->assertGreaterThanOrEqual(2, DataUnit::count());
        $this->assertGreaterThanOrEqual(3, AlatBerat::count());
        $this->assertGreaterThanOrEqual(4, JenisUji::count());
    }

    /** @test */
    public function seeder_idempoten_saat_dijalankan_dua_kali(): void
    {
        $this->seed(RetribusiSeeder::class);
        $roleAwal = Role::count();
        $alatAwal = AlatBerat::count();

        $this->seed(RetribusiSeeder::class);

        $this->assertSame($roleAwal, Role::count(), 'Jumlah peran tidak boleh bertambah saat seeder diulang.');
        $this->assertSame($alatAwal, AlatBerat::count(), 'Jumlah alat tidak boleh bertambah saat seeder diulang.');
    }
}
