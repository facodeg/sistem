<?php

namespace App\Http\Controllers\Admin\Retribusi;

use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Controller;
use App\Models\Retribusi\BeritaAcaraSurvey;
use App\Models\Retribusi\SewaPembayaran;
use App\Models\Retribusi\SewaSkrd;
use App\Models\Retribusi\Sts;
use App\Models\Retribusi\Tbp;
use App\Models\Retribusi\UjiPembayaran;
use App\Models\Retribusi\UjiSkrd;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class DokumenRetribusiController extends Controller
{
    private $viewPath = 'backend.menu.dokumen.';

    // ================= STS =================
    public function stsIndex()
    {
        $rows = Sts::with([])->orderByDesc('tanggal_terbit')->paginate(25);
        // Eager load target polymorphic via loadMorph
        $rows->loadMorph('skrd', [
            SewaSkrd::class => ['permohonan.alat'],
            UjiSkrd::class => ['permohonan'],
        ]);

        return view($this->viewPath . 'sts_index', [
            'title' => 'DAFTAR STS — Surat Tanda Setoran',
            'menus' => (new HomeAdminController)->menus(),
            'models' => $rows,
        ]);
    }

    public function stsShow(string $id)
    {
        $sts = Sts::findOrFail($id);
        $sts->loadMorph('skrd', [
            SewaSkrd::class => ['permohonan.alat', 'permohonan.unit'],
            UjiSkrd::class => ['permohonan.unit'],
        ]);

        return view($this->viewPath . 'sts_show', [
            'title' => 'DETAIL STS',
            'menus' => (new HomeAdminController)->menus(),
            'model' => $sts,
        ]);
    }

    public function stsCetak(string $id)
    {
        $sts = Sts::findOrFail($id);
        $sts->loadMorph('skrd', [
            SewaSkrd::class => ['permohonan.alat', 'permohonan.unit'],
            UjiSkrd::class => ['permohonan.unit'],
        ]);

        $layanan = $sts->skrd_type === SewaSkrd::class ? 'Sewa Alat Berat' : 'Pengujian Material';
        $pdf = Pdf::loadView($this->viewPath . 'pdf.sts', [
            'sts' => $sts,
            'layanan' => $layanan,
        ])->setPaper('a4', 'portrait');
        return $pdf->stream('STS-' . str_replace('/', '_', $sts->nomor_sts) . '.pdf');
    }

    // ================= TBP =================
    public function tbpIndex()
    {
        $rows = Tbp::with('penerbit')->orderByDesc('tanggal_terbit')->paginate(25);
        $rows->loadMorph('pembayaran', [
            SewaPembayaran::class => ['skrd.permohonan.alat'],
            UjiPembayaran::class => ['skrd.permohonan'],
        ]);

        return view($this->viewPath . 'tbp_index', [
            'title' => 'DAFTAR TBP — Tanda Bukti Pembayaran',
            'menus' => (new HomeAdminController)->menus(),
            'models' => $rows,
        ]);
    }

    public function tbpShow(string $id)
    {
        $tbp = Tbp::findOrFail($id);
        $tbp->loadMorph('pembayaran', [
            SewaPembayaran::class => ['skrd.permohonan.alat', 'pencatat'],
            UjiPembayaran::class => ['skrd.permohonan', 'pencatat'],
        ]);

        return view($this->viewPath . 'tbp_show', [
            'title' => 'DETAIL TBP',
            'menus' => (new HomeAdminController)->menus(),
            'model' => $tbp,
        ]);
    }

    public function tbpCetak(string $id)
    {
        $tbp = Tbp::findOrFail($id);
        $tbp->loadMorph('pembayaran', [
            SewaPembayaran::class => ['skrd.permohonan.alat', 'pencatat'],
            UjiPembayaran::class => ['skrd.permohonan', 'pencatat'],
        ]);

        $layanan = $tbp->pembayaran_type === SewaPembayaran::class ? 'Sewa Alat Berat' : 'Pengujian Material';
        $pdf = Pdf::loadView($this->viewPath . 'pdf.tbp', [
            'tbp' => $tbp,
            'layanan' => $layanan,
        ])->setPaper('a4', 'portrait');
        return $pdf->stream('TBP-' . str_replace('/', '_', $tbp->nomor_tbp) . '.pdf');
    }

    // ================= BAS =================
    public function basIndex()
    {
        $rows = BeritaAcaraSurvey::with('surveyor')->orderByDesc('tanggal_survey')->paginate(25);
        $rows->loadMorph('permohonan', [
            \App\Models\Retribusi\PermohonanSewa::class => ['alat', 'unit'],
            \App\Models\Retribusi\PermohonanUji::class => ['unit'],
        ]);

        return view($this->viewPath . 'bas_index', [
            'title' => 'DAFTAR BERITA ACARA SURVEY',
            'menus' => (new HomeAdminController)->menus(),
            'models' => $rows,
        ]);
    }

    public function basShow(string $id)
    {
        $bas = BeritaAcaraSurvey::findOrFail($id);
        $bas->loadMorph('permohonan', [
            \App\Models\Retribusi\PermohonanSewa::class => ['alat', 'unit'],
            \App\Models\Retribusi\PermohonanUji::class => ['items.jenisUji', 'unit'],
        ]);

        return view($this->viewPath . 'bas_show', [
            'title' => 'DETAIL BERITA ACARA SURVEY',
            'menus' => (new HomeAdminController)->menus(),
            'model' => $bas,
        ]);
    }

    public function basCetak(string $id)
    {
        $bas = BeritaAcaraSurvey::findOrFail($id);
        $bas->loadMorph('permohonan', [
            \App\Models\Retribusi\PermohonanSewa::class => ['alat', 'unit'],
            \App\Models\Retribusi\PermohonanUji::class => ['items.jenisUji', 'unit'],
        ]);

        $layanan = $bas->permohonan_type === \App\Models\Retribusi\PermohonanSewa::class
            ? 'Sewa Alat Berat' : 'Pengujian Material';
        $pdf = Pdf::loadView($this->viewPath . 'pdf.bas', [
            'bas' => $bas,
            'layanan' => $layanan,
        ])->setPaper('a4', 'portrait');
        return $pdf->stream('BAS-' . str_replace('/', '_', $bas->nomor_bas) . '.pdf');
    }
}
