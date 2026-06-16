<?php

namespace App\Http\Controllers\Admin\Retribusi;

use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Controller;
use App\Models\Retribusi\SewaSkrd;
use App\Models\Retribusi\SkrdVerifikasi;
use App\Models\Retribusi\UjiSkrd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SkrdController extends Controller
{
    private $viewPath = 'backend.menu.transaksi.';

    /**
     * Daftar SKRD gabungan (Sewa + Lab).
     */
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'semua'); // semua | sewa | uji
        $status = $request->get('status');
        $dari = $request->get('dari');
        $sampai = $request->get('sampai');

        $items = collect();

        if (in_array($tab, ['semua', 'sewa'])) {
            $q = SewaSkrd::with(['permohonan.alat', 'permohonan.unit', 'verifikasi']);
            if ($status) $q->where('status_skrd', $status);
            if ($dari) $q->whereDate('tanggal_terbit', '>=', $dari);
            if ($sampai) $q->whereDate('tanggal_terbit', '<=', $sampai);
            foreach ($q->orderByDesc('tanggal_terbit')->get() as $row) {
                $items->push([
                    'layanan' => 'Sewa Alat Berat',
                    'layanan_kode' => 'A',
                    'model_type' => SewaSkrd::class,
                    'id' => $row->id,
                    'nomor_skrd' => $row->nomor_skrd,
                    'tanggal_terbit' => $row->tanggal_terbit,
                    'tanggal_jatuh_tempo' => $row->tanggal_jatuh_tempo,
                    'total' => $row->total_rupiah,
                    'status_skrd' => $row->status_skrd,
                    'permohonan_nomor' => $row->permohonan->nomor_registrasi ?? '-',
                    'pemohon' => $row->permohonan->pemohon_nama ?? '-',
                    'unit' => $row->permohonan->unit->name ?? '-',
                    'verifikasi' => $row->verifikasi,
                ]);
            }
        }

        if (in_array($tab, ['semua', 'uji'])) {
            $q = UjiSkrd::with(['permohonan.unit', 'verifikasi']);
            if ($status) $q->where('status_skrd', $status);
            if ($dari) $q->whereDate('tanggal_terbit', '>=', $dari);
            if ($sampai) $q->whereDate('tanggal_terbit', '<=', $sampai);
            foreach ($q->orderByDesc('tanggal_terbit')->get() as $row) {
                $items->push([
                    'layanan' => 'Pengujian Material',
                    'layanan_kode' => 'B',
                    'model_type' => UjiSkrd::class,
                    'id' => $row->id,
                    'nomor_skrd' => $row->nomor_skrd,
                    'tanggal_terbit' => $row->tanggal_terbit,
                    'tanggal_jatuh_tempo' => $row->tanggal_jatuh_tempo,
                    'total' => $row->total_rupiah,
                    'status_skrd' => $row->status_skrd,
                    'permohonan_nomor' => $row->permohonan->nomor_registrasi ?? '-',
                    'pemohon' => $row->permohonan->pemohon_nama ?? '-',
                    'unit' => $row->permohonan->unit->name ?? '-',
                    'verifikasi' => $row->verifikasi,
                ]);
            }
        }

        $items = $items->sortByDesc('tanggal_terbit')->values();

        $data = [
            'title' => 'DAFTAR SKRD — TRANSAKSI & KEUANGAN',
            'menus' => (new HomeAdminController)->menus(),
            'items' => $items,
            'tab' => $tab,
            'statusFilter' => $status,
            'dari' => $dari,
            'sampai' => $sampai,
            'summary' => [
                'count' => $items->count(),
                'total_rupiah' => $items->sum('total'),
                'count_terbit' => $items->where('status_skrd', 'terbit')->count(),
                'count_dibayar' => $items->where('status_skrd', 'dibayar')->count(),
            ],
        ];
        return view($this->viewPath . 'skrd_index', $data);
    }

    public function show(Request $request, string $type, string $id)
    {
        [$skrd, $layanan] = $this->resolveSkrd($type, $id);

        if (!$skrd) {
            flash('SKRD tidak ditemukan.')->error();
            return redirect()->route('transaksi-skrd.index');
        }

        $skrd->load('permohonan', 'verifikasi.user');
        if ($layanan === 'A') {
            $skrd->permohonan->load('alat', 'unit');
        } else {
            $skrd->permohonan->load('items.jenisUji', 'unit');
        }

        $data = [
            'title' => 'DETAIL SKRD ' . $skrd->nomor_skrd,
            'menus' => (new HomeAdminController)->menus(),
            'skrd' => $skrd,
            'layanan' => $layanan,
            'layananLabel' => $layanan === 'A' ? 'Sewa Alat Berat' : 'Pengujian Material',
            'type' => $type,
            'verifikasiKepalaUpt' => $skrd->verifikasiOleh('kepala_upt'),
            'verifikasiPpkSkpd' => $skrd->verifikasiOleh('ppk_skpd'),
            'verifikasiPa' => $skrd->verifikasiOleh('pa'),
        ];
        return view($this->viewPath . 'skrd_show', $data);
    }

    /**
     * Catat keputusan verifikasi: kepala_upt | ppk_skpd | pa
     */
    public function verifikasi(Request $request, string $type, string $id)
    {
        $validator = Validator::make($request->all(), [
            'peran' => 'required|in:kepala_upt,ppk_skpd,pa',
            'keputusan' => 'required|in:disetujui,ditolak,dikembalikan',
            'catatan' => 'nullable|max:1000',
        ]);

        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back();
        }

        [$skrd, $layanan] = $this->resolveSkrd($type, $id);
        if (!$skrd) {
            flash('SKRD tidak ditemukan.')->error();
            return back();
        }

        $permohonan = $skrd->permohonan;
        if (!$permohonan) {
            flash('Permohonan induk SKRD tidak ditemukan.')->error();
            return back();
        }

        $peran = $request->peran;
        $keputusan = $request->keputusan;

        // Evaluasi aturan verifikasi terpusat (R1 SoD, R2 status, R3 urutan).
        $cek = (new \App\Services\Retribusi\VerifikasiRuleEngine())->cek($skrd, $peran, (int) Auth::id());
        if (! $cek['ok']) {
            flash($cek['pesan'])->error();
            return back();
        }

        try {
            DB::beginTransaction();

            SkrdVerifikasi::updateOrCreate(
                [
                    'skrd_type' => $skrd::class,
                    'skrd_id' => $skrd->id,
                    'peran' => $peran,
                ],
                [
                    'user_id' => Auth::id(),
                    'keputusan' => $keputusan,
                    'catatan' => $request->catatan,
                    'diputuskan_pada' => now(),
                ]
            );

            // Update permohonan.status berdasarkan progress
            $this->refreshPermohonanStatus($skrd, $peran, $keputusan);

            // Notifikasi perubahan status ke pemohon (Task 9)
            $permohonan->refresh();
            app(\App\Services\Retribusi\NotifikasiService::class)
                ->statusBerubah($permohonan, $permohonan->status, $request->catatan);

            DB::commit();

            flash('Keputusan ' . str_replace('_', ' ', $peran) . ': ' . $keputusan . ' tercatat.');
            return back();
        } catch (\Throwable $e) {
            DB::rollBack();
            flash($e->getMessage())->error();
            return back();
        }
    }

    private function refreshPermohonanStatus($skrd, string $peran, string $keputusan): void
    {
        $permohonan = $skrd->permohonan;
        if (!$permohonan) return;

        // Jika dikembalikan → batalkan SKRD dan minta revisi
        if ($keputusan === 'dikembalikan') {
            $skrd->update(['status_skrd' => 'dibatalkan_verifikasi']);
            $permohonan->update([
                'status' => 'Disurvey',
                'catatan' => ($permohonan->catatan ? $permohonan->catatan . ' | ' : '')
                    . 'Dikembalikan oleh ' . str_replace('_', ' ', $peran),
                'updated_by' => Auth::id(),
            ]);
            return;
        }

        // Ditolak (oleh PA) → permohonan ditolak
        if ($peran === 'pa' && $keputusan === 'ditolak') {
            $permohonan->update([
                'status' => 'Ditolak',
                'catatan_penolakan' => 'Ditolak oleh PA',
                'updated_by' => Auth::id(),
            ]);
            return;
        }

        // Disetujui: update stepwise
        $skrd->refresh();
        $skrd->load('verifikasi');
        $upt = $skrd->verifikasiOleh('kepala_upt');
        $ppk = $skrd->verifikasiOleh('ppk_skpd');
        $pa  = $skrd->verifikasiOleh('pa');

        if ($pa && $pa->keputusan === 'disetujui') {
            $permohonan->update(['status' => 'Disetujui_PA', 'updated_by' => Auth::id()]);
            return;
        }

        if ($upt && $upt->keputusan === 'disetujui' && $ppk && $ppk->keputusan === 'disetujui') {
            // Kedua verifikator approve → tandai Diverifikasi
            if ($permohonan->status !== 'Disetujui_PA') {
                $permohonan->update(['status' => 'Diverifikasi', 'updated_by' => Auth::id()]);
            }
            return;
        }

        // Salah satu sudah approve → tetap Diverifikasi (progress)
        if (($upt && $upt->keputusan === 'disetujui') || ($ppk && $ppk->keputusan === 'disetujui')) {
            if (in_array($permohonan->status, ['SKRD_Terbit'])) {
                $permohonan->update(['status' => 'Diverifikasi', 'updated_by' => Auth::id()]);
            }
        }
    }

    /**
     * @return array{0:SewaSkrd|UjiSkrd|null,1:string}
     */
    private function resolveSkrd(string $type, string $id): array
    {
        if ($type === 'sewa') {
            return [SewaSkrd::find($id), 'A'];
        }
        if ($type === 'uji') {
            return [UjiSkrd::find($id), 'B'];
        }
        return [null, '-'];
    }
}
