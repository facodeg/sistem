<?php

namespace App\Http\Controllers\Admin;

use App\Models\Struktur;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Data\DataUnit as Model;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class UnitController extends Controller
{
    private $viewIndex = 'unit_index';
    private $viewCreate = 'unit_form';
    private $viewEdit = 'unit_edit';
    private $viewShow = 'unit_show';
    private $routePrefix = 'unit';

    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        return view('backend.menu.master.'. $this->viewIndex, [
            'title' => 'DATA | UNIT ORGANISASI',
            'menus'=>(new  HomeAdminController)->menus(),
            'models' => Model::latest()->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = [
            'model' => new Model(),
            'menus'=>(new  HomeAdminController)->menus(),
            'method' => 'POST',
            'route' => $this->routePrefix . '.store',
            'button' => 'SIMPAN',
            'title' => 'TAMBAH DATA UNIT ORGANISASI',
            'struktur' => Struktur::latest()->pluck('name','id'),
        ];
        return view('backend.menu.master.' . $this->viewCreate, $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name' => 'required|min:3|max:50|unique:m_units,name',
            'struktur' => 'required',
        ]);
        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }
        $input=$request->all();

        try {
            $count = Model::count()+1;
            Model::create([
                'name'=>$input['name'],
                'code'=>Str::padLeft($count, 3,'0'),
                'struktur_id'=>$input['struktur'],
            ]);

            flash('Data Berhasil Disimpan');
            return redirect()->route('unit.index');

        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = [
            'model' => Model::findOrFail($id),
            'method' => 'PUT',
            'menus'=>(new  HomeAdminController)->menus(),
            'route' => [$this->routePrefix . '.update', $id],
            'title' => 'EDIT DATA UNIT',
            'button' => 'SIMPAN',
            'struktur' => Struktur::latest()->pluck('name','id'),
        ];
        return view('backend.menu.master.' . $this->viewEdit, $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $validator = Validator::make($request->all(),[
            'name' => 'required|min:3|max:50|unique:m_units,name,' . $id,
            'struktur' => 'required',
        ]);
        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }
        $input=$request->all();
        try {

            $modelunit = Model::findOrFail($id);

            $modelunit->update([
                'name'=>$input['name'],
                'struktur_id'=>$input['struktur'],
            ]);
            return redirect()->route('unit.index')->with('message','Data berhasil diupdate');
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $modelunit = Model::findOrFail($id);
        if ($modelunit->id == 1) {
            flash('Data Tidak bisa dihapus')->error();
            return back();
        }

        $modelunit->delete();
        flash('data berhasil dihapus');
        return back();
    }
}
