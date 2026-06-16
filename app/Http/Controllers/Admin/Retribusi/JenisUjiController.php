<?php

namespace App\Http\Controllers\Admin\Retribusi;

use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Controller;
use App\Models\Retribusi\JenisUji as Model;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class JenisUjiController extends Controller
{
    private $routePrefix = 'jenis-uji';
    private $viewPath = 'backend.menu.lab.';

    public function index()
    {
        $data = [
            'title' => 'DATA | JENIS UJI LABORATORIUM',
            'menus' => (new HomeAdminController)->menus(),
            'models' => Model::with('unit')->latest()->get(),
        ];
        return view($this->viewPath . 'jenis_uji_index', $data);
    }

    public function create()
    {
        $data = [
            'model' => new Model(),
            'menus' => (new HomeAdminController)->menus(),
            'method' => 'POST',
            'route' => $this->routePrefix . '.store',
            'button' => 'SIMPAN',
            'title' => 'TAMBAH JENIS UJI',
            'units' => Unit::latest()->pluck('name', 'id'),
            'kategoriList' => $this->kategoriOptions(),
            'satuanList' => $this->satuanOptions(),
        ];
        return view($this->viewPath . 'jenis_uji_form', $data);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_uji' => 'required|min:3|max:200',
            'kategori' => 'required',
            'metode_standar' => 'nullable|max:100',
            'satuan' => 'required',
            'tarif_satuan' => 'required|integer|min:0',
            'unit_id' => 'nullable|integer',
            'is_active' => 'required|in:0,1',
            'deskripsi' => 'nullable',
        ]);

        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }

        $input = $request->all();
        try {
            $count = Model::withTrashed()->count() + 1;
            $kode = 'UJI-' . Str::padLeft($count, 4, '0');

            Model::create([
                'kode_uji' => $kode,
                'nama_uji' => $input['nama_uji'],
                'kategori' => $input['kategori'],
                'metode_standar' => $input['metode_standar'] ?? null,
                'satuan' => $input['satuan'],
                'tarif_satuan' => (int) $input['tarif_satuan'],
                'unit_id' => $input['unit_id'] ?? null,
                'is_active' => (int) $input['is_active'],
                'deskripsi' => $input['deskripsi'] ?? null,
                'created_by' => Auth::id(),
            ]);

            flash('Jenis uji berhasil disimpan');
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
            'title' => 'EDIT JENIS UJI',
            'units' => Unit::latest()->pluck('name', 'id'),
            'kategoriList' => $this->kategoriOptions(),
            'satuanList' => $this->satuanOptions(),
        ];
        return view($this->viewPath . 'jenis_uji_form', $data);
    }

    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'nama_uji' => 'required|min:3|max:200',
            'kategori' => 'required',
            'satuan' => 'required',
            'tarif_satuan' => 'required|integer|min:0',
            'is_active' => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }

        $input = $request->all();
        try {
            $juji = Model::findOrFail($id);
            $juji->update([
                'nama_uji' => $input['nama_uji'],
                'kategori' => $input['kategori'],
                'metode_standar' => $input['metode_standar'] ?? null,
                'satuan' => $input['satuan'],
                'tarif_satuan' => (int) $input['tarif_satuan'],
                'unit_id' => $input['unit_id'] ?? null,
                'is_active' => (int) $input['is_active'],
                'deskripsi' => $input['deskripsi'] ?? null,
                'updated_by' => Auth::id(),
            ]);

            flash('Jenis uji berhasil diupdate');
            return redirect()->route($this->routePrefix . '.index');
        } catch (\Exception $e) {
            flash($e->getMessage())->error();
            return back()->withInput();
        }
    }

    public function destroy(string $id)
    {
        try {
            $juji = Model::findOrFail($id);

            if ($juji->items()->exists()) {
                flash('Jenis uji sudah digunakan pada permohonan, hanya bisa dinonaktifkan.')->error();
                return back();
            }

            $juji->delete();
            flash('Jenis uji berhasil dihapus');
            return back();
        } catch (\Exception $e) {
            flash($e->getMessage())->error();
            return back();
        }
    }

    private function kategoriOptions(): array
    {
        return [
            'tanah' => 'Tanah',
            'aspal' => 'Aspal',
            'beton' => 'Beton',
            'agregat' => 'Agregat',
            'semen' => 'Semen',
            'air' => 'Air',
            'baja' => 'Baja / Tulangan',
            'lainnya' => 'Lainnya',
        ];
    }

    private function satuanOptions(): array
    {
        return [
            'sampel' => 'Sampel',
            'titik' => 'Titik',
            'batch' => 'Batch',
            'benda_uji' => 'Benda Uji',
            'set' => 'Set',
        ];
    }
}
