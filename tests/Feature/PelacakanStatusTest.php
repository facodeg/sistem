<?php

namespace Tests\Feature;

use App\Models\Auth\UserExternal;
use App\Models\Data\DataUnit;
use App\Models\Retribusi\AlatBerat;
use App\Models\Retribusi\PermohonanSewa;
use App\Models\Retribusi\SewaPembayaran;
use App\Models\Retribusi\SewaSkrd;
use App\Models\Retribusi\Sts;
use App\Models\Retribusi\Tbp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SkipsOnProductionDatabase;
use Tests\TestCase;

/**
 * Feature test pelacakan status & unduh dokumen (Task 11.2):
 * - Pelacakan via nomor registrasi + verifikasi kontak
 * - Ketersediaan unduhan sesuai tahap
 * - Pelacakan via login
 */
class PelacakanStatusTest extends TestCase
{
    use RefreshDatabase;
    use SkipsOnProductionDatabase;

    private UserExternal $pemohon;
    private PermohonanSewa $permohonan;
    private SewaSkrd $skrd;

    protected function setUp(): void
    {
        parent::setUp();

        DataUnit::firstOrCreate(['id' => 1], ['name' => 'UPT Test', 'singkatan' => 'UPTT']);
        AlatBerat::firstOrCreate(['id' => 1], [
            'kode_alat' => 'PLK-001', 'nama' => 'Excavator', 'jenis' => 'Excavator', 'status' => 'tersedia',
        ]);

        $this->pemohon = UserExternal::create([
            'name' => 'Pemohon Lacak',
            'email' => 'lacak@test.local',
            'password' => bcrypt('password'),
            'jenis_pemohon' => 'individu',
        ]);

        $this->permohonan = PermohonanSewa::create([
            'nomor_registrasi' => 'SAB-2506-0099',
            'pemohon_user_id' => $this->pemohon->id,
            'pemohon_nama' => 'Pemohon Lacak',
            'pemohon_identitas_tipe' => 'NIK',
            'pemohon_identitas_nomor' => '3201555555',
            'pemohon_alamat' => 'Jl. Lacak',
            'pemohon_kontak' => '08199988877',
            'pemohon_email' => 'lacak@test.local',
            'alat_berat_id' => 1,
            'unit_id' => 1,
            'lokasi_pakai' => 'Lokasi F',
            'tanggal_mulai' => now()->addDays(5),
            'tanggal_selesai' => now()->addDays(10),
            'status' => 'SKRD_Terbit',
            'tanggal_pengajuan' => now(),
        ]);

        $this->skrd = SewaSkrd::create([
            'nomor_skrd' => 'SKRD/PLK/001',
            'permohonan_id' => $this->permohonan->id,
            'tanggal_terbit' => now(),
            'tanggal_jatuh_tempo' => now()->addDays(30),
            'total_rupiah' => 3000000,
            'status_skrd' => 'terbit',
            'diterbitkan_oleh_user_id' => 1,
        ]);

        Sts::create([
            'nomor_sts' => 'STS/PLK/001',
            'skrd_type' => SewaSkrd::class,
            'skrd_id' => $this->skrd->id,
            'tanggal_terbit' => now(),
            'total_rupiah' => 3000000,
            'kode_rekening_pad' => '4.1.02',
            'created_by' => 1,
        ]);
    }

    /** @test */
    public function pelacakan_publik_berhasil_dengan_nomor_dan_kontak_valid(): void
    {
        $response = $this->post(route('lacak.publik.cari'), [
            'nomor_registrasi' => 'SAB-2506-0099',
            'kontak' => '08199988877',
        ]);

        $response->assertOk();
        $response->assertSee('SAB-2506-0099');
        $response->assertSee('SKRD Terbit');
    }

    /** @test */
    public function pelacakan_publik_gagal_dengan_kontak_salah(): void
    {
        $response = $this->post(route('lacak.publik.cari'), [
            'nomor_registrasi' => 'SAB-2506-0099',
            'kontak' => '08100000000', // kontak salah
        ]);

        $response->assertRedirect();
    }

    /** @test */
    public function pelacakan_publik_juga_bisa_via_email(): void
    {
        $response = $this->post(route('lacak.publik.cari'), [
            'nomor_registrasi' => 'SAB-2506-0099',
            'kontak' => 'lacak@test.local',
        ]);

        $response->assertOk();
        $response->assertSee('SAB-2506-0099');
    }

    /** @test */
    public function pelacakan_login_menampilkan_status_permohonan(): void
    {
        $this->actingAs($this->pemohon, 'pemohon');

        $response = $this->get(route('pemohon.lacak.sewa', $this->permohonan->id));

        $response->assertOk();
        $response->assertSee('SAB-2506-0099');
    }

    /** @test */
    public function dokumen_skrd_tersedia_setelah_skrd_terbit(): void
    {
        $this->actingAs($this->pemohon, 'pemohon');

        $response = $this->get(route('pemohon.lacak.sewa', $this->permohonan->id));

        $response->assertOk();
        $response->assertSee('SKRD/PLK/001');
        $response->assertSee('STS/PLK/001');
    }

    /** @test */
    public function dokumen_tbp_tersedia_setelah_dibayar(): void
    {
        // Simulasikan pembayaran valid
        $this->permohonan->update(['status' => 'Dibayar']);
        $this->skrd->update(['status_skrd' => 'dibayar']);

        $pembayaran = SewaPembayaran::create([
            'skrd_id' => $this->skrd->id,
            'kanal' => 'tunai',
            'nomor_referensi' => 'REF-PLK',
            'tanggal_bayar' => now(),
            'jumlah_bayar' => 3000000,
            'status' => 'valid',
            'dicatat_oleh_user_id' => 1,
        ]);

        Tbp::create([
            'nomor_tbp' => 'TBP/PLK/001',
            'pembayaran_type' => SewaPembayaran::class,
            'pembayaran_id' => $pembayaran->id,
            'tanggal_terbit' => now(),
            'jumlah_bayar' => 3000000,
            'diterbitkan_oleh' => 1,
        ]);

        $this->actingAs($this->pemohon, 'pemohon');
        $response = $this->get(route('pemohon.lacak.sewa', $this->permohonan->id));

        $response->assertOk();
        $response->assertSee('TBP/PLK/001');
    }
}
