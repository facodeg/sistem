<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Retribusi\NotifikasiPemohon;
use App\Models\Retribusi\PermohonanSewa;
use App\Models\Retribusi\PermohonanUji;
use App\Models\Retribusi\SewaSkrd;
use App\Models\Retribusi\Sts;
use App\Models\Retribusi\Tbp;
use App\Models\Retribusi\UjiSkrd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Portal pelacakan status & unduh dokumen pemohon (Task 11).
 *
 * Mendukung:
 * - Pelacakan via login (guard pemohon)
 * - Pelacakan publik via nomor registrasi + kontak verifikasi
 * - Unduh SKRD/TBP/Sertifikat/BAST sesuai tahap
 */
class PelacakanController extends Controller
{
    /**
     * Halaman pelacakan status (tanpa login).
     */
    public function form()
    {
        return view('frontend.pelacakan.form');
    }

    /**
     * Cari permohonan berdasarkan nomor registrasi + kontak.
     */
    public function cari(Request $request)
    {
        $request->validate([
            'nomor_registrasi' => 'required|string|max:50',
            'kontak' => 'required|string|max:50',
        ]);

        $nomor = $request->nomor_registrasi;
        $kontak = $request->kontak;

        // Cari di sewa
        $permohonan = PermohonanSewa::with(['skrd.sts', 'alat', 'unit', 'bast', 'perjanjian'])
            ->where('nomor_registrasi', $nomor)
            ->where(function ($q) use ($kontak) {
                $q->where('pemohon_kontak', $kontak)
                    ->orWhere('pemohon_email', $kontak);
            })
            ->first();

        $tipe = 'sewa';

        if (!$permohonan) {
            // Cari di uji
            $permohonan = PermohonanUji::with(['skrd.sts', 'unit', 'items.jenisUji', 'sertifikat'])
                ->where('nomor_registrasi', $nomor)
                ->where(function ($q) use ($kontak) {
                    $q->where('pemohon_kontak', $kontak)
                        ->orWhere('pemohon_email', $kontak);
                })
                ->first();
            $tipe = 'uji';
        }

        if (!$permohonan) {
            flash('Permohonan tidak ditemukan. Periksa nomor registrasi dan kontak Anda.')->error();
            return back()->withInput();
        }

        $timeline = $this->buildTimeline($permohonan, $tipe);
        $dokumen = $this->dokumenTersedia($permohonan, $tipe);

        return view('frontend.pelacakan.hasil', compact('permohonan', 'tipe', 'timeline', 'dokumen'));
    }

    /**
     * Pelacakan permohonan via login pemohon.
     */
    public function statusSewa(string $id)
    {
        $user = Auth::guard('pemohon')->user();
        $permohonan = PermohonanSewa::with(['skrd.sts', 'alat', 'unit', 'bast', 'perjanjian'])
            ->where('pemohon_user_id', $user->id)
            ->findOrFail($id);

        $tipe = 'sewa';
        $timeline = $this->buildTimeline($permohonan, $tipe);
        $dokumen = $this->dokumenTersedia($permohonan, $tipe);

        return view('frontend.pelacakan.hasil', compact('permohonan', 'tipe', 'timeline', 'dokumen'));
    }

    public function statusUji(string $id)
    {
        $user = Auth::guard('pemohon')->user();
        $permohonan = PermohonanUji::with(['skrd.sts', 'unit', 'items.jenisUji', 'sertifikat'])
            ->where('pemohon_user_id', $user->id)
            ->findOrFail($id);

        $tipe = 'uji';
        $timeline = $this->buildTimeline($permohonan, $tipe);
        $dokumen = $this->dokumenTersedia($permohonan, $tipe);

        return view('frontend.pelacakan.hasil', compact('permohonan', 'tipe', 'timeline', 'dokumen'));
    }

