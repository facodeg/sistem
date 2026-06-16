<?php

namespace Tests\Unit;

use App\Services\Retribusi\VerifikasiRuleEngine;
use PHPUnit\Framework\TestCase;

/**
 * Unit test mesin aturan verifikasi SKRD (Req 4). Tanpa database.
 */
class VerifikasiRuleEngineTest extends TestCase
{
    /** Buat stub SKRD dengan keputusan verifikasi tertentu. */
    private function skrd(int $penerbit, string $status, array $keputusan = []): object
    {
        return new class($penerbit, $status, $keputusan)
        {
            public int $diterbitkan_oleh_user_id;
            public string $status_skrd;
            private array $verif;

            public function __construct(int $penerbit, string $status, array $keputusan)
            {
                $this->diterbitkan_oleh_user_id = $penerbit;
                $this->status_skrd = $status;
                $this->verif = $keputusan;
            }

            public function verifikasiOleh(string $peran): ?object
            {
                return isset($this->verif[$peran])
                    ? (object) ['keputusan' => $this->verif[$peran]]
                    : null;
            }
        };
    }

    /** @test */
    public function r1_penerbit_tidak_boleh_jadi_verifikator(): void
    {
        $engine = new VerifikasiRuleEngine();
        $skrd = $this->skrd(penerbit: 5, status: 'terbit');

        $hasil = $engine->cek($skrd, 'kepala_upt', 5);

        $this->assertFalse($hasil['ok']);
        $this->assertSame('R1', $hasil['kode']);
    }

    /** @test */
    public function r2_status_bukan_terbit_ditolak(): void
    {
        $engine = new VerifikasiRuleEngine();
        $skrd = $this->skrd(penerbit: 1, status: 'dibayar');

        $hasil = $engine->cek($skrd, 'kepala_upt', 2);

        $this->assertFalse($hasil['ok']);
        $this->assertSame('R2', $hasil['kode']);
    }

    /** @test */
    public function r3_pa_butuh_persetujuan_upt_dan_ppk(): void
    {
        $engine = new VerifikasiRuleEngine();

        // Belum ada persetujuan sama sekali
        $skrd = $this->skrd(penerbit: 1, status: 'terbit');
        $this->assertSame('R3', $engine->cek($skrd, 'pa', 2)['kode']);

        // Hanya UPT yang setuju
        $skrd2 = $this->skrd(1, 'terbit', ['kepala_upt' => 'disetujui']);
        $this->assertSame('R3', $engine->cek($skrd2, 'pa', 2)['kode']);

        // UPT + PPK setuju → PA boleh
        $skrd3 = $this->skrd(1, 'terbit', ['kepala_upt' => 'disetujui', 'ppk_skpd' => 'disetujui']);
        $this->assertTrue($engine->cek($skrd3, 'pa', 2)['ok']);
    }

    /** @test */
    public function verifikator_berbeda_pada_skrd_terbit_diizinkan(): void
    {
        $engine = new VerifikasiRuleEngine();
        $skrd = $this->skrd(penerbit: 1, status: 'terbit');

        $this->assertTrue($engine->cek($skrd, 'kepala_upt', 2)['ok']);
    }

    /** @test */
    public function peran_tidak_valid_ditolak(): void
    {
        $engine = new VerifikasiRuleEngine();
        $skrd = $this->skrd(penerbit: 1, status: 'terbit');

        $this->assertFalse($engine->cek($skrd, 'operator', 2)['ok']);
    }
}
