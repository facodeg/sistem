<?php

namespace App\Services\Retribusi;

/**
 * Mesin aturan verifikasi SKRD berjenjang (Req 4).
 *
 * Memformalkan aturan yang sebelumnya hardcoded di SkrdController menjadi
 * kumpulan aturan yang dapat ditinjau & diuji. Setiap pelanggaran menghasilkan
 * alasan tekstual yang jelas.
 *
 * Aturan:
 *  R1 Separation of Duty  : penerbit SKRD tidak boleh menjadi verifikator.
 *  R2 Status guard        : hanya SKRD berstatus 'terbit' yang dapat diverifikasi.
 *  R3 Urutan persetujuan  : PA hanya setelah Kepala UPT & PPK-SKPD 'disetujui'.
 */
class VerifikasiRuleEngine
{
    public const PERAN_VALID = ['kepala_upt', 'ppk_skpd', 'pa'];
    public const KEPUTUSAN_VALID = ['disetujui', 'ditolak', 'dikembalikan'];

    /**
     * Evaluasi apakah suatu keputusan verifikasi boleh dijalankan.
     *
     * @param  object  $skrd     model SKRD (SewaSkrd|UjiSkrd) dengan relasi verifikasi
     * @param  string  $peran    kepala_upt|ppk_skpd|pa
     * @param  int     $userId   id user yang memutuskan
     * @return array{ok:bool,pesan:?string,kode:?string}
     */
    public function cek(object $skrd, string $peran, int $userId): array
    {
        if (!in_array($peran, self::PERAN_VALID, true)) {
            return $this->gagal('R0', 'Peran verifikator tidak valid.');
        }

        // R1 Separation of Duty
        if ((int) $skrd->diterbitkan_oleh_user_id === (int) $userId) {
            return $this->gagal('R1', 'Penerbit SKRD tidak dapat menjadi verifikator (Separation of Duty).');
        }

        // R2 Status guard
        if ($skrd->status_skrd !== 'terbit') {
            return $this->gagal('R2', 'SKRD pada status "' . $skrd->status_skrd . '" tidak bisa diverifikasi.');
        }

        // R3 Urutan persetujuan untuk PA
        if ($peran === 'pa') {
            $upt = $skrd->verifikasiOleh('kepala_upt');
            $ppk = $skrd->verifikasiOleh('ppk_skpd');

            if (!$upt || $upt->keputusan !== 'disetujui') {
                return $this->gagal('R3', 'Belum ada persetujuan Kepala UPT.');
            }
            if (!$ppk || $ppk->keputusan !== 'disetujui') {
                return $this->gagal('R3', 'Belum ada persetujuan PPK-SKPD.');
            }
        }

        return ['ok' => true, 'pesan' => null, 'kode' => null];
    }

    private function gagal(string $kode, string $pesan): array
    {
        return ['ok' => false, 'pesan' => $pesan, 'kode' => $kode];
    }
}
