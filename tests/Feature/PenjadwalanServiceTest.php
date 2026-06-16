<?php

namespace Tests\Feature;

use App\Models\Retribusi\AlatBerat;
use App\Models\Retribusi\JadwalUji;
use App\Models\Retribusi\JenisUji;
use App\Models\Retribusi\KapasitasLab;
use App\Models\Retribusi\PermohonanSewa;
use App\Services\Retribusi\PenjadwalanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SkipsOnProductionDatabase;
use Tests\TestCase;

/**
 * Menguji konflik jadwal alat & kapasitas lab (Req 5 & 6).
 */
class PenjadwalanServiceTest extends TestCase
{
    use RefreshDatabase;
    use SkipsOnProductionDatabase;

    private function jenis(): JenisUji
    {
        return JenisUji::create([
            'kode_uji' => 'JDW-1', 'nama_uji' => 'Uji Jadwal', 'kategori' => 'beton',
            'satuan' => 'sampel', 'tarif_satuan' => 1000, 'is_active' => true,
        ]);
    }

    private function jadwalkan(int $jenisId, string $tgl, int $jumlah): void
    {
        JadwalUji::create([
            'permohonan_uji_id' => 0, 'jenis_uji_id' => $jenisId,
            'tanggal_uji' => $tgl, 'jumlah_sampel' => $jumlah, 'status' => 'terjadwal',
        ]);
    }

    /** @test */
    public function tanpa_kuota_berarti_tak_terbatas(): void
    {
        $svc = new PenjadwalanService();
        $jenis = $this->jenis();

        $hasil = $svc->cekKapasitasLab($jenis->id, '2025-06-01', 100);
        $this->assertTrue($hasil['tersedia']);
        $this->assertTrue($hasil['tak_terbatas']);
    }

    /** @test */
    public function kuota_harian_dihormati(): void
    {
        $svc = new PenjadwalanService();
        $jenis = $this->jenis();
        KapasitasLab::create([
            'jenis_uji_id' => $jenis->id, 'kuota_harian' => 5, 'is_aktif' => true,
        ]);

        $this->jadwalkan($jenis->id, '2025-06-01', 3); // terpakai 3

        $cek2 = $svc->cekKapasitasLab($jenis->id, '2025-06-01', 2);
        $this->assertTrue($cek2['tersedia']);
        $this->assertSame(2, $cek2['sisa']);

        $cek3 = $svc->cekKapasitasLab($jenis->id, '2025-06-01', 3);
        $this->assertFalse($cek3['tersedia']);
        $this->assertNotNull($cek3['saran_tanggal']);
    }

    /** @test */
    public function saran_tanggal_terdekat_saat_penuh(): void
    {
        $svc = new PenjadwalanService();
        $jenis = $this->jenis();
        KapasitasLab::create(['jenis_uji_id' => $jenis->id, 'kuota_harian' => 2, 'is_aktif' => true]);

        $this->jadwalkan($jenis->id, '2025-06-01', 2); // penuh di 2025-06-01

        $cek = $svc->cekKapasitasLab($jenis->id, '2025-06-01', 1);
        $this->assertFalse($cek['tersedia']);
        $this->assertSame('2025-06-02', $cek['saran_tanggal']);
    }

    /** @test */
    public function konflik_jadwal_alat_terdeteksi(): void
    {
        $svc = new PenjadwalanService();
        $alat = AlatBerat::create([
            'kode_alat' => 'JDW-A1', 'nama' => 'Excavator', 'jenis' => 'excavator',
            'status' => 'tersedia', 'kondisi' => 'baik',
        ]);

        PermohonanSewa::create([
            'nomor_registrasi' => 'REG-JDW-1', 'pemohon_nama' => 'A',
            'pemohon_identitas_nomor' => '1', 'pemohon_alamat' => 'x', 'pemohon_kontak' => '08',
            'alat_berat_id' => $alat->id, 'lokasi_pakai' => 'x',
            'tanggal_mulai' => '2025-06-10', 'tanggal_selesai' => '2025-06-15',
            'status' => 'Diajukan', 'tanggal_pengajuan' => now(),
        ]);

        // Tumpang tindih
        $this->assertTrue($svc->alatBentrok($alat->id, '2025-06-12', '2025-06-18'));
        // Tidak tumpang tindih
        $this->assertFalse($svc->alatBentrok($alat->id, '2025-06-20', '2025-06-25'));
    }
}
