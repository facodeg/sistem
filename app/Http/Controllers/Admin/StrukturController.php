<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Data\DataStruktur as Model;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Admin\HomeAdminController;

class StrukturController extends Controller
{
    private $viewIndex = 'struktur_index';
    private $viewCreate = 'struktur_form';
    private $viewEdit = 'struktur_edit';
    private $viewShow = 'struktur_show';
    private $routePrefix = 'struktur';

    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        return view('backend.menu.master.'. $this->viewIndex, [
            'title' => 'DATA | STRUKTUR ORGANISASI',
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
            'title' => 'TAMBAH DATA STRUKTUR ORGANISASI',
        ];
        return view('backend.menu.master.' . $this->viewCreate, $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name' => 'required|min:3|max:50|unique:m_strukturs,name',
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
            ]);
            return redirect()->route('struktur.index')->with('message', 'Data Berhasil Disimpan');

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
            'title' => 'EDIT DATA STRUKTUR ORGANISASI',
            'button' => 'SIMPAN',
        ];
        return view('backend.menu.master.' . $this->viewEdit, $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $validator = Validator::make($request->all(),[
            'name' => 'required|min:3|max:50|unique:m_strukturs,name',
        ]);

        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }
        $input=$request->all();
        try {

            $struktur = Model::findOrFail($id);

            $struktur->update(['name'=>$input['name']]);

            // Complete your flash message
            return redirect()->route('struktur.index')->with('message', 'Data berhasil diupdate');
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $modelstruktur = Model::findOrFail($id);
        if ($modelstruktur->id == 1) {
            flash('Data Tidak bisa dihapus')->error();
            return back();
        }

        $modelstruktur->delete();
        flash('data berhasil dihapus');
        return back();
    }
}
