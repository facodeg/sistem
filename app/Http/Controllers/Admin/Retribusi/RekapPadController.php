<?php

namespace App\Http\Controllers\Admin\Retribusi;

use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Controller;
use App\Models\Retribusi\SewaPembayaran;
use App\Models\Retribusi\UjiPembayaran;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RekapPadController extends Controller
{
    private $viewPath = 'backend.menu.transaksi.';

    public function index(Request $request)
    {
        $dari = $request->get('dari') ?: Carbon::now()->startOfYear()->toDateString();
        $sampai = $request->get('sampai') ?: Carbon::now()->toDateString();

        $from = Carbon::parse($dari)->startOfDay();
        $to = Carbon::parse($sampai)->endOfDay();

        // Hanya pembayaran berstatus valid yang masuk PAD
        $sewa = SewaPembayaran::with(['skrd.permohonan.unit', 'skrd.permohonan.alat'])
            ->where('status', 'valid')
            ->whereBetween('tanggal_bayar', [$from, $to])
            ->get();

        $uji = UjiPembayaran::with(['skrd.permohonan.unit'])
            ->where('status', 'valid')
            ->whereBetween('tanggal_bayar', [$from, $to])
            ->get();

        // Total per layanan
        $totalSewa = (int) $sewa->sum('jumlah_bayar');
        $totalUji = (int) $uji->sum('jumlah_bayar');
        $totalPAD = $totalSewa + $totalUji;

        // Rekap per UPT (by unit name)
        $perUnit = collect();
        foreach ($sewa as $bay) {
            $unit = $bay->skrd->permohonan->unit->name ?? 'Belum ada unit';
            $key = $unit;
            $prev = $perUnit->get($key, ['unit' => $unit, 'sewa' => 0, 'uji' => 0, 'total' => 0]);
            $prev['sewa'] += (int) $bay->jumlah_bayar;
            $prev['total'] += (int) $bay->jumlah_bayar;
            $perUnit->put($key, $prev);
        }
        foreach ($uji as $bay) {
            $unit = $bay->skrd->permohonan->unit->name ?? 'Belum ada unit';
            $key = $unit;
            $prev = $perUnit->get($key, ['unit' => $unit, 'sewa' => 0, 'uji' => 0, 'total' => 0]);
            $prev['uji'] += (int) $bay->jumlah_bayar;
            $prev['total'] += (int) $bay->jumlah_bayar;
            $perUnit->put($key, $prev);
        }
        $perUnit = $perUnit->sortByDesc('total')->values();

        // Rekap per bulan
        $perBulan = [];
        $cursor = $from->copy()->startOfMonth();
        $end = $to->copy()->endOfMonth();
        while ($cursor <= $end) {
            $key = $cursor->format('Y-m');
            $perBulan[$key] = [
                'bulan' => $cursor->translatedFormat('F Y'),
                'key' => $key,
                'sewa' => 0,
                'uji' => 0,
                'total' => 0,
            ];
            $cursor->addMonth();
        }
        foreach ($sewa as $bay) {
            $k = Carbon::parse($bay->tanggal_bayar)->format('Y-m');
            if (isset($perBulan[$k])) {
                $perBulan[$k]['sewa'] += (int) $bay->jumlah_bayar;
                $perBulan[$k]['total'] += (int) $bay->jumlah_bayar;
            }
        }
        foreach ($uji as $bay) {
            $k = Carbon::parse($bay->tanggal_bayar)->format('Y-m');
            if (isset($perBulan[$k])) {
                $perBulan[$k]['uji'] += (int) $bay->jumlah_bayar;
                $perBulan[$k]['total'] += (int) $bay->jumlah_bayar;
            }
        }
        $perBulan = collect(array_values($perBulan));

        // Transaksi detail
        $transaksi = collect();
        foreach ($sewa as $bay) {
            $transaksi->push([
                'tanggal' => $bay->tanggal_bayar,
                'layanan' => 'Sewa Alat Berat',
                'nomor_skrd' => $bay->skrd->nomor_skrd ?? '-',
                'pemohon' => $bay->skrd->permohonan->pemohon_nama ?? '-',
                'unit' => $bay->skrd->permohonan->unit->name ?? '-',
                'kanal' => $bay->kanal,
                'jumlah' => (int) $bay->jumlah_bayar,
            ]);
        }
        foreach ($uji as $bay) {
            $transaksi->push([
                'tanggal' => $bay->tanggal_bayar,
                'layanan' => 'Pengujian Material',
                'nomor_skrd' => $bay->skrd->nomor_skrd ?? '-',
                'pemohon' => $bay->skrd->permohonan->pemohon_nama ?? '-',
                'unit' => $bay->skrd->permohonan->unit->name ?? '-',
                'kanal' => $bay->kanal,
                'jumlah' => (int) $bay->jumlah_bayar,
            ]);
        }
        $transaksi = $transaksi->sortByDesc('tanggal')->values();

        $data = [
            'title' => 'REKAP PAD — TRANSAKSI & KEUANGAN',
            'menus' => (new HomeAdminController)->menus(),
            'dari' => $dari,
            'sampai' => $sampai,
            'totalSewa' => $totalSewa,
            'totalUji' => $totalUji,
            'totalPAD' => $totalPAD,
            'jumlahTransaksi' => $sewa->count() + $uji->count(),
            'perUnit' => $perUnit,
            'perBulan' => $perBulan,
            'transaksi' => $transaksi,
        ];
        return view($this->viewPath . 'rekap_index', $data);
    }
}
