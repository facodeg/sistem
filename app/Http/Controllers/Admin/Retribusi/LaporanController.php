<?php

namespace App\Http\Controllers\Admin\Retribusi;

use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Controller;
use App\Models\Retribusi\AlatBerat;
use App\Models\Retribusi\JenisUji;
use App\Models\Retribusi\PermohonanSewa;
use App\Models\Retribusi\PermohonanUji;
use App\Models\Retribusi\SewaPembayaran;
use App\Models\Retribusi\SewaSkrd;
use App\Models\Retribusi\UjiPembayaran;
use App\Models\Retribusi\UjiSkrd;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    private $viewPath = 'backend.menu.laporan.';

    // ================================================
    // 1. LAPORAN PERMOHONAN
    // ================================================
    public function permohonan(Request $request)
    {
        [$from, $to] = $this->periode($request);
        $layanan = $request->get('layanan', 'semua'); // semua | A | B
        $status = $request->get('status');

        $rows = collect();

        if (in_array($layanan, ['semua', 'A'])) {
            $q = PermohonanSewa::with(['alat', 'unit', 'skrd'])
                ->whereBetween('tanggal_pengajuan', [$from, $to]);
            if ($status) $q->where('status', $status);
            foreach ($q->get() as $p) {
                $rows->push([
                    'layanan' => 'A',
                    'layanan_label' => 'Sewa Alat Berat',
                    'tanggal' => $p->tanggal_pengajuan,
                    'nomor_reg' => $p->nomor_registrasi,
                    'pemohon' => $p->pemohon_nama,
                    'unit' => $p->unit->name ?? '-',
                    'detail' => $p->alat->nama ?? '-',
                    'nilai_skrd' => (int) ($p->skrd->total_rupiah ?? 0),
                    'status' => $p->status,
                ]);
            }
        }

        if (in_array($layanan, ['semua', 'B'])) {
            $q = PermohonanUji::with(['unit', 'skrd', 'items'])
                ->whereBetween('tanggal_pengajuan', [$from, $to]);
            if ($status) $q->where('status', $status);
            foreach ($q->get() as $p) {
                $rows->push([
                    'layanan' => 'B',
                    'layanan_label' => 'Pengujian Material',
                    'tanggal' => $p->tanggal_pengajuan,
                    'nomor_reg' => $p->nomor_registrasi,
                    'pemohon' => $p->pemohon_nama,
                    'unit' => $p->unit->name ?? '-',
                    'detail' => $p->items->count() . ' jenis uji / ' . $p->items->sum('jumlah_sampel') . ' sampel',
                    'nilai_skrd' => (int) ($p->skrd->total_rupiah ?? 0),
                    'status' => $p->status,
                ]);
            }
        }

        $rows = $rows->sortByDesc('tanggal')->values();

        if ($request->get('export') === 'csv') {
            return $this->exportCsv('laporan_permohonan', [
                'Tanggal', 'Layanan', 'Nomor Reg', 'Pemohon', 'Unit', 'Detail', 'Nilai SKRD', 'Status',
            ], $rows->map(fn($r) => [
                Carbon::parse($r['tanggal'])->format('Y-m-d H:i'),
                $r['layanan_label'],
                $r['nomor_reg'],
                $r['pemohon'],
                $r['unit'],
                $r['detail'],
                $r['nilai_skrd'],
                $r['status'],
            ]));
        }

        // Agregat
        $byStatus = $rows->groupBy('status')->map(fn($g) => $g->count());
        $byLayanan = [
            'A' => $rows->where('layanan', 'A')->count(),
            'B' => $rows->where('layanan', 'B')->count(),
        ];

        return view($this->viewPath . 'permohonan', [
            'title' => 'LAPORAN PERMOHONAN',
            'menus' => (new HomeAdminController)->menus(),
            'rows' => $rows,
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'layanan' => $layanan,
            'status' => $status,
            'byStatus' => $byStatus,
            'byLayanan' => $byLayanan,
            'total' => $rows->sum('nilai_skrd'),
            'statusOptions' => $this->statusOptions(),
        ]);
    }

    // ================================================
    // 2. LAPORAN TUNGGAKAN SKRD
    // ================================================
    public function tunggakan(Request $request)
    {
        $today = Carbon::today();
        $rows = collect();

        $sewaSkrd = SewaSkrd::with('permohonan.alat', 'permohonan.unit')
            ->whereIn('status_skrd', ['terbit', 'kedaluwarsa'])
            ->get();

        foreach ($sewaSkrd as $s) {
            $rows->push($this->buildTunggakanRow($s, 'A', 'Sewa Alat Berat', $today, [
                'detail' => $s->permohonan->alat->nama ?? '-',
            ]));
        }

        $ujiSkrd = UjiSkrd::with('permohonan.unit', 'permohonan.items')
            ->whereIn('status_skrd', ['terbit', 'kedaluwarsa'])
            ->get();

        foreach ($ujiSkrd as $s) {
            $rows->push($this->buildTunggakanRow($s, 'B', 'Pengujian Material', $today, [
                'detail' => $s->permohonan->nama_proyek ?? ($s->permohonan->items->count() . ' item uji'),
            ]));
        }

        $rows = $rows->sortByDesc('hari_tunggak')->values();

        if ($request->get('export') === 'csv') {
            return $this->exportCsv('laporan_tunggakan', [
                'Nomor SKRD', 'Layanan', 'Terbit', 'Jatuh Tempo', 'Hari Tunggak', 'Pemohon', 'Unit', 'Detail', 'Nilai', 'Status',
            ], $rows->map(fn($r) => [
                $r['nomor_skrd'], $r['layanan_label'],
                Carbon::parse($r['tanggal_terbit'])->format('Y-m-d'),
                Carbon::parse($r['tanggal_jatuh_tempo'])->format('Y-m-d'),
                $r['hari_tunggak'], $r['pemohon'], $r['unit'], $r['detail'],
                $r['nilai'], $r['status_skrd'],
            ]));
        }

        $bucket = [
            '0-7' => $rows->filter(fn($r) => $r['hari_tunggak'] <= 7 && $r['hari_tunggak'] >= 0),
            '8-30' => $rows->filter(fn($r) => $r['hari_tunggak'] >= 8 && $r['hari_tunggak'] <= 30),
            '>30' => $rows->filter(fn($r) => $r['hari_tunggak'] > 30),
            'lewat_tempo' => $rows->filter(fn($r) => $r['hari_tunggak'] < 0),
        ];

        return view($this->viewPath . 'tunggakan', [
            'title' => 'LAPORAN TUNGGAKAN SKRD',
            'menus' => (new HomeAdminController)->menus(),
            'rows' => $rows,
            'bucket' => $bucket,
            'total_tunggakan' => $rows->sum('nilai'),
        ]);
    }

    private function buildTunggakanRow($skrd, string $layanan, string $layananLabel, Carbon $today, array $extra): array
    {
        $jt = Carbon::parse($skrd->tanggal_jatuh_tempo);
        $hariSisa = (int) $today->diffInDays($jt, false);

        return array_merge([
            'layanan' => $layanan,
            'layanan_label' => $layananLabel,
            'nomor_skrd' => $skrd->nomor_skrd,
            'tanggal_terbit' => $skrd->tanggal_terbit,
            'tanggal_jatuh_tempo' => $skrd->tanggal_jatuh_tempo,
            'hari_tunggak' => $hariSisa,
            'pemohon' => $skrd->permohonan->pemohon_nama ?? '-',
            'kontak' => $skrd->permohonan->pemohon_kontak ?? '-',
            'unit' => $skrd->permohonan->unit->name ?? '-',
            'nilai' => (int) $skrd->total_rupiah,
            'status_skrd' => $skrd->status_skrd,
            'id' => $skrd->id,
        ], $extra);
    }

    // ================================================
    // 3. LAPORAN UTILISASI ALAT BERAT
    // ================================================
    public function utilisasi(Request $request)
    {
        [$from, $to] = $this->periode($request);

        $alat = AlatBerat::withCount(['permohonans as jumlah_permohonan' => function ($q) use ($from, $to) {
            $q->whereBetween('tanggal_pengajuan', [$from, $to]);
        }])->orderBy('nama')->get();

        $rows = $alat->map(function ($a) use ($from, $to) {
            $permohonans = $a->permohonans()
                ->whereBetween('tanggal_pengajuan', [$from, $to])
                ->with('skrd')
                ->get();

            $totalJam = (float) $permohonans->sum('estimasi_jam_operasional');
            $totalKm = (float) $permohonans->sum('jarak_mobilisasi_km');
            $totalNilai = (int) $permohonans->sum(fn($p) => (int) ($p->skrd->total_rupiah ?? 0));
            $selesai = $permohonans->where('status', 'Selesai')->count();
            $dibayar = $permohonans->whereIn('status', ['Dibayar', 'Selesai'])->count();

            return [
                'kode' => $a->kode_alat,
                'nama' => $a->nama,
                'jenis' => $a->jenis,
                'status' => $a->status,
                'jumlah_permohonan' => $permohonans->count(),
                'jumlah_dibayar' => $dibayar,
                'jumlah_selesai' => $selesai,
                'total_jam' => $totalJam,
                'total_km' => $totalKm,
                'total_nilai' => $totalNilai,
            ];
        });

        if ($request->get('export') === 'csv') {
            return $this->exportCsv('laporan_utilisasi_alat', [
                'Kode', 'Nama Alat', 'Jenis', 'Status', 'Jumlah Permohonan', 'Dibayar', 'Selesai', 'Total Jam', 'Total KM', 'Total Nilai',
            ], $rows->map(fn($r) => [
                $r['kode'], $r['nama'], $r['jenis'], $r['status'],
                $r['jumlah_permohonan'], $r['jumlah_dibayar'], $r['jumlah_selesai'],
                $r['total_jam'], $r['total_km'], $r['total_nilai'],
            ]));
        }

        return view($this->viewPath . 'utilisasi', [
            'title' => 'LAPORAN UTILISASI ALAT BERAT',
            'menus' => (new HomeAdminController)->menus(),
            'rows' => $rows,
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'total_nilai' => $rows->sum('total_nilai'),
            'total_permohonan' => $rows->sum('jumlah_permohonan'),
        ]);
    }

    // ================================================
    // 4. LAPORAN PENGUJIAN LAB
    // ================================================
    public function pengujian(Request $request)
    {
        [$from, $to] = $this->periode($request);

        $jenisUji = JenisUji::orderBy('kategori')->orderBy('nama_uji')->get();

        $rows = $jenisUji->map(function ($j) use ($from, $to) {
            $items = $j->items()
                ->whereHas('permohonan', function ($q) use ($from, $to) {
                    $q->whereBetween('tanggal_pengajuan', [$from, $to]);
                })
                ->with('permohonan')
                ->get();

            $totalSampel = (int) $items->sum('jumlah_sampel');
            $totalNilai = (int) $items->sum(fn($i) => (int) $i->tarif_satuan_snapshot * (int) $i->jumlah_sampel);
            $permohonanIds = $items->pluck('permohonan_id')->unique();

            return [
                'kode' => $j->kode_uji,
                'nama' => $j->nama_uji,
                'kategori' => $j->kategori,
                'metode' => $j->metode_standar,
                'satuan' => $j->satuan,
                'tarif' => (int) $j->tarif_satuan,
                'jumlah_permohonan' => $permohonanIds->count(),
                'total_sampel' => $totalSampel,
                'total_nilai' => $totalNilai,
            ];
        });

        if ($request->get('export') === 'csv') {
            return $this->exportCsv('laporan_pengujian', [
                'Kode', 'Nama Uji', 'Kategori', 'Metode', 'Satuan', 'Tarif', 'Jumlah Permohonan', 'Total Sampel', 'Total Nilai',
            ], $rows->map(fn($r) => [
                $r['kode'], $r['nama'], $r['kategori'], $r['metode'], $r['satuan'],
                $r['tarif'], $r['jumlah_permohonan'], $r['total_sampel'], $r['total_nilai'],
            ]));
        }

        // Agregat per kategori
        $perKategori = $rows->groupBy('kategori')->map(fn($g) => [
            'jumlah_jenis' => $g->count(),
            'total_sampel' => $g->sum('total_sampel'),
            'total_nilai' => $g->sum('total_nilai'),
        ]);

        return view($this->viewPath . 'pengujian', [
            'title' => 'LAPORAN PENGUJIAN LABORATORIUM',
            'menus' => (new HomeAdminController)->menus(),
            'rows' => $rows,
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'perKategori' => $perKategori,
            'total_sampel' => $rows->sum('total_sampel'),
            'total_nilai' => $rows->sum('total_nilai'),
        ]);
    }

    // ================================================
    // 5. CETAK SKRD PDF
    // ================================================
    public function cetakSkrd(string $type, string $id)
    {
        if ($type === 'sewa') {
            $skrd = SewaSkrd::with('permohonan.alat', 'permohonan.unit')->findOrFail($id);
            $layanan = 'Sewa Alat Berat';
        } elseif ($type === 'uji') {
            $skrd = UjiSkrd::with('permohonan.items.jenisUji', 'permohonan.unit')->findOrFail($id);
            $layanan = 'Pengujian Material';
        } else {
            abort(404);
        }

        $pdf = Pdf::loadView($this->viewPath . 'pdf.skrd', [
            'skrd' => $skrd,
            'layanan' => $layanan,
            'type' => $type,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('SKRD-' . str_replace('/', '_', $skrd->nomor_skrd) . '.pdf');
    }

    // ================================================
    // HELPERS
    // ================================================
    private function periode(Request $request): array
    {
        $dari = $request->get('dari') ?: Carbon::now()->startOfYear()->toDateString();
        $sampai = $request->get('sampai') ?: Carbon::now()->toDateString();
        return [
            Carbon::parse($dari)->startOfDay(),
            Carbon::parse($sampai)->endOfDay(),
        ];
    }

    private function exportCsv(string $filename, array $headers, $rows): StreamedResponse
    {
        $name = $filename . '_' . now()->format('Ymd_His') . '.csv';
        return response()->streamDownload(function () use ($headers, $rows) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel Indo ramah
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, $name, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function statusOptions(): array
    {
        return [
            'Diajukan' => 'Diajukan',
            'Disurvey' => 'Disurvey',
            'SKRD_Terbit' => 'SKRD Terbit',
            'Diverifikasi' => 'Diverifikasi',
            'Disetujui_PA' => 'Disetujui PA',
            'Dibayar' => 'Dibayar',
            'Pengujian' => 'Pengujian',
            'Selesai' => 'Selesai',
            'Ditolak' => 'Ditolak',
            'Dibatalkan' => 'Dibatalkan',
        ];
    }
}
