<?php

namespace App\Http\Controllers\Admin\Retribusi;

use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Controller;
use App\Models\Retribusi\PerjanjianSewa as Model;
use App\Models\Retribusi\PermohonanSewa;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PerjanjianSewaController extends Controller
{
    private $routePrefix = 'perjanjian-sewa';
    private $viewPath = 'backend.menu.sewa.';

    public function index(Request $request)
    {
        $rows = Model::with(['permohonan.alat', 'penandatangan'])
            ->latest('tanggal_terbit')
            ->paginate(25);

        return view($this->viewPath . 'perjanjian_index', [
            'title' => 'PERJANJIAN SEWA ALAT BERAT',
            'menus' => (new HomeAdminController)->menus(),
            'models' => $rows,
        ]);
    }

    public function create(Request $request)
    {
        $permohonanId = $request->get('permohonan_id');
        $permohonan = $permohonanId
            ? PermohonanSewa::with('alat', 'skrd')->findOrFail($permohonanId)
            : null;

        // Filter permohonan yang eligible: sudah disetujui PA dan belum ada perjanjian
        $eligible = PermohonanSewa::whereIn('status', ['Disetujui_PA', 'Dibayar'])
            ->whereDoesntHave('perjanjian')
            ->with('alat', 'skrd')
            ->orderByDesc('id')->get();

        return view($this->viewPath . 'perjanjian_form', [
            'model' => new Model(['status' => 'draft']),
            'menus' => (new HomeAdminController)->menus(),
            'method' => 'POST',
            'route' => $this->routePrefix . '.store',
            'button' => 'SIMPAN PERJANJIAN',
            'title' => 'TERBITKAN PERJANJIAN SEWA',
            'permohonanList' => $eligible,
            'permohonanSelected' => $permohonan,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'permohonan_id' => 'required|integer|exists:t_permohonan_sewa,id',
            'tanggal_terbit' => 'required|date',
            'pihak_pertama_nama' => 'required|max:200',
            'pihak_pertama_jabatan' => 'required|max:200',
            'pihak_kedua_nama' => 'required|max:200',
            'objek_perjanjian' => 'required|max:2000',
            'hak_kewajiban_upt' => 'nullable|max:4000',
            'hak_kewajiban_pemohon' => 'nullable|max:4000',
            'ketentuan_denda' => 'nullable|max:2000',
            'ketentuan_lain' => 'nullable|max:4000',
        ]);

        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }

        $permohonan = PermohonanSewa::with('skrd')->findOrFail($request->permohonan_id);
        if ($permohonan->perjanjian) {
            flash('Perjanjian untuk permohonan ini sudah ada.')->error();
            return redirect()->route($this->routePrefix . '.show', $permohonan->perjanjian->id);
        }

        $tanggal = Carbon::parse($request->tanggal_terbit);
        $nomor = $this->generateNomor($tanggal);

        $model = Model::create([
            'nomor_perjanjian' => $nomor,
            'permohonan_id' => $permohonan->id,
            'tanggal_terbit' => $tanggal->toDateString(),
            'dibuat_oleh_user_id' => Auth::id(),
            'pihak_pertama_nama' => $request->pihak_pertama_nama,
            'pihak_pertama_jabatan' => $request->pihak_pertama_jabatan,
            'pihak_kedua_nama' => $request->pihak_kedua_nama,
            'pihak_kedua_jabatan' => $request->pihak_kedua_jabatan,
            'objek_perjanjian' => $request->objek_perjanjian,
            'hak_kewajiban_upt' => $request->hak_kewajiban_upt,
            'hak_kewajiban_pemohon' => $request->hak_kewajiban_pemohon,
            'ketentuan_denda' => $request->ketentuan_denda,
            'ketentuan_lain' => $request->ketentuan_lain,
            'nilai_kontrak' => (int) ($permohonan->skrd->total_rupiah ?? 0),
            'status' => 'draft',
            'created_by' => Auth::id(),
        ]);

        flash('Perjanjian berhasil dibuat dengan nomor ' . $nomor);
        return redirect()->route($this->routePrefix . '.show', $model->id);
    }

    public function show(string $id)
    {
        $model = Model::with([
            'permohonan.alat', 'permohonan.unit', 'permohonan.skrd',
            'pembuat', 'penandatangan',
        ])->findOrFail($id);

        return view($this->viewPath . 'perjanjian_show', [
            'title' => 'DETAIL PERJANJIAN SEWA',
            'menus' => (new HomeAdminController)->menus(),
            'model' => $model,
        ]);
    }

    /**
     * Tanda tangani perjanjian — hanya Kepala UPT yang boleh.
     */
    public function tandatangan(Request $request, string $id)
    {
        $model = Model::findOrFail($id);

        if ($model->status !== 'draft') {
            flash('Perjanjian bukan dalam status draft.')->error();
            return back();
        }

        $model->update([
            'status' => 'ditandatangani',
            'ditandatangani_pada' => now(),
            'ditandatangani_oleh_user_id' => Auth::id(),
            'catatan' => $request->catatan,
        ]);

        flash('Perjanjian berhasil ditandatangani.');
        return back();
    }

    public function batalkan(Request $request, string $id)
    {
        $model = Model::findOrFail($id);
        if ($model->status === 'ditandatangani') {
            flash('Perjanjian yang sudah ditandatangani tidak dapat dibatalkan.')->error();
            return back();
        }
        $model->update([
            'status' => 'dibatalkan',
            'catatan' => $request->catatan,
            'updated_by' => Auth::id(),
        ]);
        flash('Perjanjian dibatalkan.');
        return back();
    }

    public function cetak(string $id)
    {
        $model = Model::with([
            'permohonan.alat', 'permohonan.unit', 'permohonan.skrd',
            'pembuat', 'penandatangan',
        ])->findOrFail($id);

        $pdf = Pdf::loadView('backend.menu.sewa.pdf.perjanjian', [
            'perjanjian' => $model,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('Perjanjian-' . str_replace('/', '_', $model->nomor_perjanjian) . '.pdf');
    }

    private function generateNomor(Carbon $tanggal): string
    {
        $bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][$tanggal->month - 1];
        $urut = Model::whereYear('tanggal_terbit', $tanggal->year)->count() + 1;
        return 'PKS/SAB/' . Str::padLeft($urut, 4, '0') . '/' . $bulanRomawi . '/' . $tanggal->year;
    }
}
