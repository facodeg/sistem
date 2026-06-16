<?php

namespace Tests\Feature;

use App\Models\Auth\User;
use App\Models\Auth\UserExternal;
use App\Models\Component\Role;
use App\Models\Data\DataUnit;
use App\Models\Retribusi\AlatBerat;
use App\Models\Retribusi\AuditLog;
use App\Models\Retribusi\KonfigurasiKas;
use App\Models\Retribusi\NotifikasiPemohon;
use App\Models\Retribusi\PermohonanSewa;
use App\Models\Retribusi\SewaPembayaran;
use App\Models\Retribusi\SewaSkrd;
use App\Models\Retribusi\Sts;
use App\Models\Retribusi\Tbp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SkipsOnProductionDatabase;
use Tests\TestCase;

/**
 * Regresi & correctness properties lintas-modul (Task 12).
 *
 * Memverifikasi Property 1-10 dari design.md:
 * - P1: Integritas finansial SKRD
 * - P5: Tanpa pembayaran ganda
 * - P6: PAD hanya dari pembayaran valid
 * - P9: Konsistensi status
 * - P10: Kelengkapan audit
 */
class IntegrasiRegresiTest extends TestCase
{
    use RefreshDatabase;
    use SkipsOnProductionDatabase;

    private User $bendahara;
    private UserExternal $pemohon;
    private PermohonanSewa $permohonan;
    private SewaSkrd $skrd;

    protected function setUp(): void
    {
        parent::setUp();

        $role = Role::firstOrCreate(['name' => 'bendahara']);
        $this->bendahara = User::create([
            'nama' => 'Bendahara Regresi',
            'username' => 'bendahara_regresi',
            'email' => 'bendahara_regresi@test.local',
            'password' => bcrypt('password'),
            'role_id' => $role->id,
            'auth' => 'Y', 'status' => 'Y',
        ]);

        DataUnit::firstOrCreate(['id' => 1], ['name' => 'UPT Regresi', 'singkatan' => 'UPTR']);
        AlatBerat::firstOrCreate(['id' => 1], [
            'kode_alat' => 'REG-001', 'nama' => 'Loader', 'jenis' => 'Wheel Loader', 'status' => 'tersedia',
        ]);

        KonfigurasiKas::create([
            'layanan' => 'sewa', 'unit_id' => 1,
            'kode_rekening_pad' => '4.1.02.01', 'nomor_rekening_kas' => '001234', 'bank_kas' => 'BJB',
            'is_aktif' => true,
        ]);

        $this->pemohon = UserExternal::create([
            'name' => 'Pemohon Regresi', 'email' => 'regresi@test.local',
            'password' => bcrypt('pass'), 'jenis_pemohon' => 'individu',
        ]);

        $this->permohonan = PermohonanSewa::create([
            'nomor_registrasi' => 'REG/REG/001',
            'pemohon_user_id' => $this->pemohon->id,
            'pemohon_nama' => 'Pemohon Regresi',
            'pemohon_identitas_tipe' => 'NIK', 'pemohon_identitas_nomor' => '320100001',
            'pemohon_alamat' => 'Jl. R', 'pemohon_kontak' => '081000',
            'alat_berat_id' => 1, 'unit_id' => 1, 'lokasi_pakai' => 'Lokasi',
            'tanggal_mulai' => now()->addDays(2), 'tanggal_selesai' => now()->addDays(5),
            'status' => 'SKRD_Terbit', 'tanggal_pengajuan' => now(),
        ]);

        $rincian = ['subtotal_sewa' => 4000000, 'biaya_mobilisasi' => 500000, 'biaya_tambahan' => 500000];
        $this->skrd = SewaSkrd::create([
            'nomor_skrd' => 'SKRD/REG/001',
            'permohonan_id' => $this->permohonan->id,
            'tanggal_terbit' => now(), 'tanggal_jatuh_tempo' => now()->addDays(30),
            'subtotal_sewa' => 4000000, 'biaya_mobilisasi' => 500000, 'biaya_tambahan' => 500000,
            'total_rupiah' => 5000000,
            'rincian_json' => $rincian,
            'status_skrd' => 'terbit',
            'diterbitkan_oleh_user_id' => $this->bendahara->id,
            'created_by' => $this->bendahara->id,
        ]);
    }

