<?php

namespace App\Http\Controllers\Admin\Retribusi;

use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Controller;
use App\Models\Retribusi\AlatBerat;
use App\Models\Retribusi\PermohonanSewa;
use Carbon\Carbon;
use Illuminate\Http\Request;

class JadwalAlatController extends Controller
{
    private $viewPath = 'backend.menu.sewa.';

    public function index(Request $request)
    {
        $alatId = $request->get('alat_id');
        $alatList = AlatBerat::where('status', '!=', 'nonaktif')->orderBy('nama')->get();
        $alatSelected = $alatId ? AlatBerat::find($alatId) : $alatList->first();

        $data = [
            'title' => 'JADWAL & KAPASITAS ALAT BERAT',
            'menus' => (new HomeAdminController)->menus(),
            'alatList' => $alatList,
            'alatSelected' => $alatSelected,
        ];
        return view($this->viewPath . 'jadwal_alat', $data);
    }

    /**
     * Endpoint JSON event untuk FullCalendar.
     * ?alat_id=xx&start=YYYY-MM-DD&end=YYYY-MM-DD
     */
    public function events(Request $request)
    {
        $query = PermohonanSewa::with('alat')
            ->whereIn('status', PermohonanSewa::STATUS_OCCUPYING);

        if ($alatId = $request->get('alat_id')) {
            $query->where('alat_berat_id', $alatId);
        }

        if ($start = $request->get('start')) {
            $query->whereDate('tanggal_selesai', '>=', $start);
        }
        if ($end = $request->get('end')) {
            $query->whereDate('tanggal_mulai', '<=', $end);
        }

        $events = $query->get()->map(function (PermohonanSewa $p) {
            return [
                'id' => $p->id,
                'title' => $p->pemohon_nama . ' — ' . ($p->alat->kode_alat ?? ''),
                'start' => $p->tanggal_mulai?->toDateString(),
                'end' => $p->tanggal_selesai?->copy()->addDay()->toDateString(),
                'backgroundColor' => $this->warnaStatus($p->status),
                'borderColor' => $this->warnaStatus($p->status),
                'url' => route('permohonan-sewa.show', $p->id),
                'extendedProps' => [
                    'nomor_registrasi' => $p->nomor_registrasi,
                    'status' => $p->status,
                    'alat' => $p->alat->nama ?? '-',
                    'lokasi' => $p->lokasi_pakai,
                ],
            ];
        });

        return response()->json($events);
    }

    /**
     * Endpoint AJAX deteksi konflik realtime — dipakai di form permohonan.
     */
    public function cekBentrok(Request $request)
    {
        $request->validate([
            'alat_berat_id' => 'required|integer|exists:m_alat_berat,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'exclude_id' => 'nullable|integer',
        ]);

        $konflik = PermohonanSewa::checkConflict(
            (int) $request->alat_berat_id,
            $request->tanggal_mulai,
            $request->tanggal_selesai,
            $request->exclude_id ? (int) $request->exclude_id : null
        );

        if ($konflik->isEmpty()) {
            return response()->json([
                'bentrok' => false,
                'pesan' => 'Alat tersedia pada rentang tanggal tersebut.',
            ]);
        }

        return response()->json([
            'bentrok' => true,
            'pesan' => 'Alat bentrok dengan ' . $konflik->count() . ' permohonan lain.',
            'konflik' => $konflik->map(fn($k) => [
                'nomor_registrasi' => $k->nomor_registrasi,
                'pemohon' => $k->pemohon_nama,
                'mulai' => $k->tanggal_mulai?->format('d-m-Y'),
                'selesai' => $k->tanggal_selesai?->format('d-m-Y'),
                'status' => $k->status,
            ]),
        ]);
    }

    private function warnaStatus(string $status): string
    {
        return match ($status) {
            'Diajukan' => '#6c757d',
            'Disurvey' => '#17a2b8',
            'SKRD_Terbit' => '#0d6efd',
            'Diverifikasi' => '#6f42c1',
            'Disetujui_PA' => '#fd7e14',
            'Dibayar' => '#198754',
            default => '#6c757d',
        };
    }
}
