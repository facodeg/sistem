<?php

namespace App\Http\Controllers\Admin\Retribusi;

use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Controller;
use App\Models\Retribusi\JadwalUji;
use App\Models\Retribusi\JenisUji;
use App\Services\Retribusi\PenjadwalanService;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Penjadwalan & kapasitas laboratorium (Req 6).
 */
class JadwalLabController extends Controller
{
    private string $viewPath = 'backend.menu.lab.';

    public function __construct(private PenjadwalanService $penjadwalan)
    {
    }

    public function index(Request $request)
    {
        $jenisId = $request->get('jenis_uji_id');
        $jenisList = JenisUji::where('is_active', true)->orderBy('nama_uji')->get();
        $jenisSelected = $jenisId ? JenisUji::find($jenisId) : $jenisList->first();

        return view($this->viewPath . 'jadwal_lab', [
            'title' => 'JADWAL & KAPASITAS LABORATORIUM',
            'menus' => (new HomeAdminController)->menus(),
            'jenisList' => $jenisList,
            'jenisSelected' => $jenisSelected,
        ]);
    }

    /** Event JSON untuk FullCalendar: beban terjadwal per hari. */
    public function events(Request $request)
    {
        $query = JadwalUji::with('jenisUji')->whereIn('status', JadwalUji::STATUS_AKTIF);

        if ($jenisId = $request->get('jenis_uji_id')) {
            $query->where('jenis_uji_id', $jenisId);
        }
        if ($start = $request->get('start')) {
            $query->whereDate('tanggal_uji', '>=', $start);
        }
        if ($end = $request->get('end')) {
            $query->whereDate('tanggal_uji', '<=', $end);
        }

        $events = $query->get()->map(fn (JadwalUji $j) => [
            'id' => $j->id,
            'title' => ($j->jenisUji->kode_uji ?? '') . ' — ' . $j->jumlah_sampel . ' sampel',
            'start' => $j->tanggal_uji?->toDateString(),
            'backgroundColor' => $this->warnaStatus($j->status),
            'borderColor' => $this->warnaStatus($j->status),
            'extendedProps' => [
                'status' => $j->status,
                'prioritas' => $j->prioritas,
                'jenis' => $j->jenisUji->nama_uji ?? '-',
            ],
        ]);

        return response()->json($events);
    }

    /** AJAX: cek kapasitas lab pada tanggal tertentu. */
    public function cekKapasitas(Request $request)
    {
        $request->validate([
            'jenis_uji_id' => 'required|integer|exists:m_jenis_uji,id',
            'tanggal_uji' => 'required|date',
            'jumlah_sampel' => 'nullable|integer|min:1',
        ]);

        $hasil = $this->penjadwalan->cekKapasitasLab(
            (int) $request->jenis_uji_id,
            $request->tanggal_uji,
            (int) ($request->jumlah_sampel ?? 1)
        );

        $pesan = $hasil['tak_terbatas']
            ? 'Kapasitas tidak dibatasi.'
            : ($hasil['tersedia']
                ? 'Tersedia. Sisa kuota: ' . $hasil['sisa'] . ' sampel.'
                : 'Kuota penuh. Saran tanggal terdekat: ' . ($hasil['saran_tanggal'] ?? 'tidak tersedia dalam 60 hari'));

        return response()->json($hasil + ['pesan' => $pesan]);
    }

    private function warnaStatus(string $status): string
    {
        return match ($status) {
            'terjadwal' => '#0d6efd',
            'proses' => '#fd7e14',
            'selesai' => '#198754',
            'batal' => '#6c757d',
            default => '#6c757d',
        };
    }
}
