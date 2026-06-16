<?php

namespace Tests\Feature;

use App\Models\Auth\UserExternal;
use App\Models\Component\PemohonDokumen;
use App\Services\Retribusi\BerkasPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SkipsOnProductionDatabase;
use Tests\TestCase;

/**
 * Menguji aturan kelengkapan berkas pemohon per jenis pemohon (Req 3.1).
 */
class BerkasPolicyTest extends TestCase
{
    use RefreshDatabase;
    use SkipsOnProductionDatabase;

    private function pemohon(string $jenis): UserExternal
    {
        return UserExternal::create([
            'nama' => 'Uji ' . $jenis,
            'email' => $jenis . '@test.local',
            'jenis_pemohon' => $jenis,
            'profile_lengkap' => true,
        ]);
    }

    private function unggah(UserExternal $u, string $jenisDok, string $status = 'pending'): void
    {
        PemohonDokumen::create([
            'pemohon_user_id' => $u->id,
            'jenis_dokumen' => $jenisDok,
            'nama_dokumen' => $jenisDok . '.pdf',
            'file_path' => 'pemohon/' . $u->id . '/' . $jenisDok . '.pdf',
            'status' => $status,
        ]);
    }

    /** @test */
    public function individu_wajib_ktp(): void
    {
        $policy = new BerkasPolicy();
        $u = $this->pemohon('individu');

        $this->assertFalse($policy->lengkapUntuk($u));
        $this->assertSame(['ktp'], $policy->kekurangan($u));

        $this->unggah($u, 'ktp');
        $this->assertTrue($policy->lengkapUntuk($u->refresh()));
    }

    /** @test */
    public function badan_usaha_wajib_ktp_npwp_nib(): void
    {
        $policy = new BerkasPolicy();
        $u = $this->pemohon('badan_usaha');

        $this->assertSame(['ktp', 'npwp', 'nib'], $policy->kekurangan($u));

        $this->unggah($u, 'ktp');
        $this->unggah($u, 'npwp');
        $this->assertSame(['nib'], $policy->kekurangan($u));

        $this->unggah($u, 'nib');
        $this->assertTrue($policy->lengkapUntuk($u));
    }

    /** @test */
    public function instansi_wajib_sk_dan_spesimen(): void
    {
        $policy = new BerkasPolicy();
        $u = $this->pemohon('instansi');

        $this->assertSame(['sk_instansi', 'ttd_spesimen'], $policy->kekurangan($u));
    }

    /** @test */
    public function dokumen_ditolak_dianggap_belum_lengkap(): void
    {
        $policy = new BerkasPolicy();
        $u = $this->pemohon('individu');

        $this->unggah($u, 'ktp', 'ditolak');
        $this->assertFalse($policy->lengkapUntuk($u), 'Dokumen ditolak tidak boleh dihitung lengkap.');
    }
}