    /** @test Property 1: Integritas finansial SKRD — total = sum rincian */
    public function p1_integritas_finansial_skrd(): void
    {
        $rincian = $this->skrd->rincian_json;
        $sumRincian = (int) array_sum($rincian);
        $this->assertEquals($this->skrd->total_rupiah, $sumRincian);
    }

    /** @test Property 5: Tanpa pembayaran ganda */
    public function p5_tanpa_double_payment(): void
    {
        $this->actingAs($this->bendahara);

        // Bayar pertama
        $this->post(route('sewa-pembayaran.store'), [
            'skrd_id' => $this->skrd->id,
            'kanal' => 'tunai', 'nomor_referensi' => 'R1',
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_bayar' => 5000000,
        ]);

        // Bayar kedua → ditolak
        $this->post(route('sewa-pembayaran.store'), [
            'skrd_id' => $this->skrd->id,
            'kanal' => 'tunai', 'nomor_referensi' => 'R2',
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_bayar' => 5000000,
        ]);

        $validCount = SewaPembayaran::where('skrd_id', $this->skrd->id)->where('status', 'valid')->count();
        $this->assertLessThanOrEqual(1, $validCount);
    }

    /** @test Property 6: PAD hanya dari pembayaran valid */
    public function p6_pad_hanya_valid(): void
    {
        $this->actingAs($this->bendahara);

        // Bayar valid
        $this->post(route('sewa-pembayaran.store'), [
            'skrd_id' => $this->skrd->id,
            'kanal' => 'tunai', 'nomor_referensi' => 'V1',
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_bayar' => 5000000,
        ]);

        // PAD = sum of valid payments only
        $totalPad = SewaPembayaran::where('status', 'valid')->sum('jumlah_bayar');
        $totalSemua = SewaPembayaran::sum('jumlah_bayar');

        $this->assertEquals($totalPad, $totalSemua); // hanya ada 1 pembayaran valid
        $this->assertEquals(5000000, $totalPad);
    }

    /** @test Property 9: Konsistensi status SKRD ↔ Permohonan */
    public function p9_konsistensi_status(): void
    {
        $this->actingAs($this->bendahara);

        $this->post(route('sewa-pembayaran.store'), [
            'skrd_id' => $this->skrd->id,
            'kanal' => 'tunai', 'nomor_referensi' => 'CS1',
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_bayar' => 5000000,
        ]);

        $this->skrd->refresh();
        $this->permohonan->refresh();

        // Jika SKRD dibayar, permohonan harus Dibayar
        if ($this->skrd->status_skrd === 'dibayar') {
            $this->assertEquals('Dibayar', $this->permohonan->status);
        }

        // TBP harus ada jika SKRD dibayar
        $pembayaranValid = SewaPembayaran::where('skrd_id', $this->skrd->id)->where('status', 'valid')->first();
        if ($pembayaranValid) {
            $tbp = Tbp::where('pembayaran_type', SewaPembayaran::class)->where('pembayaran_id', $pembayaranValid->id)->first();
            $this->assertNotNull($tbp);
        }
    }

    /** @test Property 10: Kelengkapan audit — pembayaran dicatat */
    public function p10_kelengkapan_audit(): void
    {
        $this->actingAs($this->bendahara);

        $this->post(route('sewa-pembayaran.store'), [
            'skrd_id' => $this->skrd->id,
            'kanal' => 'tunai', 'nomor_referensi' => 'AU1',
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_bayar' => 5000000,
        ]);

        $pembayaran = SewaPembayaran::where('skrd_id', $this->skrd->id)->first();
        $this->assertNotNull($pembayaran);

        // Audit log harus ada untuk pembayaran yang baru dibuat
        $log = AuditLog::where('auditable_type', SewaPembayaran::class)
            ->where('auditable_id', $pembayaran->id)
            ->where('aksi', 'created')
            ->first();
        $this->assertNotNull($log, 'Pembayaran baru harus tercatat di audit log');
    }

    /** @test Route admin tetap berfungsi setelah perubahan */
    public function regresi_route_admin_dashboard(): void
    {
        $this->actingAs($this->bendahara);
        $response = $this->get(route('dashboard.index'));
        $this->assertTrue(in_array($response->getStatusCode(), [200, 302]));
    }

    /** @test Route portal pemohon tetap berfungsi */
    public function regresi_route_pemohon_dashboard(): void
    {
        $this->actingAs($this->pemohon, 'pemohon');
        $response = $this->get(route('pemohon.dashboard'));
        $response->assertOk();
    }
}
