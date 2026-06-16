<?php

namespace Tests\Feature;

use App\Models\Retribusi\AlatBerat;
use App\Models\Retribusi\JenisUji;
use App\Models\Retribusi\TarifAlat;
use App\Services\Retribusi\TarifService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SkipsOnProductionDatabase;
use Tests\TestCase;

/**
 * Menguji pemilihan versi tarif berlaku & resolusi tarif efektif (Req 1).
 */
class TarifServiceTest extends TestCase
{
    use RefreshDatabase;
    use SkipsOnProductionDatabase;

    private function buatAlat(): AlatBerat
    {
        return AlatBerat::create([
            'kode_alat' => 'TST-001',
            'nama' => 'Alat Uji',
            'jenis' => 'excavator',
            'status' => 'tersedia',
            'kondisi' => 'baik',
            'tarif_per_jam' => 100000,
            'tarif_per_hari' => 800000,
            'tarif_mobilisasi_per_km' => 10000,
        ]);
    }

    /** @test */
    public function memilih_versi_tarif_yang_berlaku_pada_tanggal(): void
    {
        $alat = $this->buatAlat();
        $svc = new TarifService();

        // Versi lama: 2024
        TarifAlat::create([
            'alat_berat_id' => $alat->id, 'tarif_per_jam' => 100, 'tarif_per_hari' => 1000,
            'tarif_mobilisasi_per_km' => 10, 'berlaku_mulai' => '2024-01-01', 'berlaku_sampai' => '2024-12-31',
            'is_aktif' => false,
        ]);
        // Versi berlaku: mulai 2025-01-01, terbuka
        TarifAlat::create([
            'alat_berat_id' => $alat->id, 'tarif_per_jam' => 200, 'tarif_per_hari' => 2000,
            'tarif_mobilisasi_per_km' => 20, 'berlaku_mulai' => '2025-01-01', 'berlaku_sampai' => null,
            'is_aktif' => true,
        ]);

        $pada2024 = $svc->tarifAlatBerlaku($alat->id, '2024-06-01');
        $this->assertNotNull($pada2024);
        $this->assertSame(100, (int) $pada2024->tarif_per_jam);

        $pada2025 = $svc->tarifAlatBerlaku($alat->id, '2025-06-01');
        $this->assertNotNull($pada2025);
        $this->assertSame(200, (int) $pada2025->tarif_per_jam);
    }

    /** @test */
    public function mengembalikan_null_jika_tidak_ada_versi_berlaku(): void
    {
        $alat = $this->buatAlat();
        $svc = new TarifService();

        TarifAlat::create([
            'alat_berat_id' => $alat->id, 'tarif_per_jam' => 200, 'tarif_per_hari' => 2000,
            'tarif_mobilisasi_per_km' => 20, 'berlaku_mulai' => '2025-01-01', 'is_aktif' => true,
        ]);

        // Tanggal sebelum versi mana pun berlaku
        $this->assertNull($svc->tarifAlatBerlaku($alat->id, '2024-06-01'));
    }

    /** @test */
    public function tarif_efektif_fallback_ke_master_inline_jika_belum_ada_versi(): void
    {
        $alat = $this->buatAlat(); // tanpa versi tarif
        $svc = new TarifService();

        $efektif = $svc->tarifAlatEfektif($alat->id, '2025-06-01');
        $this->assertSame('master_inline', $efektif['sumber']);
        $this->assertSame(100000, $efektif['tarif_per_jam']);
    }

    /** @test */
    public function buat_versi_baru_menutup_masa_berlaku_versi_sebelumnya(): void
    {
        $alat = $this->buatAlat();
        $svc = new TarifService();

        $v1 = $svc->buatVersiTarifAlat($alat->id, [
            'tarif_per_jam' => 100, 'tarif_per_hari' => 1000, 'tarif_mobilisasi_per_km' => 10,
            'berlaku_mulai' => '2025-01-01', 'nomor_perda' => 'Perda 1/2025',
        ]);

        $v2 = $svc->buatVersiTarifAlat($alat->id, [
            'tarif_per_jam' => 200, 'tarif_per_hari' => 2000, 'tarif_mobilisasi_per_km' => 20,
            'berlaku_mulai' => '2026-01-01', 'nomor_perda' => 'Perda 2/2026',
        ]);

        $v1->refresh();
        $this->assertFalse((bool) $v1->is_aktif, 'Versi lama harus dinonaktifkan.');
        $this->assertSame('2025-12-31', $v1->berlaku_sampai->toDateString());
        $this->assertTrue((bool) $v2->is_aktif);

        // Tarif berlaku pada 2026 = versi 2
        $berlaku = $svc->tarifAlatBerlaku($alat->id, '2026-06-01');
        $this->assertSame(200, (int) $berlaku->tarif_per_jam);
    }
}
