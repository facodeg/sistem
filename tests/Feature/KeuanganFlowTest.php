<?php

namespace Tests\Feature;

use App\Models\Auth\User;
use App\Models\Component\Role;
use App\Models\Data\DataUnit;
use App\Models\Retribusi\AlatBerat;
use App\Models\Retribusi\KonfigurasiKas;
use App\Models\Retribusi\PermohonanSewa;
use App\Models\Retribusi\SewaPembayaran;
use App\Models\Retribusi\SewaSkrd;
use App\Models\Retribusi\Sts;
use App\Models\Retribusi\Tbp;
use App\Services\Retribusi\RekonsiliasiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SkipsOnProductionDatabase;
use Tests\TestCase;

/**
 * Feature test alur keuangan (Task 8.4):
 * - Pembayaran valid → SKRD dibayar + permohonan Dibayar (atomik) + TBP
 * - Cegah double settlement & hapus pembayaran valid
 * - Rekonsiliasi kurang/lebih bayar
 * - KonfigurasiKas::resolusi digunakan pada STS
 */
class KeuanganFlowTest extends TestCase
{
    use RefreshDatabase;
    use SkipsOnProductionDatabase;

    private User $bendahara;
    private User $frontOffice;
    private SewaSkrd $skrd;
    private PermohonanSewa $permohonan;

    protected function setUp(): void
    {
        parent::setUp();

        $roleBendahara = Role::firstOrCreate(['name' => 'bendahara']);
        $roleFo = Role::firstOrCreate(['name' => 'front_office']);

        $this->bendahara = User::create([
            'nama' => 'Bendahara Test',
            'username' => 'bendahara_test',
            'email' => 'bendahara@test.local',
            'password' => bcrypt('password'),
            'role_id' => $roleBendahara->id,
            'auth' => 'Y', 'status' => 'Y',
        ]);

        $this->frontOffice = User::create([
            'nama' => 'FO Test',
            'username' => 'fo_test',
            'email' => 'fo@test.local',
            'password' => bcrypt('password'),
            'role_id' => $roleFo->id,
            'auth' => 'Y', 'status' => 'Y',
        ]);

        $unit = DataUnit::firstOrCreate(['id' => 1], ['name' => 'UPT Peralatan', 'singkatan' => 'UPTP']);
        $alat = AlatBerat::firstOrCreate(['id' => 1], [
            'kode_alat' => 'EXC-001',
            'nama' => 'Excavator',
            'jenis' => 'Excavator',
            'status' => 'tersedia',
        ]);

        $this->permohonan = PermohonanSewa::create([
            'nomor_registrasi' => 'REG/SEWA/TEST/001',
            'pemohon_nama' => 'Pemohon Test',
            'pemohon_identitas_tipe' => 'NIK',
            'pemohon_identitas_nomor' => '3201010101010001',
            'pemohon_alamat' => 'Jl. Test No. 1',
            'pemohon_kontak' => '08123456789',
            'alat_berat_id' => $alat->id,
            'unit_id' => $unit->id,
            'lokasi_pakai' => 'Lokasi A',
            'tanggal_mulai' => now()->addDays(5),
            'tanggal_selesai' => now()->addDays(10),
            'estimasi_jam_operasional' => 40,
            'jarak_mobilisasi_km' => 15,
            'status' => 'SKRD_Terbit',
            'tanggal_pengajuan' => now(),
            'created_by' => $this->frontOffice->id,
        ]);

        $this->skrd = SewaSkrd::create([
            'nomor_skrd' => 'SKRD/SAB/TEST/001',
            'permohonan_id' => $this->permohonan->id,
            'tanggal_terbit' => now(),
            'tanggal_jatuh_tempo' => now()->addDays(30),
            'subtotal_sewa' => 5000000,
            'biaya_mobilisasi' => 500000,
            'biaya_tambahan' => 0,
            'total_rupiah' => 5500000,
            'rincian_json' => ['subtotal_sewa' => 5000000, 'biaya_mobilisasi' => 500000],
            'status_skrd' => 'terbit',
            'diterbitkan_oleh_user_id' => $this->frontOffice->id,
            'created_by' => $this->frontOffice->id,
        ]);

        // Konfigurasi kas untuk STS
        KonfigurasiKas::create([
            'unit_id' => $unit->id,
            'layanan' => 'sewa',
            'kode_rekening_pad' => '4.1.02.01.01.0001',
            'nomor_rekening_kas' => '0012345678',
            'bank_kas' => 'Bank BJB',
            'is_aktif' => true,
        ]);
    }

    /** @test */
    public function pembayaran_valid_mengubah_skrd_dan_permohonan_atomik(): void
    {
        $this->actingAs($this->bendahara);

        $response = $this->post(route('sewa-pembayaran.store'), [
            'skrd_id' => $this->skrd->id,
            'kanal' => 'tunai',
            'nomor_referensi' => 'REF-001',
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_bayar' => 5500000, // exact match
        ]);

        $response->assertRedirect(route('sewa-pembayaran.index'));

        // SKRD harus dibayar
        $this->skrd->refresh();
        $this->assertEquals('dibayar', $this->skrd->status_skrd);

        // Permohonan harus Dibayar
        $this->permohonan->refresh();
        $this->assertEquals('Dibayar', $this->permohonan->status);

        // TBP harus terbit
        $pembayaran = SewaPembayaran::where('skrd_id', $this->skrd->id)->first();
        $this->assertEquals('valid', $pembayaran->status);
        $this->assertNotNull($pembayaran->rekonsiliator_user_id);

        $tbp = Tbp::where('pembayaran_type', SewaPembayaran::class)
            ->where('pembayaran_id', $pembayaran->id)->first();
        $this->assertNotNull($tbp);
        $this->assertEquals(5500000, $tbp->jumlah_bayar);
    }

