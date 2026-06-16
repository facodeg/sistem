<?php

namespace App\Services\Retribusi;

use App\Models\Retribusi\AlatBerat;
use App\Models\Retribusi\JenisUji;
use App\Models\Retribusi\TarifAlat;
use App\Models\Retribusi\TarifUji;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Layanan master tarif retribusi berversi (Req 1).
 *
 * - Memilih versi tarif yang berlaku pada suatu tanggal (berlaku_mulai <= tgl
 *   dan (berlaku_sampai null atau >= tgl)) dengan status aktif.
 * - Menyediakan resolusi tarif efektif yang backward-compatible: jika belum ada
 *   versi tarif, jatuh ke tarif inline pada master (m_alat_berat / m_jenis_uji)
 *   selama masa transisi.
 * - Membuat versi tarif baru sambil menutup masa berlaku versi sebelumnya.
 */
class TarifService
{
    /**
     * Versi tarif alat yang berlaku pada tanggal tertentu.
     */
    public function tarifAlatBerlaku(int $alatBeratId, $tanggal = null): ?TarifAlat
    {
        $tgl = $this->normalTanggal($tanggal);

        return TarifAlat::where('alat_berat_id', $alatBeratId)
            ->where('is_aktif', true)
            ->whereDate('berlaku_mulai', '<=', $tgl)
            ->where(function ($q) use ($tgl) {
                $q->whereNull('berlaku_sampai')->orWhereDate('berlaku_sampai', '>=', $tgl);
            })
            ->orderByDesc('berlaku_mulai')
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Versi tarif uji yang berlaku pada tanggal tertentu.
     */
    public function tarifUjiBerlaku(int $jenisUjiId, $tanggal = null): ?TarifUji
    {
        $tgl = $this->normalTanggal($tanggal);

        return TarifUji::where('jenis_uji_id', $jenisUjiId)
            ->where('is_aktif', true)
            ->whereDate('berlaku_mulai', '<=', $tgl)
            ->where(function ($q) use ($tgl) {
                $q->whereNull('berlaku_sampai')->orWhereDate('berlaku_sampai', '>=', $tgl);
            })
            ->orderByDesc('berlaku_mulai')
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Tarif efektif alat (versi resmi bila ada, jika tidak fallback ke master inline).
     *
     * @return array{tarif_per_jam:int,tarif_per_hari:int,tarif_mobilisasi_per_km:int,sumber:string,tarif_versi_id:int|null,nomor_perda:?string}|null
     *         null jika alat tidak ditemukan.
     */
    public function tarifAlatEfektif(int $alatBeratId, $tanggal = null): ?array
    {
        if ($versi = $this->tarifAlatBerlaku($alatBeratId, $tanggal)) {
            return [
                'tarif_per_jam' => (int) $versi->tarif_per_jam,
                'tarif_per_hari' => (int) $versi->tarif_per_hari,
                'tarif_mobilisasi_per_km' => (int) $versi->tarif_mobilisasi_per_km,
                'sumber' => 'versi',
                'tarif_versi_id' => $versi->id,
                'nomor_perda' => $versi->nomor_perda,
            ];
        }

        $alat = AlatBerat::find($alatBeratId);
        if (!$alat) {
            return null;
        }

        return [
            'tarif_per_jam' => (int) $alat->tarif_per_jam,
            'tarif_per_hari' => (int) $alat->tarif_per_hari,
            'tarif_mobilisasi_per_km' => (int) $alat->tarif_mobilisasi_per_km,
            'sumber' => 'master_inline',
            'tarif_versi_id' => null,
            'nomor_perda' => null,
        ];
    }

    /**
     * Tarif efektif uji (versi resmi bila ada, jika tidak fallback ke master inline).
     *
     * @return array{tarif_satuan:int,sumber:string,tarif_versi_id:int|null,nomor_perda:?string}|null
     */
    public function tarifUjiEfektif(int $jenisUjiId, $tanggal = null): ?array
    {
        if ($versi = $this->tarifUjiBerlaku($jenisUjiId, $tanggal)) {
            return [
                'tarif_satuan' => (int) $versi->tarif_satuan,
                'sumber' => 'versi',
                'tarif_versi_id' => $versi->id,
                'nomor_perda' => $versi->nomor_perda,
            ];
        }

        $uji = JenisUji::find($jenisUjiId);
        if (!$uji) {
            return null;
        }

        return [
            'tarif_satuan' => (int) $uji->tarif_satuan,
            'sumber' => 'master_inline',
            'tarif_versi_id' => null,
            'nomor_perda' => null,
        ];
    }

    /**
     * Buat versi tarif alat baru; menutup masa berlaku versi aktif sebelumnya
     * (berlaku_sampai = sehari sebelum berlaku_mulai versi baru).
     */
    public function buatVersiTarifAlat(int $alatBeratId, array $data, ?int $userId = null): TarifAlat
    {
        return DB::transaction(function () use ($alatBeratId, $data, $userId) {
            $mulai = $this->normalTanggal($data['berlaku_mulai'] ?? null);

            TarifAlat::where('alat_berat_id', $alatBeratId)
                ->where('is_aktif', true)
                ->where(function ($q) use ($mulai) {
                    $q->whereNull('berlaku_sampai')->orWhereDate('berlaku_sampai', '>=', $mulai);
                })
                ->update([
                    'berlaku_sampai' => Carbon::parse($mulai)->subDay()->toDateString(),
                    'is_aktif' => false,
                    'updated_by' => $userId,
                ]);

            return TarifAlat::create([
                'alat_berat_id' => $alatBeratId,
                'tarif_per_jam' => (int) ($data['tarif_per_jam'] ?? 0),
                'tarif_per_hari' => (int) ($data['tarif_per_hari'] ?? 0),
                'tarif_mobilisasi_per_km' => (int) ($data['tarif_mobilisasi_per_km'] ?? 0),
                'dasar_hukum' => $data['dasar_hukum'] ?? null,
                'nomor_perda' => $data['nomor_perda'] ?? null,
                'berlaku_mulai' => $mulai,
                'berlaku_sampai' => $data['berlaku_sampai'] ?? null,
                'is_aktif' => true,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);
        });
    }

    /**
     * Buat versi tarif uji baru; menutup masa berlaku versi aktif sebelumnya.
     */
    public function buatVersiTarifUji(int $jenisUjiId, array $data, ?int $userId = null): TarifUji
    {
        return DB::transaction(function () use ($jenisUjiId, $data, $userId) {
            $mulai = $this->normalTanggal($data['berlaku_mulai'] ?? null);

            TarifUji::where('jenis_uji_id', $jenisUjiId)
                ->where('is_aktif', true)
                ->where(function ($q) use ($mulai) {
                    $q->whereNull('berlaku_sampai')->orWhereDate('berlaku_sampai', '>=', $mulai);
                })
                ->update([
                    'berlaku_sampai' => Carbon::parse($mulai)->subDay()->toDateString(),
                    'is_aktif' => false,
                    'updated_by' => $userId,
                ]);

            return TarifUji::create([
                'jenis_uji_id' => $jenisUjiId,
                'tarif_satuan' => (int) ($data['tarif_satuan'] ?? 0),
                'dasar_hukum' => $data['dasar_hukum'] ?? null,
                'nomor_perda' => $data['nomor_perda'] ?? null,
                'berlaku_mulai' => $mulai,
                'berlaku_sampai' => $data['berlaku_sampai'] ?? null,
                'is_aktif' => true,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);
        });
    }

    private function normalTanggal($tanggal): string
    {
        return $tanggal ? Carbon::parse($tanggal)->toDateString() : Carbon::today()->toDateString();
    }
}