    /**
     * Unduh dokumen (SKRD/TBP/Sertifikat/BAST).
     */
    public function unduh(Request $request, string $jenis, string $id)
    {
        $user = Auth::guard('pemohon')->user();

        switch ($jenis) {
            case 'skrd':
                $skrd = $this->resolveSkrdMilikPemohon($id, $user);
                if (!$skrd) abort(404);
                if ($skrd->file_pdf_path && Storage::disk('public')->exists($skrd->file_pdf_path)) {
                    return Storage::disk('public')->download($skrd->file_pdf_path, 'SKRD-' . str_replace('/', '_', $skrd->nomor_skrd) . '.pdf');
                }
                // Jika PDF belum ada, redirect ke cetak
                $type = $skrd instanceof SewaSkrd ? 'sewa' : 'uji';
                return redirect()->route('laporan.skrd.cetak', [$type, $skrd->id]);

            case 'tbp':
                $tbp = Tbp::findOrFail($id);
                $pembayaran = $tbp->pembayaran;
                if (!$pembayaran) abort(404);
                $skrd = $pembayaran->skrd ?? null;
                if (!$skrd || !$this->pemohonOwnsSkrd($skrd, $user)) abort(403);
                if ($tbp->file_pdf_path && Storage::disk('public')->exists($tbp->file_pdf_path)) {
                    return Storage::disk('public')->download($tbp->file_pdf_path, 'TBP-' . str_replace('/', '_', $tbp->nomor_tbp) . '.pdf');
                }
                return redirect()->route('dokumen.tbp.cetak', $tbp->id);

            case 'sts':
                $sts = Sts::findOrFail($id);
                $skrd = $sts->skrd;
                if (!$skrd || !$this->pemohonOwnsSkrd($skrd, $user)) abort(403);
                if ($sts->file_pdf_path && Storage::disk('public')->exists($sts->file_pdf_path)) {
                    return Storage::disk('public')->download($sts->file_pdf_path, 'STS-' . str_replace('/', '_', $sts->nomor_sts) . '.pdf');
                }
                return redirect()->route('dokumen.sts.cetak', $sts->id);

            case 'sertifikat':
                $sert = \App\Models\Retribusi\SertifikatUji::findOrFail($id);
                $permohonan = $sert->permohonan;
                if (!$permohonan || $permohonan->pemohon_user_id !== $user->id) abort(403);
                if ($sert->file_pdf_path && Storage::disk('public')->exists($sert->file_pdf_path)) {
                    return Storage::disk('public')->download($sert->file_pdf_path, 'Sertifikat-' . $sert->nomor_sertifikat . '.pdf');
                }
                abort(404, 'File sertifikat belum tersedia.');

            case 'bast':
                $bast = \App\Models\Retribusi\SewaBast::findOrFail($id);
                $permohonan = $bast->permohonan;
                if (!$permohonan || $permohonan->pemohon_user_id !== $user->id) abort(403);
                if ($bast->file_pdf_path && Storage::disk('public')->exists($bast->file_pdf_path)) {
                    return Storage::disk('public')->download($bast->file_pdf_path, 'BAST-' . $bast->nomor_bast . '.pdf');
                }
                abort(404, 'File BAST belum tersedia.');

            default:
                abort(404);
        }
    }

    /**
     * Notifikasi pemohon (in-app).
     */
    public function notifikasi()
    {
        $user = Auth::guard('pemohon')->user();
        $notifikasi = NotifikasiPemohon::where('pemohon_user_id', $user->id)
            ->latest('created_at')
            ->paginate(20);

        return view('frontend.pelacakan.notifikasi', compact('notifikasi'));
    }

    public function notifikasiBaca(string $id)
    {
        $user = Auth::guard('pemohon')->user();
        $notif = NotifikasiPemohon::where('pemohon_user_id', $user->id)->findOrFail($id);
        $notif->tandaiDibaca();

        return back();
    }

    // =========================== HELPERS ===========================

