<?php

namespace Tests\Feature;

use App\Models\Auth\User;
use App\Models\Component\Role;
use App\Models\Data\DataUnit;
use App\Models\Retribusi\AlatBerat;
use App\Models\Retribusi\AuditLog;
use App\Models\Retribusi\PermohonanSewa;
use App\Models\Retribusi\SewaSkrd;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SkipsOnProductionDatabase;
use Tests\TestCase;

/**
 * Feature test Audit Trail (Task 10.4):
 * - Create/update/delete menghasilkan tepat satu entri t_audit_log dengan diff benar
 * - Entri tidak dapat diubah oleh pengguna umum (no edit/delete route)
 * - Akses ditolak dicatat
 */
class AuditTrailTest extends TestCase
{
    use RefreshDatabase;
    use SkipsOnProductionDatabase;

    private User $admin;
    private User $frontOffice;

    protected function setUp(): void
    {
        parent::setUp();

        $roleAdmin = Role::firstOrCreate(['name' => 'admin']);
        $roleFo = Role::firstOrCreate(['name' => 'front_office']);

        $this->admin = User::create([
            'nama' => 'Admin Test',
            'username' => 'admin_audit',
            'email' => 'admin_audit@test.local',
            'password' => bcrypt('password'),
            'role_id' => $roleAdmin->id,
            'auth' => 'Y', 'status' => 'Y',
        ]);

        $this->frontOffice = User::create([
            'nama' => 'FO Audit',
            'username' => 'fo_audit',
            'email' => 'fo_audit@test.local',
            'password' => bcrypt('password'),
            'role_id' => $roleFo->id,
            'auth' => 'Y', 'status' => 'Y',
        ]);

        DataUnit::firstOrCreate(['id' => 1], ['name' => 'UPT Test', 'singkatan' => 'UPTT']);
        AlatBerat::firstOrCreate(['id' => 1], [
            'kode_alat' => 'AUD-001', 'nama' => 'Dozer', 'jenis' => 'Bulldozer', 'status' => 'tersedia',
        ]);
    }

    /** @test */
    public function create_menghasilkan_satu_entri_audit(): void
    {
        $this->actingAs($this->admin);

        $permohonan = PermohonanSewa::create([
            'nomor_registrasi' => 'REG/AUDIT/001',
            'pemohon_nama' => 'Pemohon Audit',
            'pemohon_identitas_tipe' => 'NIK',
            'pemohon_identitas_nomor' => '3201999999',
            'pemohon_alamat' => 'Jl. Audit',
            'pemohon_kontak' => '081111',
            'alat_berat_id' => 1,
            'unit_id' => 1,
            'lokasi_pakai' => 'Lokasi D',
            'tanggal_mulai' => now()->addDay(),
            'tanggal_selesai' => now()->addDays(3),
            'status' => 'Diajukan',
            'tanggal_pengajuan' => now(),
        ]);

        $logs = AuditLog::where('auditable_type', PermohonanSewa::class)
            ->where('auditable_id', $permohonan->id)
            ->where('aksi', 'created')
            ->get();

        $this->assertCount(1, $logs);
        $this->assertEquals($this->admin->id, $logs->first()->user_id);
        $this->assertArrayHasKey('new', $logs->first()->perubahan_json);
        $this->assertEquals('REG/AUDIT/001', $logs->first()->perubahan_json['new']['nomor_registrasi']);
    }

    /** @test */
    public function update_menghasilkan_entri_dengan_diff_field(): void
    {
        $this->actingAs($this->admin);

        $permohonan = PermohonanSewa::create([
            'nomor_registrasi' => 'REG/AUDIT/002',
            'pemohon_nama' => 'Pemohon',
            'pemohon_identitas_tipe' => 'NIK',
            'pemohon_identitas_nomor' => '3201888888',
            'pemohon_alamat' => 'Jl. X',
            'pemohon_kontak' => '081222',
            'alat_berat_id' => 1,
            'unit_id' => 1,
            'lokasi_pakai' => 'Lokasi',
            'tanggal_mulai' => now()->addDay(),
            'tanggal_selesai' => now()->addDays(2),
            'status' => 'Diajukan',
            'tanggal_pengajuan' => now(),
        ]);

        // Update status
        $permohonan->update(['status' => 'Disurvey']);

        $logs = AuditLog::where('auditable_type', PermohonanSewa::class)
            ->where('auditable_id', $permohonan->id)
            ->where('aksi', 'updated')
            ->get();

        $this->assertCount(1, $logs);
        $diff = $logs->first()->perubahan_json;
        $this->assertEquals('Diajukan', $diff['old']['status']);
        $this->assertEquals('Disurvey', $diff['new']['status']);
    }

    /** @test */
    public function delete_menghasilkan_entri_audit(): void
    {
        $this->actingAs($this->admin);

        $permohonan = PermohonanSewa::create([
            'nomor_registrasi' => 'REG/AUDIT/003',
            'pemohon_nama' => 'Pemohon Del',
            'pemohon_identitas_tipe' => 'NIK',
            'pemohon_identitas_nomor' => '3201777777',
            'pemohon_alamat' => 'Jl. Y',
            'pemohon_kontak' => '081333',
            'alat_berat_id' => 1,
            'unit_id' => 1,
            'lokasi_pakai' => 'Lokasi E',
            'tanggal_mulai' => now()->addDay(),
            'tanggal_selesai' => now()->addDays(2),
            'status' => 'Dibatalkan',
            'tanggal_pengajuan' => now(),
        ]);

        $id = $permohonan->id;
        $permohonan->forceDelete();

        $logs = AuditLog::where('auditable_type', PermohonanSewa::class)
            ->where('auditable_id', $id)
            ->where('aksi', 'deleted')
            ->get();

        $this->assertCount(1, $logs);
        $this->assertArrayHasKey('old', $logs->first()->perubahan_json);
    }

    /** @test */
    public function akses_ditolak_dicatat_pada_audit_log(): void
    {
        $this->actingAs($this->frontOffice);

        // front_office coba akses route bendahara
        $this->post(route('sewa-pembayaran.store'), [
            'skrd_id' => 9999,
            'kanal' => 'tunai',
            'nomor_referensi' => 'X',
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_bayar' => 100,
        ]);

        $log = AuditLog::where('aksi', 'akses_ditolak')
            ->where('user_id', $this->frontOffice->id)
            ->first();

        $this->assertNotNull($log, 'Percobaan akses tidak sah harus tercatat di audit log');
    }

    /** @test */
    public function audit_log_tidak_punya_route_edit_atau_delete(): void
    {
        // Pastikan tidak ada route bernama audit-log.edit atau audit-log.destroy
        $this->assertFalse(app('router')->has('audit-log.edit'));
        $this->assertFalse(app('router')->has('audit-log.destroy'));
        $this->assertFalse(app('router')->has('audit-log.update'));
    }
}
