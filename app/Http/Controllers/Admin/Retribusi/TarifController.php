<?php

namespace App\Http\Controllers\Admin\Retribusi;

use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Controller;
use App\Models\Retribusi\AlatBerat;
use App\Models\Retribusi\JenisUji;
use App\Models\Retribusi\TarifAlat;
use App\Models\Retribusi\TarifUji;
use App\Services\Retribusi\TarifService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

/**
 * CRUD master tarif retribusi berversi (Req 1 / Task 2.3).
 * Mengelola versi tarif untuk objek alat berat (type=alat) dan jenis uji (type=uji).
 */
class TarifController extends Controller
{
    private string $viewPath = 'backend.menu.master.';

    public function __construct(private TarifService $tarif)
    {
    }

    /** Daftar objek retribusi beserta tarif berlaku & jumlah versi. */
    public function index(string $type)
    {
        abort_unless(in_array($type, ['alat', 'uji'], true), 404);

        if ($type === 'alat') {
            $objek = AlatBerat::orderBy('nama')->get()->map(function ($a) {
                $berlaku = $this->tarif->tarifAlatBerlaku($a->id);
                return [
                    'id' => $a->id,
                    'kode' => $a->kode_alat,
                    'nama' => $a->nama,
                    'versi' => TarifAlat::where('alat_berat_id', $a->id)->count(),
                    'berlaku' => $berlaku,
                ];
            });
        } else {
            $objek = JenisUji::orderBy('nama_uji')->get()->map(function ($u) {
                $berlaku = $this->tarif->tarifUjiBerlaku($u->id);
                return [
                    'id' => $u->id,
                    'kode' => $u->kode_uji,
                    'nama' => $u->nama_uji,
                    'versi' => TarifUji::where('jenis_uji_id', $u->id)->count(),
                    'berlaku' => $berlaku,
                ];
            });
        }

        return view($this->viewPath . 'tarif_index', [
            'title' => 'MASTER TARIF ' . ($type === 'alat' ? 'ALAT BERAT' : 'LABORATORIUM'),
            'menus' => (new HomeAdminController)->menus(),
            'type' => $type,
            'objek' => $objek,
        ]);
    }

    /** Riwayat versi tarif satu objek + form tambah versi. */
    public function riwayat(string $type, int $id)
    {
        abort_unless(in_array($type, ['alat', 'uji'], true), 404);

        if ($type === 'alat') {
            $induk = AlatBerat::findOrFail($id);
            $versi = TarifAlat::where('alat_berat_id', $id)->orderByDesc('berlaku_mulai')->orderByDesc('id')->get();
            $namaInduk = $induk->nama . ' (' . $induk->kode_alat . ')';
        } else {
            $induk = JenisUji::findOrFail($id);
            $versi = TarifUji::where('jenis_uji_id', $id)->orderByDesc('berlaku_mulai')->orderByDesc('id')->get();
            $namaInduk = $induk->nama_uji . ' (' . $induk->kode_uji . ')';
        }

        return view($this->viewPath . 'tarif_riwayat', [
            'title' => 'RIWAYAT TARIF',
            'menus' => (new HomeAdminController)->menus(),
            'type' => $type,
            'induk' => $induk,
            'namaInduk' => $namaInduk,
            'versi' => $versi,
        ]);
    }

    /** Simpan versi tarif baru. */
    public function store(Request $request, string $type, int $id)
    {
        abort_unless(in_array($type, ['alat', 'uji'], true), 404);

        $rules = [
            'berlaku_mulai' => 'required|date',
            'berlaku_sampai' => 'nullable|date|after_or_equal:berlaku_mulai',
            'dasar_hukum' => 'nullable|max:255',
            'nomor_perda' => 'nullable|max:120',
        ];
        if ($type === 'alat') {
            $rules += [
                'tarif_per_jam' => 'required|integer|min:0',
                'tarif_per_hari' => 'required|integer|min:0',
                'tarif_mobilisasi_per_km' => 'required|integer|min:0',
            ];
        } else {
            $rules += ['tarif_satuan' => 'required|integer|min:0'];
        }

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }

        try {
            if ($type === 'alat') {
                AlatBerat::findOrFail($id);
                $this->tarif->buatVersiTarifAlat($id, $request->all(), Auth::id());
            } else {
                JenisUji::findOrFail($id);
                $this->tarif->buatVersiTarifUji($id, $request->all(), Auth::id());
            }
            flash('Versi tarif baru berhasil disimpan. Versi sebelumnya ditutup masa berlakunya.')->success();
        } catch (\Throwable $e) {
            flash($e->getMessage())->error();
            return back()->withInput();
        }

        return redirect()->route('tarif.riwayat', [$type, $id]);
    }
}
