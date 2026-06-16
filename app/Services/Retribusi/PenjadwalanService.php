<?php

namespace App\Services\Retribusi;

use App\Models\Retribusi\JadwalUji;
use App\Models\Retribusi\KapasitasLab;
use App\Models\Retribusi\PermohonanSewa;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Layanan penjadwalan operasional (Req 5 & 6).
 *
 * - Alat berat: deteksi konflik rentang tanggal (mendelegasikan ke
 *   PermohonanSewa::checkConflict yang sudah ada).
 * - Laboratorium: pemeriksaan kuota harian per jenis uji; jika penuh,
 *   menyarankan tanggal tersedia terdekat.
 */
class PenjadwalanService
{
    /** Konflik jadwal alat berat pada rentang tanggal. */
    public function cekKonflikAlat(int $alatId, $mulai, $selesai, ?int $excludeId = null): Collection
    {
        return PermohonanSewa::checkConflict($alatId, $mulai, $selesai, $excludeId);
    }

    public function alatBentrok(int $alatId, $mulai, $selesai, ?int $excludeId = null): bool
    {
        return $this->cekKonflikAlat($alatId, $mulai, $selesai, $excludeId)->isNotEmpty();
    }

    /**
     * Kuota harian yang berlaku untuk jenis uji pada tanggal tertentu.
     * Prioritas: aturan spesifik per jenis uji; jika tidak ada, aturan umum
     * (jenis_uji_id null). 0 berarti tidak dibatasi.
     */
    public function kuotaHarian(int $jenisUjiId, $tanggal = null): int
    {
        $tgl = $tanggal ? Carbon::parse($tanggal)->toDateString() : Carbon::today()->toDateString();

        $base = fn ($q) => $q->where('is_aktif', true)
            ->where(function ($w) use ($tgl) {
                $w->whereNull('berlaku_mulai')->orWhereDate('berlaku_mulai', '<=', $tgl);
            })
            ->where(function ($w) use ($tgl) {
                $w->whereNull('berlaku_sampai')->orWhereDate('berlaku_sampai', '>=', $tgl);
            });

        $spesifik = KapasitasLab::where('jenis_uji_id', $jenisUjiId)->tap($base)->orderByDesc('id')->first();
        if ($spesifik) {
            return (int) $spesifik->kuota_harian;
        }

        $umum = KapasitasLab::whereNull('jenis_uji_id')->tap($base)->orderByDesc('id')->first();
        return $umum ? (int) $umum->kuota_harian : 0;
    }

    /** Jumlah sampel terjadwal (status aktif) untuk jenis uji pada tanggal. */
    public function terpakai(int $jenisUjiId, $tanggal): int
    {
        return (int) JadwalUji::where('jenis_uji_id', $jenisUjiId)
            ->whereDate('tanggal_uji', Carbon::parse($tanggal)->toDateString())
            ->whereIn('status', JadwalUji::STATUS_AKTIF)
            ->sum('jumlah_sampel');
    }

    /**
     * Periksa ketersediaan kuota lab.
     *
     * @return array{tersedia:bool,kuota:int,terpakai:int,sisa:int,tak_terbatas:bool,saran_tanggal:?string}
     */
    public function cekKapasitasLab(int $jenisUjiId, $tanggal, int $jumlah = 1): array
    {
        $kuota = $this->kuotaHarian($jenisUjiId, $tanggal);

        // kuota 0 = tidak dibatasi
        if ($kuota <= 0) {
            return [
                'tersedia' => true, 'kuota' => 0, 'terpakai' => $this->terpakai($jenisUjiId, $tanggal),
                'sisa' => PHP_INT_MAX, 'tak_terbatas' => true, 'saran_tanggal' => null,
            ];
        }

        $terpakai = $this->terpakai($jenisUjiId, $tanggal);
        $sisa = $kuota - $terpakai;
        $tersedia = $jumlah <= $sisa;

        return [
            'tersedia' => $tersedia,
            'kuota' => $kuota,
            'terpakai' => $terpakai,
            'sisa' => max(0, $sisa),
            'tak_terbatas' => false,
            'saran_tanggal' => $tersedia ? null : $this->tanggalTerdekatTersedia($jenisUjiId, $jumlah, $tanggal),
        ];
    }

    /**
     * Cari tanggal terdekat (maju) dengan sisa kuota cukup, hingga 60 hari ke depan.
     */
    public function tanggalTerdekatTersedia(int $jenisUjiId, int $jumlah, $mulaiDari, int $maksHari = 60): ?string
    {
        $tgl = Carbon::parse($mulaiDari)->copy()->addDay();
        for ($i = 0; $i < $maksHari; $i++) {
            $kuota = $this->kuotaHarian($jenisUjiId, $tgl);
            if ($kuota <= 0) {
                return $tgl->toDateString();
            }
            if (($kuota - $this->terpakai($jenisUjiId, $tgl)) >= $jumlah) {
                return $tgl->toDateString();
            }
            $tgl->addDay();
        }
        return null;
    }
}
