<?php

namespace Tests\Feature;

use App\Models\Retribusi\AlatBerat;
use App\Models\Retribusi\JenisUji;
use App\Models\Retribusi\TarifAlat;
use App\Services\Retribusi\EstimasiService;
use App\Services\Retribusi\TarifService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SkipsOnProductionDatabase;
use Tests\TestCase;

/**
 * Menguji perhitungan estimasi biaya sewa & uji (Req 2).
 */
class EstimasiServiceTest extends TestCase
{
    use RefreshDatabase;
    use SkipsOnProductionDatabase;

    private function service(): EstimasiService
    {
        return new EstimasiService(new TarifService());
    }

    private function buatAlat(): AlatBerat
    {
        return AlatBerat::create([
            'kode_alat' => 'EST-001', 'nama' => 'Excavator Uji', 'jenis' => 'excavator',
            'status' => 'tersedia', 'kondisi' => 'baik',
            'tarif_per_jam' => 100000, 'tarif_per_hari' => 800000, 'tarif_mobilisasi_per_km' => 10000,
        ]);
    }

    /** @test */
    public function estimasi_sewa_menjumlahkan_jam_hari_dan_mobilisasi(): void
    {
        $alat = $this->buatAlat();

        // jam=8, hari=2, km=5
        $hasil = $this->service()->estimasiSewa($alat->id, 8, 2, 5);

        // 8*100000 + 2*800000 + 5*10000 = 800000 + 1.600.000 + 50.000
        $this->assertTrue($hasil['tersedia']);
        $this->assertSame(2_450_000, $hasil['total']);
        $this->assertSame('master_inline', $hasil['sumber']);
    }

    /** @test */
    public function estimasi_sewa_dengan_biaya_tambahan(): void
    {
        $alat = $this->buatAlat();

        $hasil = $this->service()->estimasiSewa($alat->id, 0, 1, 0, [
            ['nama' => 'Operator', 'jumlah' => 200000],
            ['nama' => 'kosong', 'jumlah' => 0], // diabaikan
        ]);

        // 1*800000 + 200000
        $this->assertSame(1_000_000, $hasil['total']);
    }

    /** @test */
    public function estimasi_sewa_memakai_tarif_versi_jika_ada(): void
    {
        $alat = $this->buatAlat();
        TarifAlat::create([
            'alat_berat_id' => $alat->id, 'tarif_per_jam' => 0, 'tarif_per_hari' => 1_000_000,
            'tarif_mobilisasi_per_km' => 0, 'berlaku_mulai' => '2020-01-01', 'is_aktif' => true,
        ]);

        $hasil = $this->service()->estimasiSewa($alat->id, 0, 2, 0, [], '2025-01-01');

        // versi: 2 * 1.000.000 = 2.000.000 (bukan tarif inline 800.000)
        $this->assertSame('versi', $hasil['sumber']);
        $this->assertSame(2_000_000, $hasil['total']);
    }

    /** @test */
    public function estimasi_uji_menjumlahkan_item(): void
    {
        $uji = JenisUji::create([
            'kode_uji' => 'EST-U1', 'nama_uji' => 'Uji Beton', 'kategori' => 'beton',
            'satuan' => 'sampel', 'tarif_satuan' => 75000, 'is_active' => true,
        ]);

        $hasil = $this->service()->estimasiUji([
            ['jenis_uji_id' => $uji->id, 'jumlah' => 3],
        ]);

        $this->assertTrue($hasil['tersedia']);
        $this->assertSame(225000, $hasil['total']);
    }
}
