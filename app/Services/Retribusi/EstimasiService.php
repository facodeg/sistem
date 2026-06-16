<?php

namespace App\Services\Retribusi;

use Carbon\Carbon;

/**
 * Layanan estimasi biaya retribusi (Req 2).
 *
 * Menghitung perkiraan biaya berdasarkan tarif EFEKTIF (versi resmi bila ada,
 * jika tidak fallback ke tarif inline master) melalui TarifService. Formula
 * disamakan dengan perhitungan SKRD agar estimasi konsisten dengan nilai final.
 */
class EstimasiService
{
    public function __construct(private TarifService $tarif)
    {
    }

    /**
     * Estimasi biaya sewa alat berat.
     *
     * @param  array  $biayaTambahan  daftar ['nama'=>string,'jumlah'=>int]
     * @return array{rincian:array,total:int,sumber:?string,nomor_perda:?string,tersedia:bool,catatan:string}
     */
    public function estimasiSewa(int $alatBeratId, float $jam, int $hari, float $km, array $biayaTambahan = [], $tanggal = null): array
    {
        $hari = max(1, $hari);
        $tarif = $this->tarif->tarifAlatEfektif($alatBeratId, $tanggal);

        if (!$tarif) {
            return $this->kosong('Tarif alat tidak ditemukan.');
        }

        $subtotalJam = (int) floor($jam * $tarif['tarif_per_jam']);
        $subtotalHari = (int) floor($hari * $tarif['tarif_per_hari']);
        $biayaMobilisasi = (int) floor($km * $tarif['tarif_mobilisasi_per_km']);

        $rincian = [
            ['nama' => 'Sewa alat per jam', 'kuantitas' => $jam, 'tarif_satuan' => $tarif['tarif_per_jam'], 'subtotal' => $subtotalJam],
            ['nama' => 'Sewa alat per hari', 'kuantitas' => $hari, 'tarif_satuan' => $tarif['tarif_per_hari'], 'subtotal' => $subtotalHari],
            ['nama' => 'Mobilisasi (per km)', 'kuantitas' => $km, 'tarif_satuan' => $tarif['tarif_mobilisasi_per_km'], 'subtotal' => $biayaMobilisasi],
        ];

        $total = $subtotalJam + $subtotalHari + $biayaMobilisasi;

        foreach ($biayaTambahan as $row) {
            $nama = trim((string) ($row['nama'] ?? ''));
            $jml = (int) ($row['jumlah'] ?? 0);
            if ($nama === '' || $jml <= 0) {
                continue;
            }
            $rincian[] = ['nama' => $nama . ' (biaya tambahan)', 'kuantitas' => 1, 'tarif_satuan' => $jml, 'subtotal' => $jml];
            $total += $jml;
        }

        return [
            'rincian' => $rincian,
            'total' => $total,
            'sumber' => $tarif['sumber'],
            'nomor_perda' => $tarif['nomor_perda'],
            'tersedia' => true,
            'catatan' => 'Nilai bersifat estimasi. Nilai final ditetapkan pada SKRD setelah verifikasi.',
        ];
    }

    /**
     * Estimasi biaya pengujian laboratorium.
     *
     * @param  array  $items  daftar ['jenis_uji_id'=>int,'jumlah'=>int]
     * @return array{rincian:array,total:int,tersedia:bool,catatan:string,kekurangan:array}
     */
    public function estimasiUji(array $items, $tanggal = null): array
    {
        $rincian = [];
        $total = 0;
        $kekurangan = [];

        foreach ($items as $item) {
            $jenisUjiId = (int) ($item['jenis_uji_id'] ?? 0);
            $jumlah = max(1, (int) ($item['jumlah'] ?? 1));
            if ($jenisUjiId <= 0) {
                continue;
            }

            $tarif = $this->tarif->tarifUjiEfektif($jenisUjiId, $tanggal);
            if (!$tarif) {
                $kekurangan[] = $jenisUjiId;
                continue;
            }

            $subtotal = (int) ($jumlah * $tarif['tarif_satuan']);
            $rincian[] = [
                'jenis_uji_id' => $jenisUjiId,
                'kuantitas' => $jumlah,
                'tarif_satuan' => $tarif['tarif_satuan'],
                'subtotal' => $subtotal,
                'sumber' => $tarif['sumber'],
            ];
            $total += $subtotal;
        }

        return [
            'rincian' => $rincian,
            'total' => $total,
            'tersedia' => empty($kekurangan),
            'kekurangan' => $kekurangan,
            'catatan' => 'Nilai bersifat estimasi. Nilai final ditetapkan pada SKRD setelah verifikasi.',
        ];
    }

    /**
     * Hitung jumlah hari sewa inklusif dari rentang tanggal.
     */
    public function hitungHari($tanggalMulai, $tanggalSelesai): int
    {
        return max(1, Carbon::parse($tanggalMulai)->diffInDays(Carbon::parse($tanggalSelesai)) + 1);
    }

    private function kosong(string $catatan): array
    {
        return [
            'rincian' => [],
            'total' => 0,
            'sumber' => null,
            'nomor_perda' => null,
            'tersedia' => false,
            'catatan' => $catatan,
        ];
    }
}