    /** @test */
    public function cegah_double_settlement_skrd_sudah_dibayar(): void
    {
        // Bayar pertama kali
        $this->actingAs($this->bendahara);
        $this->post(route('sewa-pembayaran.store'), [
            'skrd_id' => $this->skrd->id,
            'kanal' => 'tunai',
            'nomor_referensi' => 'REF-001',
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_bayar' => 5500000,
        ]);

        // Bayar kedua kali → harus ditolak
        $response = $this->post(route('sewa-pembayaran.store'), [
            'skrd_id' => $this->skrd->id,
            'kanal' => 'tunai',
            'nomor_referensi' => 'REF-002',
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_bayar' => 5500000,
        ]);

        $response->assertRedirect();

        // Hanya boleh ada 1 pembayaran
        $this->assertEquals(1, SewaPembayaran::where('skrd_id', $this->skrd->id)->count());
    }

    /** @test */
    public function pembayaran_valid_tidak_boleh_dihapus(): void
    {
        $this->actingAs($this->bendahara);
        $this->post(route('sewa-pembayaran.store'), [
            'skrd_id' => $this->skrd->id,
            'kanal' => 'bank_transfer',
            'nomor_referensi' => 'REF-003',
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_bayar' => 5500000,
        ]);

        $pembayaran = SewaPembayaran::where('skrd_id', $this->skrd->id)->first();
        $response = $this->delete(route('sewa-pembayaran.destroy', $pembayaran->id));

        $response->assertRedirect();
        $this->assertNotNull(SewaPembayaran::find($pembayaran->id));
    }

    /** @test */
    public function kurang_bayar_dicatat_dan_bisa_direkonsiliasi(): void
    {
        $this->actingAs($this->bendahara);
        $this->post(route('sewa-pembayaran.store'), [
            'skrd_id' => $this->skrd->id,
            'kanal' => 'tunai',
            'nomor_referensi' => 'REF-004',
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_bayar' => 4000000, // kurang
        ]);

        $pembayaran = SewaPembayaran::where('skrd_id', $this->skrd->id)->first();
        $this->assertEquals('kurang_bayar', $pembayaran->status);

        // SKRD tidak boleh berubah jadi dibayar
        $this->skrd->refresh();
        $this->assertEquals('terbit', $this->skrd->status_skrd);

        // Rekonsiliasi
        $service = new RekonsiliasiService();
        $service->selesaikan($pembayaran, $this->bendahara->id, 'Selisih ditangani');

        $pembayaran->refresh();
        $this->assertEquals('selesai', $pembayaran->status_rekonsiliasi);
        $this->assertEquals($this->bendahara->id, $pembayaran->rekonsiliator_user_id);
        $this->assertNotNull($pembayaran->dicocokkan_pada);
    }

    /** @test */
    public function kelebihan_bayar_dicatat_dan_muncul_di_perlu_rekonsiliasi(): void
    {
        $this->actingAs($this->bendahara);
        $this->post(route('sewa-pembayaran.store'), [
            'skrd_id' => $this->skrd->id,
            'kanal' => 'bank_transfer',
            'nomor_referensi' => 'REF-005',
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_bayar' => 6000000, // lebih
        ]);

        $pembayaran = SewaPembayaran::where('skrd_id', $this->skrd->id)->first();
        $this->assertEquals('kelebihan_bayar', $pembayaran->status);

        // Harus muncul di daftar perlu rekonsiliasi
        $service = new RekonsiliasiService();
        $result = $service->perluRekonsiliasi();
        $this->assertTrue($result['sewa']->contains('id', $pembayaran->id));
    }

    /** @test */
    public function konfigurasi_kas_resolusi_prioritas(): void
    {
        // Global fallback
        KonfigurasiKas::create([
            'unit_id' => null,
            'layanan' => null,
            'kode_rekening_pad' => '4.1.02.01.00.0000',
            'nomor_rekening_kas' => '0099999999',
            'bank_kas' => 'Bank BRI',
            'is_aktif' => true,
        ]);

        // Spesifik layanan sewa + unit 1 sudah dibuat di setUp
        $kas = KonfigurasiKas::resolusi('sewa', 1);
        $this->assertEquals('4.1.02.01.01.0001', $kas->kode_rekening_pad);
        $this->assertEquals('Bank BJB', $kas->bank_kas);

        // Layanan uji tanpa konfigurasi spesifik → fallback ke global
        $kasUji = KonfigurasiKas::resolusi('uji', 99);
        $this->assertEquals('4.1.02.01.00.0000', $kasUji->kode_rekening_pad);
    }

    /** @test */
    public function non_bendahara_tidak_bisa_mencatat_pembayaran(): void
    {
        $this->actingAs($this->frontOffice);

        $response = $this->post(route('sewa-pembayaran.store'), [
            'skrd_id' => $this->skrd->id,
            'kanal' => 'tunai',
            'nomor_referensi' => 'REF-006',
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_bayar' => 5500000,
        ]);

        // Harus ditolak (403 atau redirect)
        $this->assertTrue(in_array($response->getStatusCode(), [302, 403]));
        $this->assertEquals(0, SewaPembayaran::where('skrd_id', $this->skrd->id)->count());
    }
}
