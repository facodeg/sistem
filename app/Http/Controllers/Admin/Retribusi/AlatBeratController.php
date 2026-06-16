<?php

namespace App\Http\Controllers\Admin\Retribusi;

use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Controller;
use App\Models\Retribusi\AlatBerat as Model;
use App\Models\Data\DataUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AlatBeratController extends Controller
{
    private $routePrefix = 'alat-berat';
    private $viewPath = 'backend.menu.sewa.';

    public function index()
    {
        $data = [
            'title' => 'DATA | ALAT BERAT',
            'menus' => (new HomeAdminController)->menus(),
            'models' => Model::with('unit')->latest()->get(),
        ];
        return view($this->viewPath . 'alat_berat_index', $data);
    }

    public function create()
    {
        $data = [
            'model' => new Model(),
            'menus' => (new HomeAdminController)->menus(),
            'method' => 'POST',
            'route' => $this->routePrefix . '.store',
            'button' => 'SIMPAN',
            'title' => 'TAMBAH DATA ALAT BERAT',
            'units' => DataUnit::latest()->pluck('name', 'id'),
            'jenisList' => $this->jenisOptions(),
        ];
        return view($this->viewPath . 'alat_berat_form', $data);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|min:3|max:150',
            'jenis' => 'required',
            'kapasitas' => 'nullable|max:80',
            'merek' => 'nullable|max:80',
            'tahun_buat' => 'nullable|integer|digits:4',
            'nomor_polisi' => 'nullable|max:20',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat,maintenance',
            'status' => 'required|in:tersedia,disewa,maintenance,nonaktif',
            'tarif_per_jam' => 'required|integer|min:0',
            'tarif_per_hari' => 'required|integer|min:0',
            'tarif_mobilisasi_per_km' => 'required|integer|min:0',
            'unit_id' => 'nullable|integer',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'keterangan' => 'nullable',
        ]);

        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }

        $input = $request->all();
        try {
            $input['foto_path'] = null;
            if ($request->hasFile('foto')) {
                $input['foto_path'] = $request->file('foto')->store('retribusi/alat-berat', 'public');
            }

            $count = Model::withTrashed()->count() + 1;
            $kode = 'AB-' . Str::padLeft($count, 4, '0');

            Model::create([
                'kode_alat' => $kode,
                'nama' => $input['nama'],
                'jenis' => $input['jenis'],
                'kapasitas' => $input['kapasitas'] ?? null,
                'merek' => $input['merek'] ?? null,
                'tahun_buat' => $input['tahun_buat'] ?? null,
                'nomor_polisi' => $input['nomor_polisi'] ?? null,
                'kondisi' => $input['kondisi'],
                'status' => $input['status'],
                'tarif_per_jam' => (int) $input['tarif_per_jam'],
                'tarif_per_hari' => (int) $input['tarif_per_hari'],
                'tarif_mobilisasi_per_km' => (int) $input['tarif_mobilisasi_per_km'],
                'unit_id' => $input['unit_id'] ?? null,
                'foto_path' => $input['foto_path'],
                'keterangan' => $input['keterangan'] ?? null,
                'created_by' => Auth::id(),
            ]);

            flash('Data alat berat berhasil disimpan');
            return redirect()->route($this->routePrefix . '.index');
        } catch (\Exception $e) {
            flash($e->getMessage())->error();
            return back()->withInput();
        }
    }

    public function edit(string $id)
    {
        $data = [
            'model' => Model::findOrFail($id),
            'method' => 'PUT',
            'menus' => (new HomeAdminController)->menus(),
            'route' => [$this->routePrefix . '.update', $id],
            'button' => 'SIMPAN',
            'title' => 'EDIT DATA ALAT BERAT',
            'units' => DataUnit::latest()->pluck('name', 'id'),
            'jenisList' => $this->jenisOptions(),
        ];
        return view($this->viewPath . 'alat_berat_form', $data);
    }

    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|min:3|max:150',
            'jenis' => 'required',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat,maintenance',
            'status' => 'required|in:tersedia,disewa,maintenance,nonaktif',
            'tarif_per_jam' => 'required|integer|min:0',
            'tarif_per_hari' => 'required|integer|min:0',
            'tarif_mobilisasi_per_km' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }

        $input = $request->all();
        try {
            $alat = Model::findOrFail($id);

            if ($request->hasFile('foto')) {
                if ($alat->foto_path) {
                    Storage::disk('public')->delete($alat->foto_path);
                }
                $input['foto_path'] = $request->file('foto')->store('retribusi/alat-berat', 'public');
            } else {
                $input['foto_path'] = $alat->foto_path;
            }

            $alat->update([
                'nama' => $input['nama'],
                'jenis' => $input['jenis'],
                'kapasitas' => $input['kapasitas'] ?? null,
                'merek' => $input['merek'] ?? null,
                'tahun_buat' => $input['tahun_buat'] ?? null,
                'nomor_polisi' => $input['nomor_polisi'] ?? null,
                'kondisi' => $input['kondisi'],
                'status' => $input['status'],
                'tarif_per_jam' => (int) $input['tarif_per_jam'],
                'tarif_per_hari' => (int) $input['tarif_per_hari'],
                'tarif_mobilisasi_per_km' => (int) $input['tarif_mobilisasi_per_km'],
                'unit_id' => $input['unit_id'] ?? null,
                'foto_path' => $input['foto_path'],
                'keterangan' => $input['keterangan'] ?? null,
                'updated_by' => Auth::id(),
            ]);

            flash('Data alat berat berhasil diupdate');
            return redirect()->route($this->routePrefix . '.index');
        } catch (\Exception $e) {
            flash($e->getMessage())->error();
            return back()->withInput();
        }
    }

    public function destroy(string $id)
    {
        try {
            $alat = Model::findOrFail($id);

            if ($alat->permohonans()->exists()) {
                flash('Alat berat sudah digunakan pada permohonan, hanya bisa dinonaktifkan.')->error();
                return back();
            }

            $alat->delete();
            flash('Data alat berat berhasil dihapus');
            return back();
        } catch (\Exception $e) {
            flash($e->getMessage())->error();
            return back();
        }
    }

    private function jenisOptions(): array
    {
        return [
            'excavator' => 'Excavator',
            'wheel_loader' => 'Wheel Loader',
            'bulldozer' => 'Bulldozer',
            'vibro_roller' => 'Vibrator Roller',
            'tandem_roller' => 'Tandem Roller',
            'motor_grader' => 'Motor Grader',
            'dump_truck' => 'Dump Truck',
            'crane' => 'Crane',
            'backhoe_loader' => 'Backhoe Loader',
            'asphalt_finisher' => 'Asphalt Finisher',
            'stamper' => 'Stamper',
            'lainnya' => 'Lainnya',
        ];
    }
}
