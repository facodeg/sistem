<?php

namespace App\Services\Retribusi;

use App\Models\Retribusi\SewaPembayaran;
use App\Models\Retribusi\UjiPembayaran;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Alur rekonsiliasi penerimaan (Req 8.2).
 *
 * Menindaklanjuti pembayaran berstatus kurang_bayar / kelebihan_bayar hingga
 * selesai, mencatat rekonsiliator & waktu pencocokan. Pembayaran 'valid'
 * dianggap sudah tercocokkan otomatis saat pencatatan.
 */
class RekonsiliasiService
{
    /**
     * Tandai sebuah pembayaran sebagai selesai direkonsiliasi.
     *
     * @param  SewaPembayaran|UjiPembayaran  $pembayaran
     */
    public function selesaikan(Model $pembayaran, int $rekonsiliatorUserId, ?string $catatan = null): Model
    {
        $pembayaran->forceFill([
            'status_rekonsiliasi' => 'selesai',
            'rekonsiliator_user_id' => $rekonsiliatorUserId,
            'dicocokkan_pada' => now(),
            'catatan_rekonsiliasi' => $catatan,
        ])->save();

        return $pembayaran;
    }

    /** Tandai sedang dalam proses rekonsiliasi. */
    public function proses(Model $pembayaran, int $rekonsiliatorUserId, ?string $catatan = null): Model
    {
        $pembayaran->forceFill([
            'status_rekonsiliasi' => 'proses',
            'rekonsiliator_user_id' => $rekonsiliatorUserId,
            'catatan_rekonsiliasi' => $catatan,
        ])->save();

        return $pembayaran;
    }

    /**
     * Daftar pembayaran yang perlu rekonsiliasi (kurang/kelebihan bayar & belum selesai).
     *
     * @return array{sewa:\Illuminate\Support\Collection,uji:\Illuminate\Support\Collection}
     */
    public function perluRekonsiliasi(): array
    {
        $kondisi = function ($q) {
            $q->whereIn('status', ['kurang_bayar', 'kelebihan_bayar'])
                ->where(function ($w) {
                    $w->whereNull('status_rekonsiliasi')->orWhere('status_rekonsiliasi', '!=', 'selesai');
                });
        };

        return [
            'sewa' => SewaPembayaran::with('skrd.permohonan')->where($kondisi)->latest('tanggal_bayar')->get(),
            'uji' => UjiPembayaran::with('skrd.permohonan')->where($kondisi)->latest('tanggal_bayar')->get(),
        ];
    }
}
