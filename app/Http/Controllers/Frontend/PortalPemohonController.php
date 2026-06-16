<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Retribusi\PermohonanSewa;
use App\Models\Retribusi\PermohonanUji;
use App\Models\Retribusi\SertifikatUji;
use App\Models\Retribusi\SewaSkrd;
use App\Models\Retribusi\UjiSkrd;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PortalPemohonController extends Controller
{
    private $viewPath = 'frontend.retribusi.';

    /**
     * Landing halaman cek status.
     */
    public function index()
    {
        return view($this->viewPath . 'cek_status');
    }

    /**
     * Proses cek status: cari permohonan berdasarkan nomor registrasi + 4 digit kontak terakhir.
     * Pakai 4 digit kontak sebagai verifikasi ringan agar tidak bisa brute-force pakai nomor reg saja.
     */
    public function cekStatus(Request $request)
    {
        $request->validate([
            'nomor_registrasi' => 'required|string|max:40',
            'kontak_4digit' => 'required|string|size:4',
        ]);

        $nomor = trim($request->nomor_registrasi);
        $last4 = trim($request->kontak_4digit);

        $permohonan = null;
        $layanan = null;

        // Coba cari di Permohonan Sewa
        $ps = PermohonanSewa::with([
            'alat',
            'unit',
            'skrd.pembayaran.tbp',
            'skrd.sts',
            'skrd.verifikasi',
            'bast',
            'beritaAcaraSurvey',
        ])->where('nomor_registrasi', $nomor)->first();

        if ($ps) {
            $kontak = preg_replace('/\D/', '', $ps->pemohon_kontak ?? '');
            if (substr($kontak, -4) === $last4) {
                $permohonan = $ps;
                $layanan = 'A';
            }
        }

        if (!$permohonan) {
            $pu = PermohonanUji::with([
                'unit',
                'items.jenisUji',
                'skrd.pembayaran.tbp',
                'skrd.sts',
                'skrd.verifikasi',
                'sertifikat',
                'beritaAcaraSurvey',
            ])->where('nomor_registrasi', $nomor)->first();

            if ($pu) {
                $kontak = preg_replace('/\D/', '', $pu->pemohon_kontak ?? '');
                if (substr($kontak, -4) === $last4) {
                    $permohonan = $pu;
                    $layanan = 'B';
                }
            }
        }

        if (!$permohonan) {
            return back()->withInput()->with('not_found',
                'Permohonan tidak ditemukan. Pastikan nomor registrasi & 4 digit kontak terakhir benar.');
        }

        return view($this->viewPath . 'hasil_status', [
            'permohonan' => $permohonan,
            'layanan' => $layanan,
            'layananLabel' => $layanan === 'A' ? 'Sewa Alat Berat' : 'Pengujian Material',
        ]);
    }

    /**
     * Unduh TBP PDF untuk publik (tanpa login) — verifikasi pakai nomor_registrasi + last4 kontak.
     */
    public function unduhTbp(Request $request, string $nomor, string $tbpId)
    {
        $last4 = $request->query('v');
        if (!$last4) abort(403, 'Kode verifikasi wajib.');

        $permohonan = $this->findPermohonanByVerification($nomor, $last4);
        if (!$permohonan) abort(404);

        $tbp = \App\Models\Retribusi\Tbp::find($tbpId);
        if (!$tbp) abort(404);

        // pastikan tbp ini memang milik permohonan tersebut
        $tbp->loadMorph('pembayaran', [
            \App\Models\Retribusi\SewaPembayaran::class => ['skrd.permohonan.alat', 'pencatat'],
            \App\Models\Retribusi\UjiPembayaran::class => ['skrd.permohonan', 'pencatat'],
        ]);
        $bayar = $tbp->pembayaran;
        $skrd = $bayar->skrd ?? null;
        if (!$skrd || $skrd->permohonan_id !== $permohonan->id) abort(403);

        $layanan = $tbp->pembayaran_type === \App\Models\Retribusi\SewaPembayaran::class ? 'Sewa Alat Berat' : 'Pengujian Material';
        $pdf = Pdf::loadView('backend.menu.dokumen.pdf.tbp', [
            'tbp' => $tbp,
            'layanan' => $layanan,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('TBP-' . str_replace('/', '_', $tbp->nomor_tbp) . '.pdf');
    }

    /**
     * Unduh Sertifikat Uji PDF untuk publik.
     */
    public function unduhSertifikat(Request $request, string $nomor, string $sertifikatId)
    {
        $last4 = $request->query('v');
        if (!$last4) abort(403);

        $permohonan = $this->findPermohonanByVerification($nomor, $last4);
        if (!$permohonan || !($permohonan instanceof PermohonanUji)) abort(404);

        $sert = SertifikatUji::with('permohonan.items.jenisUji', 'penerbit')->find($sertifikatId);
        if (!$sert || $sert->permohonan_id !== $permohonan->id) abort(403);

        $pdf = Pdf::loadView('backend.menu.laporan.pdf.skrd', [
            // reuse template seperti SKRD sederhana (bisa bikin template terpisah nanti)
            'skrd' => null,
        ])->setPaper('a4', 'portrait');

        // Tandai sertifikat sudah diunduh oleh pemohon
        if (!$sert->diunduh_pada) {
            $sert->update([
                'diunduh_pada' => now(),
                'diunduh_oleh_id' => null,
            ]);
        }

        // Render template sertifikat existing via view-only page
        $pdfSert = Pdf::loadView($this->viewPath . 'pdf_sertifikat', [
            'sertifikat' => $sert,
            'permohonan' => $permohonan,
        ])->setPaper('a4', 'portrait');

        return $pdfSert->stream('Sertifikat-' . str_replace('/', '_', $sert->nomor_sertifikat) . '.pdf');
    }

    /**
     * Cetak SKRD dari portal pemohon.
     */
    public function unduhSkrd(Request $request, string $nomor)
    {
        $last4 = $request->query('v');
        if (!$last4) abort(403);

        $permohonan = $this->findPermohonanByVerification($nomor, $last4);
        if (!$permohonan || !$permohonan->skrd) abort(404);

        $skrd = $permohonan->skrd;
        $layanan = $permohonan instanceof PermohonanSewa ? 'Sewa Alat Berat' : 'Pengujian Material';
        $type = $permohonan instanceof PermohonanSewa ? 'sewa' : 'uji';

        if ($type === 'sewa') {
            $skrd->load('permohonan.alat', 'permohonan.unit');
        } else {
            $skrd->load('permohonan.items.jenisUji', 'permohonan.unit');
        }

        $pdf = Pdf::loadView('backend.menu.laporan.pdf.skrd', [
            'skrd' => $skrd,
            'layanan' => $layanan,
            'type' => $type,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('SKRD-' . str_replace('/', '_', $skrd->nomor_skrd) . '.pdf');
    }

    private function findPermohonanByVerification(string $nomor, string $last4)
    {
        foreach ([
            PermohonanSewa::class,
            PermohonanUji::class,
        ] as $class) {
            $p = $class::where('nomor_registrasi', $nomor)->first();
            if (!$p) continue;
            $kontak = preg_replace('/\D/', '', $p->pemohon_kontak ?? '');
            if (substr($kontak, -4) === $last4) {
                if ($class === PermohonanSewa::class) {
                    $p->load('skrd', 'alat');
                } else {
                    $p->load('skrd', 'items.jenisUji', 'sertifikat');
                }
                return $p;
            }
        }
        return null;
    }
}
