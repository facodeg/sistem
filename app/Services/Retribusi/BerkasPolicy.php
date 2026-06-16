<?php

namespace App\Services\Retribusi;

use App\Models\Auth\UserExternal;
use App\Models\Component\PemohonDokumen;

/**
 * Aturan kelengkapan berkas pemohon per jenis pemohon (Req 3.1).
 *
 * Sebuah berkas dianggap "lengkap" jika sudah diunggah dan tidak berstatus
 * 'ditolak' (status pending/disetujui diterima untuk pengajuan; verifikasi
 * final dilakukan petugas).
 */
class BerkasPolicy
{
    /** Label dokumen untuk pesan ke pengguna. */
    public const LABEL = [
        'ktp' => 'KTP',
        'npwp' => 'NPWP',
        'nib' => 'NIB',
        'sk_instansi' => 'SK Instansi',
        'ttd_spesimen' => 'Spesimen Tanda Tangan',
    ];

    /** Dokumen wajib menurut jenis pemohon. */
    public function dokumenWajib(string $jenisPemohon): array
    {
        return match ($jenisPemohon) {
            'badan_usaha' => ['ktp', 'npwp', 'nib'],
            'instansi' => ['sk_instansi', 'ttd_spesimen'],
            default => ['ktp'], // individu
        };
    }

    /**
     * Daftar dokumen wajib yang belum lengkap (belum diunggah atau ditolak).
     *
     * @return array<int,string> jenis dokumen yang kurang
     */
    public function kekurangan(UserExternal $user): array
    {
        $wajib = $this->dokumenWajib((string) ($user->jenis_pemohon ?? 'individu'));

        $dimiliki = PemohonDokumen::where('pemohon_user_id', $user->id)
            ->whereIn('jenis_dokumen', $wajib)
            ->where('status', '!=', 'ditolak')
            ->pluck('jenis_dokumen')
            ->unique()
            ->all();

        return array_values(array_diff($wajib, $dimiliki));
    }

    /** Apakah berkas pemohon sudah lengkap untuk mengajukan layanan. */
    public function lengkapUntuk(UserExternal $user): bool
    {
        return count($this->kekurangan($user)) === 0;
    }

    /** Kekurangan dalam bentuk label terbaca. */
    public function kekuranganLabel(UserExternal $user): array
    {
        return array_map(fn ($k) => self::LABEL[$k] ?? $k, $this->kekurangan($user));
    }
}