    private function buildTimeline($permohonan, string $tipe): array
    {
        $steps = [
            'Diajukan' => ['label' => 'Pengajuan', 'icon' => 'file-text'],
            'Disurvey' => ['label' => 'Survey Lapangan', 'icon' => 'search'],
            'SKRD_Terbit' => ['label' => 'SKRD Terbit', 'icon' => 'file-plus'],
            'Diverifikasi' => ['label' => 'Verifikasi', 'icon' => 'check-circle'],
            'Disetujui_PA' => ['label' => 'Persetujuan PA', 'icon' => 'award'],
            'Dibayar' => ['label' => 'Pembayaran', 'icon' => 'credit-card'],
        ];

        if ($tipe === 'uji') {
            $steps['Pengujian'] = ['label' => 'Pengujian', 'icon' => 'activity'];
        }

        $steps['Selesai'] = ['label' => 'Selesai', 'icon' => 'flag'];

        $statusCurrent = $permohonan->status;
        $statusOrder = array_keys($steps);
        $posisi = array_search($statusCurrent, $statusOrder);

        $timeline = [];
        foreach ($steps as $status => $info) {
            $idx = array_search($status, $statusOrder);
            $done = $posisi !== false && $idx <= $posisi;
            $timeline[] = [
                'status' => $status,
                'label' => $info['label'],
                'icon' => $info['icon'],
                'done' => $done,
                'current' => $status === $statusCurrent,
            ];
        }

        return $timeline;
    }

    private function dokumenTersedia($permohonan, string $tipe): array
    {
        $docs = [];
        $status = $permohonan->status;
        $statusOrder = ['Diajukan', 'Disurvey', 'SKRD_Terbit', 'Diverifikasi', 'Disetujui_PA', 'Dibayar', 'Pengujian', 'Selesai'];
        $posisi = array_search($status, $statusOrder);

        // SKRD tersedia setelah SKRD_Terbit
        if ($posisi >= 2 && $permohonan->skrd) {
            $docs[] = [
                'jenis' => 'skrd',
                'label' => 'SKRD - ' . ($permohonan->skrd->nomor_skrd ?? ''),
                'id' => $permohonan->skrd->id,
            ];

            // STS
            if ($permohonan->skrd->sts) {
                $docs[] = [
                    'jenis' => 'sts',
                    'label' => 'STS - ' . $permohonan->skrd->sts->nomor_sts,
                    'id' => $permohonan->skrd->sts->id,
                ];
            }
        }

        // TBP tersedia setelah Dibayar
        if ($posisi >= 5 && $permohonan->skrd) {
            $pembayaranValid = $permohonan->skrd->pembayaran->where('status', 'valid')->first();
            if ($pembayaranValid && $pembayaranValid->tbp) {
                $docs[] = [
                    'jenis' => 'tbp',
                    'label' => 'TBP - ' . $pembayaranValid->tbp->nomor_tbp,
                    'id' => $pembayaranValid->tbp->id,
                ];
            }
        }

        // Sertifikat (uji) setelah Selesai
        if ($tipe === 'uji' && $status === 'Selesai' && $permohonan->sertifikat) {
            $docs[] = [
                'jenis' => 'sertifikat',
                'label' => 'Sertifikat Uji - ' . ($permohonan->sertifikat->nomor_sertifikat ?? ''),
                'id' => $permohonan->sertifikat->id,
            ];
        }

        // BAST (sewa) setelah Dibayar/Selesai
        if ($tipe === 'sewa' && $posisi >= 5 && $permohonan->bast && $permohonan->bast->isNotEmpty()) {
            $bast = $permohonan->bast->last();
            $docs[] = [
                'jenis' => 'bast',
                'label' => 'BAST - ' . ($bast->nomor_bast ?? ''),
                'id' => $bast->id,
            ];
        }

        return $docs;
    }

    private function resolveSkrdMilikPemohon(string $id, $user)
    {
        $skrd = SewaSkrd::with('permohonan')->find($id);
        if ($skrd && $skrd->permohonan && $skrd->permohonan->pemohon_user_id === $user->id) {
            return $skrd;
        }
        $skrd = UjiSkrd::with('permohonan')->find($id);
        if ($skrd && $skrd->permohonan && $skrd->permohonan->pemohon_user_id === $user->id) {
            return $skrd;
        }
        return null;
    }

    private function pemohonOwnsSkrd($skrd, $user): bool
    {
        $permohonan = $skrd->permohonan ?? null;
        return $permohonan && $permohonan->pemohon_user_id === $user->id;
    }
}
