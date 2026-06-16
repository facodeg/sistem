<?php

namespace Tests\Feature;

use App\Models\Auth\UserExternal;
use App\Models\Retribusi\NotifikasiPemohon;
use App\Models\Retribusi\PermohonanSewa;
use App\Models\Retribusi\SewaPembayaran;
use App\Models\Retribusi\SewaSkrd;
use App\Services\Retribusi\NotifikasiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SkipsOnProductionDatabase;
use Tests\TestCase;

/**
 * Feature test NotifikasiService (Task 9.3):
 * - Notifikasi terkirim/tertulis saat status berubah
 * - Notifikasi saat SKRD terbit
 * - Notifikasi saat pembayaran valid
 */
class NotifikasiServiceTest extends TestCase
{
    use RefreshDatabase;
    use SkipsOnProductionDatabase;

    private NotifikasiService $service;
    private UserExternal $pemohon;
    private PermohonanSewa $permohonan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new NotifikasiService();

        $this->pemohon = UserExternal::create([
            'name' => 'Pemohon Test',
            'email' => 'pemohon@test.local',
            'password' => bcrypt('password'),
            'jenis_pemohon' => 'individu',
        ]);

        $this->permohonan = PermohonanSewa::create([
            'nomor_registrasi' => 'REG/SEWA/NOTIF/001',
            'pemohon_user_id' => $this->pemohon->id,
            'pemohon_nama' => $this->pemohon->name,
            'pemohon_identitas_tipe' => 'NIK',
            'pemohon_identitas_nomor' => '3201010101010002',
            'pemohon_alamat' => 'Jl. Notif No. 1',
            'pemohon_kontak' => '08129999999',
            'alat_berat_id' => 1,
            'unit_id' => 1,
            'lokasi_pakai' => 'Lokasi B',
            'tanggal_mulai' => now()->addDays(3),
            'tanggal_selesai' => now()->addDays(7),
            'estimasi_jam_operasional' => 20,
            'jarak_mobilisasi_km' => 10,
            'status' => 'Diajukan',
            'tanggal_pengajuan' => now(),
        ]);
    }

    /** @test */
    public function notifikasi_tertulis_saat_status_berubah(): void
    {
        $this->service->statusBerubah($this->permohonan, 'Disurvey', 'Petugas akan melakukan survey lapangan');

        $notif = NotifikasiPemohon::where('pemohon_user_id', $this->pemohon->id)->first();
        $this->assertNotNull($notif);
        $this->assertEquals('status_berubah', $notif->tipe);
        $this->assertStringContains('Disurvey', $notif->pesan);
        $this->assertStringContains($this->permohonan->nomor_registrasi, $notif->judul);
        $this->assertNull($notif->dibaca_pada);
    }

    /** @test */
    public function notifikasi_tertulis_saat_skrd_terbit(): void
    {
        $skrd = SewaSkrd::create([
            'nomor_skrd' => 'SKRD/NOTIF/001',
            'permohonan_id' => $this->permohonan->id,
            'tanggal_terbit' => now(),
            'tanggal_jatuh_tempo' => now()->addDays(30),
            'total_rupiah' => 2000000,
            'status_skrd' => 'terbit',
            'diterbitkan_oleh_user_id' => 1,
        ]);

        $this->service->skrdTerbit($skrd, $this->permohonan);

        $notif = NotifikasiPemohon::where('pemohon_user_id', $this->pemohon->id)
            ->where('tipe', 'dokumen_terbit')
            ->first();
        $this->assertNotNull($notif);
        $this->assertStringContains('SKRD/NOTIF/001', $notif->judul);
        $this->assertStringContains('2.000.000', $notif->pesan);
    }

    /** @test */
    public function notifikasi_tertulis_saat_pembayaran_valid(): void
    {
        $skrd = SewaSkrd::create([
            'nomor_skrd' => 'SKRD/NOTIF/002',
            'permohonan_id' => $this->permohonan->id,
            'tanggal_terbit' => now(),
            'tanggal_jatuh_tempo' => now()->addDays(30),
            'total_rupiah' => 3000000,
            'status_skrd' => 'dibayar',
            'diterbitkan_oleh_user_id' => 1,
        ]);

        $pembayaran = SewaPembayaran::create([
            'skrd_id' => $skrd->id,
            'kanal' => 'tunai',
            'nomor_referensi' => 'REF-NOTIF',
            'tanggal_bayar' => now(),
            'jumlah_bayar' => 3000000,
            'status' => 'valid',
            'dicatat_oleh_user_id' => 1,
        ]);

        $this->service->pembayaranValid($pembayaran, $this->permohonan);

        $notif = NotifikasiPemohon::where('pemohon_user_id', $this->pemohon->id)
            ->where('tipe', 'pembayaran')
            ->first();
        $this->assertNotNull($notif);
        $this->assertStringContains('3.000.000', $notif->pesan);
        $this->assertStringContains('TBP', $notif->pesan);
    }

    /** @test */
    public function notifikasi_bisa_ditandai_dibaca(): void
    {
        $this->service->statusBerubah($this->permohonan, 'Disurvey');

        $notif = NotifikasiPemohon::where('pemohon_user_id', $this->pemohon->id)->first();
        $this->assertNull($notif->dibaca_pada);

        $notif->tandaiDibaca();
        $notif->refresh();
        $this->assertNotNull($notif->dibaca_pada);
    }

    /** @test */
    public function tanpa_pemohon_user_id_tidak_error(): void
    {
        $permohonanTanpaPemohon = PermohonanSewa::create([
            'nomor_registrasi' => 'REG/SEWA/NOTIF/002',
            'pemohon_nama' => 'Pemohon Anonim',
            'pemohon_identitas_tipe' => 'NIK',
            'pemohon_identitas_nomor' => '3201010101010003',
            'pemohon_alamat' => 'Jl. Test',
            'pemohon_kontak' => '081000000',
            'alat_berat_id' => 1,
            'unit_id' => 1,
            'lokasi_pakai' => 'Lokasi C',
            'tanggal_mulai' => now()->addDays(1),
            'tanggal_selesai' => now()->addDays(2),
            'status' => 'Diajukan',
            'tanggal_pengajuan' => now(),
        ]);

        // Tidak throw exception
        $this->service->statusBerubah($permohonanTanpaPemohon, 'Disurvey');
        $this->assertEquals(0, NotifikasiPemohon::count());
    }

    private function assertStringContains(string $needle, string $haystack): void
    {
        $this->assertTrue(
            str_contains($haystack, $needle),
            "Failed asserting that '{$haystack}' contains '{$needle}'"
        );
    }
}
