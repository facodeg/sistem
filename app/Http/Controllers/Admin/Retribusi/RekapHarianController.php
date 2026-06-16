<?php

namespace App\Http\Controllers\Admin\Retribusi;

use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Controller;
use App\Models\Retribusi\SewaPembayaran;
use App\Models\Retribusi\UjiPembayaran;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RekapHarianController extends Controller
{
    private $viewPath = 'backend.menu.transaksi.';

    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal', Carbon::today()->toDateString());
        $date = Carbon::parse($tanggal);

        $sewa = SewaPembayaran::with(['skrd.permohonan.alat', 'skrd.permohonan.unit', 'pencatat', 'tbp'])
            ->where('status', 'valid')
            ->whereDate('tanggal_bayar', $date)
            ->orderBy('tanggal_bayar')
            ->get();

        $uji = UjiPembayaran::with(['skrd.permohonan.unit', 'pencatat', 'tbp'])
            ->where('status', 'valid')
            ->whereDate('tanggal_bayar', $date)
            ->orderBy('tanggal_bayar')
            ->get();

        $rows = collect();
        foreach ($sewa as $b) {
            $rows->push([
                'waktu' => $b->tanggal_bayar,
                'layanan' => 'A · Sewa Alat Berat',
                'nomor_skrd' => $b->skrd->nomor_skrd ?? '-',
                'nomor_tbp' => $b->tbp->nomor_tbp ?? '-',
                'pemohon' => $b->skrd->permohonan->pemohon_nama ?? '-',
                'unit' => $b->skrd->permohonan->unit->name ?? '-',
                'kanal' => $b->kanal,
                'referensi' => $b->nomor_referensi,
                'jumlah' => (int) $b->jumlah_bayar,
                'pencatat' => $b->pencatat->nama ?? '-',
            ]);
        }
        foreach ($uji as $b) {
            $rows->push([
                'waktu' => $b->tanggal_bayar,
                'layanan' => 'B · Pengujian Material',
                'nomor_skrd' => $b->skrd->nomor_skrd ?? '-',
                'nomor_tbp' => $b->tbp->nomor_tbp ?? '-',
                'pemohon' => $b->skrd->permohonan->pemohon_nama ?? '-',
                'unit' => $b->skrd->permohonan->unit->name ?? '-',
                'kanal' => $b->kanal,
                'referensi' => $b->nomor_referensi,
                'jumlah' => (int) $b->jumlah_bayar,
                'pencatat' => $b->pencatat->nama ?? '-',
            ]);
        }
        $rows = $rows->sortBy('waktu')->values();

        // Rekap per kanal
        $perKanal = $rows->groupBy('kanal')->map(fn($g) => [
            'kanal' => $g->first()['kanal'],
            'count' => $g->count(),
            'total' => $g->sum('jumlah'),
        ])->values();

        return view($this->viewPath . 'rekap_harian', [
            'title' => 'REKAP HARIAN PENERIMAAN',
            'menus' => (new HomeAdminController)->menus(),
            'tanggal' => $tanggal,
            'rows' => $rows,
            'totalSewa' => $sewa->sum('jumlah_bayar'),
            'totalUji' => $uji->sum('jumlah_bayar'),
            'totalAll' => $rows->sum('jumlah'),
            'perKanal' => $perKanal,
        ]);
    }
}
