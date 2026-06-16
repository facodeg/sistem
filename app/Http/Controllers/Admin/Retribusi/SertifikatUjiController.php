<?php

namespace App\Http\Controllers\Admin\Retribusi;

use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Controller;
use App\Models\Retribusi\PermohonanUji;
use App\Models\Retribusi\SertifikatUji as Model;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class SertifikatUjiController extends Controller
{
    private $routePrefix = 'sertifikat-uji';
    private $viewPath = 'backend.menu.lab.';

    public function index(Request $request)
    {
        $query = Model::with(['permohonan.items.jenisUji'])->latest();

        $data = [
            'title' => 'SERTIFIKAT UJI LABORATORIUM',
            'menus' => (new HomeAdminController)->menus(),
            'models' => $query->paginate(25)->appends($request->query()),
        ];
        return view($this->viewPath . 'sertifikat_index', $data);
    }

    public function create(Request $request)
    {
        $permohonanId = $request->get('permohonan_id');
        $permohonan = $permohonanId
            ? PermohonanUji::with('items.jenisUji')->findOrFail($permohonanId)
            : null;

        if ($permohonan && !in_array($permohonan->status, ['Dibayar', 'Pengujian'])) {
            flash('Sertifikat hanya dapat diterbitkan pada permohonan status Dibayar/Pengujian.')->error();
            return redirect()->route('permohonan-uji.show', $permohonan->id);
        }

        $data = [
            'model' => new Model(),
            'menus' => (new HomeAdminController)->menus(),
            'method' => 'POST',
            'route' => $this->routePrefix . '.store',
            'button' => 'TERBITKAN SERTIFIKAT',
            'title' => 'TERBITKAN SERTIFIKAT UJI',
            'permohonanList' => PermohonanUji::whereIn('status', ['Dibayar', 'Pengujian'])
                ->whereDoesntHave('sertifikat', fn($q) => $q->where('status', 'aktif'))
                ->with('items.jenisUji')
                ->orderByDesc('id')
                ->get(),
            'permohonanSelected' => $permohonan,
        ];
        return view($this->viewPath . 'sertifikat_form', $data);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'permohonan_id' => 'required|integer|exists:t_permohonan_uji,id',
            'kesimpulan' => 'nullable|max:2000',
            'hasil' => 'required|array|min:1',
            'hasil.*.item_id' => 'required|integer',
            'hasil.*.nomor_sampel' => 'required|string|max:40',
            'hasil.*.parameter' => 'required|string|max:200',
            'hasil.*.nilai' => 'required|string|max:200',
            'hasil.*.satuan' => 'nullable|string|max:40',
            'hasil.*.keterangan' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }

        try {
            DB::beginTransaction();

            $permohonan = PermohonanUji::with('items.jenisUji')->findOrFail($request->permohonan_id);

            if (!in_array($permohonan->status, ['Dibayar', 'Pengujian'])) {
                DB::rollBack();
                flash('Permohonan tidak pada status yang mengizinkan penerbitan sertifikat.')->error();
                return back()->withInput();
            }

            // Grouping hasil uji berdasarkan item_id
            $hasilGrouped = [];
            foreach ($request->hasil as $row) {
                $hasilGrouped[(int) $row['item_id']][] = [
                    'nomor_sampel' => $row['nomor_sampel'],
                    'parameter' => $row['parameter'],
                    'nilai' => $row['nilai'],
                    'satuan' => $row['satuan'] ?? '',
                    'keterangan' => $row['keterangan'] ?? '',
                ];
            }

            $hasilJson = [];
            foreach ($permohonan->items as $item) {
                $hasilJson[] = [
                    'jenis_uji_id' => $item->jenis_uji_id,
                    'nama_uji' => $item->jenisUji->nama_uji ?? '-',
                    'kode_uji' => $item->jenisUji->kode_uji ?? '-',
                    'metode_standar' => $item->jenisUji->metode_standar ?? null,
                    'jumlah_sampel' => $item->jumlah_sampel,
                    'hasil' => $hasilGrouped[$item->id] ?? [],
                ];
            }

            $tanggalTerbit = Carbon::today();
            $nomorSert = $this->generateNomorSertifikat($tanggalTerbit);

            $sertifikat = Model::create([
                'nomor_sertifikat' => $nomorSert,
                'permohonan_id' => $permohonan->id,
                'versi' => 1,
                'direvisi_dari_id' => null,
                'diterbitkan_oleh_user_id' => Auth::id(),
                'tanggal_terbit' => $tanggalTerbit->toDateString(),
                'hasil_uji_json' => $hasilJson,
                'kesimpulan' => $request->kesimpulan,
                'status' => 'aktif',
                'created_by' => Auth::id(),
            ]);

            // Transisi status: Dibayar/Pengujian → Selesai setelah sertifikat diterbitkan
            $permohonan->update([
                'status' => 'Selesai',
                'updated_by' => Auth::id(),
            ]);

            DB::commit();

            flash('Sertifikat uji berhasil diterbitkan dengan nomor ' . $nomorSert);
            return redirect()->route($this->routePrefix . '.show', $sertifikat->id);
        } catch (\Exception $e) {
            DB::rollBack();
            flash($e->getMessage())->error();
            return back()->withInput();
        }
    }

    public function show(string $id)
    {
        $data = [
            'model' => Model::with(['permohonan.items.jenisUji', 'penerbit'])->findOrFail($id),
            'menus' => (new HomeAdminController)->menus(),
            'title' => 'DETAIL SERTIFIKAT UJI',
        ];
        return view($this->viewPath . 'sertifikat_show', $data);
    }

    public function destroy(string $id)
    {
        $sertifikat = Model::findOrFail($id);
        flash('Sertifikat tidak dapat dihapus. Gunakan mekanisme revisi untuk memperbaiki data.')->error();
        return back();
    }

    private function generateNomorSertifikat(Carbon $tanggal): string
    {
        $bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][$tanggal->month - 1];
        $tahun = $tanggal->year;
        $urut = Model::whereYear('tanggal_terbit', $tahun)->count() + 1;
        return 'SERT/LAB/' . Str::padLeft($urut, 4, '0') . '/' . $bulanRomawi . '/' . $tahun;
    }
}
