<?php

namespace App\Http\Controllers\Admin\Retribusi;

use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Controller;
use App\Models\Retribusi\NotaDinasTransfer as Model;
use App\Models\Retribusi\SewaSkrd;
use App\Models\Retribusi\UjiSkrd;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class NotaDinasController extends Controller
{
    private $routePrefix = 'nota-dinas';
    private $viewPath = 'backend.menu.transaksi.';

    public function index()
    {
        $rows = Model::with(['pembuat', 'penyetuju'])->latest('tanggal_terbit')->paginate(25);
        $rows->loadMorph('skrd', [
            SewaSkrd::class => ['permohonan.alat'],
            UjiSkrd::class => ['permohonan'],
        ]);

        return view($this->viewPath . 'nota_index', [
            'title' => 'NOTA DINAS PERSETUJUAN TRANSFER',
            'menus' => (new HomeAdminController)->menus(),
            'models' => $rows,
        ]);
    }

    public function create(Request $request)
    {
        // Daftar SKRD yang sudah diverifikasi tapi belum punya nota
        $skrdSewa = SewaSkrd::where('status_skrd', 'terbit')
            ->whereDoesntHave('sts', fn($q) => null) // placeholder — kita filter nanti
            ->with('permohonan.alat', 'verifikasi')->get();

        $skrdUji = UjiSkrd::where('status_skrd', 'terbit')
            ->with('permohonan', 'verifikasi')->get();

        // Filter SKRD yang sudah disetujui PA + belum ada nota
        $existingNotaSewa = Model::where('skrd_type', SewaSkrd::class)->pluck('skrd_id')->toArray();
        $existingNotaUji = Model::where('skrd_type', UjiSkrd::class)->pluck('skrd_id')->toArray();

        $eligibleSewa = $skrdSewa->filter(fn($s) =>
            !in_array($s->id, $existingNotaSewa)
            && $s->verifikasi->where('peran', 'pa')->where('keputusan', 'disetujui')->isNotEmpty()
        );
        $eligibleUji = $skrdUji->filter(fn($s) =>
            !in_array($s->id, $existingNotaUji)
            && $s->verifikasi->where('peran', 'pa')->where('keputusan', 'disetujui')->isNotEmpty()
        );

        return view($this->viewPath . 'nota_form', [
            'title' => 'BUAT NOTA DINAS TRANSFER',
            'menus' => (new HomeAdminController)->menus(),
            'method' => 'POST',
            'route' => $this->routePrefix . '.store',
            'button' => 'SIMPAN',
            'model' => new Model(['tanggal_terbit' => now()->toDateString()]),
            'eligibleSewa' => $eligibleSewa,
            'eligibleUji' => $eligibleUji,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'skrd_combined' => 'required|string', // format "sewa:123" atau "uji:456"
            'tanggal_terbit' => 'required|date',
            'perihal' => 'required|max:500',
            'rekening_tujuan' => 'required|max:60',
            'bank_tujuan' => 'required|max:100',
            'atas_nama' => 'required|max:200',
            'catatan' => 'nullable|max:1000',
        ]);

        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }

        [$type, $skrdId] = explode(':', $request->skrd_combined);
        $skrdClass = $type === 'sewa' ? SewaSkrd::class : UjiSkrd::class;
        $skrd = $skrdClass::find($skrdId);
        if (!$skrd) {
            flash('SKRD tidak ditemukan.')->error();
            return back()->withInput();
        }

        // Cek belum ada nota untuk SKRD ini
        $existing = Model::where('skrd_type', $skrdClass)->where('skrd_id', $skrd->id)->first();
        if ($existing) {
            flash('Nota dinas untuk SKRD ini sudah ada.')->error();
            return redirect()->route($this->routePrefix . '.show', $existing->id);
        }

        $tanggal = Carbon::parse($request->tanggal_terbit);
        $nomor = $this->generateNomor($tanggal);

        $model = Model::create([
            'nomor_nota' => $nomor,
            'skrd_type' => $skrdClass,
            'skrd_id' => $skrd->id,
            'tanggal_terbit' => $tanggal->toDateString(),
            'jumlah_transfer' => (int) $skrd->total_rupiah,
            'rekening_tujuan' => $request->rekening_tujuan,
            'bank_tujuan' => $request->bank_tujuan,
            'atas_nama' => $request->atas_nama,
            'perihal' => $request->perihal,
            'catatan' => $request->catatan,
            'status' => 'draft',
            'dibuat_oleh_user_id' => Auth::id(),
        ]);

        flash('Nota dinas berhasil dibuat dengan nomor ' . $nomor);
        return redirect()->route($this->routePrefix . '.show', $model->id);
    }

    public function show(string $id)
    {
        $model = Model::with(['pembuat', 'penyetuju'])->findOrFail($id);
        $model->loadMorph('skrd', [
            SewaSkrd::class => ['permohonan.alat', 'permohonan.unit'],
            UjiSkrd::class => ['permohonan.unit'],
        ]);

        return view($this->viewPath . 'nota_show', [
            'title' => 'DETAIL NOTA DINAS TRANSFER',
            'menus' => (new HomeAdminController)->menus(),
            'model' => $model,
        ]);
    }

    public function setujui(Request $request, string $id)
    {
        $model = Model::findOrFail($id);
        if ($model->status !== 'draft') {
            flash('Nota bukan dalam status draft.')->error();
            return back();
        }

        // Separation of duty: pembuat tidak boleh jadi penyetuju
        if ($model->dibuat_oleh_user_id === Auth::id()) {
            flash('Pembuat nota tidak dapat menyetujui nota sendiri.')->error();
            return back();
        }

        $model->update([
            'status' => 'disetujui',
            'disetujui_oleh_user_id' => Auth::id(),
            'disetujui_pada' => now(),
            'catatan_persetujuan' => $request->catatan_persetujuan,
        ]);

        flash('Nota dinas disetujui.');
        return back();
    }

    public function tolak(Request $request, string $id)
    {
        $model = Model::findOrFail($id);
        if ($model->status !== 'draft') {
            flash('Nota bukan dalam status draft.')->error();
            return back();
        }

        $model->update([
            'status' => 'ditolak',
            'disetujui_oleh_user_id' => Auth::id(),
            'disetujui_pada' => now(),
            'catatan_persetujuan' => $request->catatan_persetujuan,
        ]);

        flash('Nota dinas ditolak.');
        return back();
    }

    public function cetak(string $id)
    {
        $model = Model::findOrFail($id);
        $model->loadMorph('skrd', [
            SewaSkrd::class => ['permohonan.alat', 'permohonan.unit'],
            UjiSkrd::class => ['permohonan.unit'],
        ]);

        $pdf = Pdf::loadView('backend.menu.transaksi.pdf.nota', [
            'nota' => $model,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('NOTA-' . str_replace('/', '_', $model->nomor_nota) . '.pdf');
    }

    private function generateNomor(Carbon $tanggal): string
    {
        $bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][$tanggal->month - 1];
        $urut = Model::whereYear('tanggal_terbit', $tanggal->year)->count() + 1;
        return 'ND/TRANSFER/' . Str::padLeft($urut, 4, '0') . '/' . $bulanRomawi . '/' . $tanggal->year;
    }
}
