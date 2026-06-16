<?php

namespace App\Services\Retribusi;

use App\Mail\SendEmail;
use App\Models\Auth\UserExternal;
use App\Models\Retribusi\NotifikasiPemohon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Layanan notifikasi status ke pemohon (Req 3.3 / Task 9).
 *
 * Menyediakan kanal:
 * - In-app (t_notifikasi_pemohon)
 * - Email (opsional, jika pemohon punya email valid)
 */
class NotifikasiService
{
    /**
     * Kirim notifikasi perubahan status permohonan.
     */
    public function statusBerubah(Model $permohonan, string $statusBaru, ?string $keterangan = null): void
    {
        $pemohonUserId = $permohonan->pemohon_user_id;
        if (!$pemohonUserId) {
            return;
        }

        $nomorReg = $permohonan->nomor_registrasi ?? '-';
        $judul = "Status permohonan {$nomorReg} diperbarui";
        $pesan = "Permohonan Anda dengan nomor registrasi {$nomorReg} kini berstatus: {$statusBaru}.";
        if ($keterangan) {
            $pesan .= " Keterangan: {$keterangan}";
        }

        $this->simpanNotifikasi($pemohonUserId, $judul, $pesan, 'status_berubah', $permohonan);
        $this->kirimEmail($pemohonUserId, $judul, $pesan);
    }

    /**
     * Kirim notifikasi SKRD terbit.
     */
    public function skrdTerbit(Model $skrd, Model $permohonan): void
    {
        $pemohonUserId = $permohonan->pemohon_user_id;
        if (!$pemohonUserId) {
            return;
        }

        $nomorSkrd = $skrd->nomor_skrd ?? '-';
        $total = number_format($skrd->total_rupiah ?? 0, 0, ',', '.');
        $judul = "SKRD {$nomorSkrd} telah terbit";
        $pesan = "SKRD dengan nomor {$nomorSkrd} telah diterbitkan untuk permohonan Anda. "
            . "Total tagihan: Rp {$total}. "
            . "Silakan lakukan pembayaran sebelum tanggal jatuh tempo.";

        $this->simpanNotifikasi($pemohonUserId, $judul, $pesan, 'dokumen_terbit', $skrd);
        $this->kirimEmail($pemohonUserId, $judul, $pesan);
    }

    /**
     * Kirim notifikasi pembayaran valid (TBP terbit).
     */
    public function pembayaranValid(Model $pembayaran, Model $permohonan): void
    {
        $pemohonUserId = $permohonan->pemohon_user_id;
        if (!$pemohonUserId) {
            return;
        }

        $jumlah = number_format($pembayaran->jumlah_bayar ?? 0, 0, ',', '.');
        $nomorReg = $permohonan->nomor_registrasi ?? '-';
        $judul = "Pembayaran permohonan {$nomorReg} telah diterima";
        $pesan = "Pembayaran sebesar Rp {$jumlah} untuk permohonan {$nomorReg} telah terverifikasi. "
            . "Tanda Bukti Pembayaran (TBP) telah diterbitkan dan dapat diunduh melalui portal.";

        $this->simpanNotifikasi($pemohonUserId, $judul, $pesan, 'pembayaran', $pembayaran);
        $this->kirimEmail($pemohonUserId, $judul, $pesan);
    }

    /**
     * Kirim notifikasi dokumen terbit (sertifikat/BAST).
     */
    public function dokumenTerbit(string $jenisDokumen, Model $dokumen, Model $permohonan): void
    {
        $pemohonUserId = $permohonan->pemohon_user_id;
        if (!$pemohonUserId) {
            return;
        }

        $nomorReg = $permohonan->nomor_registrasi ?? '-';
        $judul = "{$jenisDokumen} untuk permohonan {$nomorReg} telah terbit";
        $pesan = "{$jenisDokumen} untuk permohonan Anda dengan nomor registrasi {$nomorReg} telah diterbitkan. "
            . "Silakan unduh melalui portal pemohon.";

        $this->simpanNotifikasi($pemohonUserId, $judul, $pesan, 'dokumen_terbit', $dokumen);
        $this->kirimEmail($pemohonUserId, $judul, $pesan);
    }

    /**
     * Simpan notifikasi in-app.
     */
    private function simpanNotifikasi(int $pemohonUserId, string $judul, string $pesan, string $tipe, ?Model $referensi = null): NotifikasiPemohon
    {
        return NotifikasiPemohon::create([
            'pemohon_user_id' => $pemohonUserId,
            'judul' => $judul,
            'pesan' => $pesan,
            'tipe' => $tipe,
            'ref_type' => $referensi ? get_class($referensi) : null,
            'ref_id' => $referensi?->id,
            'created_at' => now(),
        ]);
    }

    /**
     * Kirim email (fail-safe, tidak throw exception jika gagal).
     */
    private function kirimEmail(int $pemohonUserId, string $judul, string $pesan): void
    {
        try {
            $pemohon = UserExternal::find($pemohonUserId);
            if (!$pemohon || !$pemohon->email) {
                return;
            }

            Mail::to($pemohon->email)->queue(new SendEmail(
                $judul,
                $pesan,
                $pemohon->name ?? $pemohon->nama ?? 'Pemohon'
            ));
        } catch (\Throwable $e) {
            Log::warning('NotifikasiService: gagal kirim email ke pemohon #' . $pemohonUserId . ': ' . $e->getMessage());
        }
    }
}
