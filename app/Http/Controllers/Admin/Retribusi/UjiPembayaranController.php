<?php

namespace App\Http\Controllers\Admin\Retribusi;

use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Controller;
use App\Models\Retribusi\Tbp;
use App\Models\Retribusi\UjiPembayaran as Model;
use App\Models\Retribusi\UjiSkrd;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class UjiPembayaranController extends Controller
{
    private $routePrefix = 'uji-pembayaran';
    private $viewPath = 'backend.menu.lab.';

    public function __construct()
    {
        // Pencatatan & penghapusan pembayaran hanya untuk bendahara (Req 9.3).
        $this->middleware('role:bendahara')->only(['store', 'destroy']);
    }

    public function index(Request $request)
    {
        $query = Model::with(['skrd.permohonan'])->latest('tanggal_bayar');

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $data = [
            'title' => 'PEMBAYARAN | PENGUJIAN MATERIAL',
            'menus' => (new HomeAdminController)->menus(),
            'models' => $query->paginate(25)->appends($request->query()),
            'statusFilter' => $status,
        ];
        return view($this->viewPath . 'pembayaran_index', $data);
    }

    public function create(Request $request)
    {
        $skrdId = $request->get('skrd_id');
        $skrd = $skrdId ? UjiSkrd::with('permohonan')->findOrFail($skrdId) : null;

        $data = [
            'model' => new Model(),
            'menus' => (new HomeAdminController)->menus(),
            'method' => 'POST',
            'route' => $this->routePrefix . '.store',
            'button' => 'SIMPAN',
            'title' => 'CATAT PEMBAYARAN PENGUJIAN MATERIAL',
            'skrdList' => UjiSkrd::whereIn('status_skrd', ['terbit'])
                ->with('permohonan')
                ->orderByDesc('id')
                ->get(),
            'skrdSelected' => $skrd,
        ];
        return view($this->viewPath . 'pembayaran_form', $data);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'skrd_id' => 'required|integer|exists:t_uji_skrd,id',
            'kanal' => 'required|in:tunai,bank_transfer,virtual_account,qris,edc',
            'nomor_referensi' => 'required|max:100',
            'tanggal_bayar' => 'required|date',
            'jumlah_bayar' => 'required|integer|min:1',
            'bukti_bayar' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'catatan' => 'nullable|max:500',
        ]);

        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }

        $input = $request->all();

        try {
            DB::beginTransaction();

            $skrd = UjiSkrd::lockForUpdate()->findOrFail($input['skrd_id']);

            if ($skrd->status_skrd === 'dibayar') {
                DB::rollBack();
                flash('SKRD ini sudah berstatus dibayar.')->error();
                return back()->withInput();
            }

            if ($skrd->status_skrd !== 'terbit') {
                DB::rollBack();
                flash('SKRD tidak dalam status terbit, pembayaran tidak dapat dicatat.')->error();
                return back()->withInput();
            }

            $permohonan = $skrd->permohonan;
            if ($permohonan && $permohonan->status === 'Dibayar') {
                DB::rollBack();
                flash('Permohonan ini sudah berstatus Dibayar.')->error();
                return back()->withInput();
            }

            $jumlah = (int) $input['jumlah_bayar'];
            $status = 'valid';
            if ($jumlah < $skrd->total_rupiah) {
                $status = 'kurang_bayar';
            } elseif ($jumlah > $skrd->total_rupiah) {
                $status = 'kelebihan_bayar';
            }

            $buktiPath = null;
            if ($request->hasFile('bukti_bayar')) {
                $buktiPath = $request->file('bukti_bayar')->store('retribusi/uji-bukti-bayar', 'public');
            }

            Model::create([
                'skrd_id' => $skrd->id,
                'kanal' => $input['kanal'],
                'nomor_referensi' => $input['nomor_referensi'],
                'tanggal_bayar' => $input['tanggal_bayar'],
                'jumlah_bayar' => $jumlah,
                'bukti_bayar_path' => $buktiPath,
                'status' => $status,
                'dicatat_oleh_user_id' => Auth::id(),
                'rekonsiliator_user_id' => $status === 'valid' ? Auth::id() : null,
                'dicocokkan_pada' => $status === 'valid' ? now() : null,
                'catatan' => $input['catatan'] ?? null,
            ]);

            if ($status === 'valid') {
                $skrd->update(['status_skrd' => 'dibayar']);
                if ($permohonan) {
                    $permohonan->update([
                        'status' => 'Dibayar',
                        'updated_by' => Auth::id(),
                    ]);
                }

                // Auto-generate TBP
                $pembayaran = Model::where('kanal', $input['kanal'])
                    ->where('nomor_referensi', $input['nomor_referensi'])->latest('id')->first();
                if ($pembayaran) {
                    $tanggal = Carbon::parse($input['tanggal_bayar']);
                    $bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][$tanggal->month - 1];
                    $urut = Tbp::where('pembayaran_type', Model::class)
                        ->whereYear('tanggal_terbit', $tanggal->year)->count() + 1;
                    Tbp::create([
                        'nomor_tbp' => 'TBP/LAB/' . Str::padLeft($urut, 4, '0') . '/' . $bulanRomawi . '/' . $tanggal->year,
                        'pembayaran_type' => Model::class,
                        'pembayaran_id' => $pembayaran->id,
                        'tanggal_terbit' => now(),
                        'jumlah_bayar' => $jumlah,
                        'diterbitkan_oleh' => Auth::id(),
                    ]);
                }
            }

            DB::commit();

            $pesan = 'Pembayaran tercatat dengan status ' . $status;
            if ($status === 'valid') {
                flash($pesan . '. SKRD berubah menjadi Dibayar.');
            } elseif ($status === 'kurang_bayar') {
                flash($pesan . '. Tagih kekurangan kepada pemohon.')->warning();
            } else {
                flash($pesan . '. Ada kelebihan bayar, tangani lebih lanjut.')->warning();
            }

            return redirect()->route($this->routePrefix . '.index');
        } catch (\Exception $e) {
            DB::rollBack();
            flash($e->getMessage())->error();
            return back()->withInput();
        }
    }

    public function show(string $id)
    {
        $data = [
            'model' => Model::with(['skrd.permohonan', 'pencatat'])->findOrFail($id),
            'menus' => (new HomeAdminController)->menus(),
            'title' => 'DETAIL PEMBAYARAN PENGUJIAN',
        ];
        return view($this->viewPath . 'pembayaran_show', $data);
    }

    public function destroy(string $id)
    {
        $model = Model::findOrFail($id);

        if ($model->status === 'valid') {
            flash('Pembayaran yang sudah tervalidasi tidak dapat dihapus.')->error();
            return back();
        }

        $model->delete();
        flash('Data pembayaran berhasil dihapus');
        return back();
    }
}
