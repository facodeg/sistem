<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Pelatihan as Model;
use App\Http\Controllers\Controller;

class PelatihanController extends Controller
{
    private $viewIndex = 'pelatihan_index';
    private $viewCreate = 'pelatihan_form';
    private $viewEdit = 'pelatihan_form';
    private $viewShow = 'pelatihan_show';
    private $routePrefix = 'pelatihan';

    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        return view('backend.menu.diklat.'. $this->viewIndex, [
            'title' => 'ADMIN | DATA pelatihan PERUSAHAAN',
            'menus'=>(new  HomeAdminController)->menus(),
            'models' => Model::latest()->get(),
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
            'category' => Category::latest()->pluck('name','id'),
            'method' => 'POST',
            'route' => $this->routePrefix . '.store',
            'button' => 'SIMPAN',
            'title' => 'TAMBAH DATA JENIS PELATIHAN',
        ];
        return view('backend.menu.diklat.' . $this->viewCreate, $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $requestData = $request->validate([
            'name' => 'required|min:3|max:50',
            'deskripsi' => 'required|min:3|max:500',
            'category_id' => 'required',
        ]);
        try {

            Model::create($requestData);
            flash('Data Berhasil Disimpan');
            return back();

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
            'category' => Category::latest()->pluck('name','id'),
            'route' => [$this->routePrefix . '.update', $id],
            'title' => 'EDIT JENIS PELATIHAN',
            'button' => 'SIMPAN',
        ];
        return view('backend.menu.diklat.' . $this->viewEdit, $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $requestData = $request->validate([
            'name' => 'required|min:3|max:50',
            'deskripsi' => 'required|min:3|max:500',
            'category_id' => 'required',
        ]);

        try {

            $modelpegawai = Model::findOrFail($id);

            $modelpegawai->update($requestData);

            flash('Data berhasil diupdate'); // Complete your flash message
            return back();
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $modelpegawai = Model::findOrFail($id);
        if ($modelpegawai->id == 1) {
            flash('Data Tidak bisa dihapus')->error();
            return back();
        }

        $modelpegawai->delete();
        flash('data berhasil dihapus');
        return back();
    }
}
