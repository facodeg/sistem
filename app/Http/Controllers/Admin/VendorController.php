<?php

namespace App\Http\Controllers\Admin;

use App\Models\Vendor as Model;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class VendorController extends Controller
{
    private $viewIndex = 'vendor_index';
    private $viewCreate = 'vendor_form';
    private $viewEdit = 'vendor_form';
    private $viewShow = 'vendor_show';
    private $routePrefix = 'vendor';

    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        return view('backend.menu.diklat.'. $this->viewIndex, [
            'title' => 'ADMIN | DATA VENDOR PERUSAHAAN',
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
            'title' => 'TAMBAH DATA vendor DIKLAT',
        ];
        return view('backend.menu.diklat.' . $this->viewCreate, $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $requestData = $request->validate([
            'name' => 'required|min:3|max:150',
            'deskripsi' => 'required|min:3',
            'alamat' => 'required|min:3',
            'pic' => 'required|min:3',
            'contact' => 'required|min:10|max:16',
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
            'route' => [$this->routePrefix . '.update', $id],
            'title' => 'EDIT DATA vendor DIKLAT',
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
            'name' => 'required|min:3|max:150',
            'deskripsi' => 'required|min:3',
            'alamat' => 'required|min:3',
            'pic' => 'required|min:3',
            'contact' => 'required|min:10|max:16',
        ]);

        try {

            $model= Model::findOrFail($id);

            $model->update($requestData);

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
        $model= Model::findOrFail($id);
        if ($model->id == 1) {
            flash('Data Tidak bisa dihapus')->error();
            return back();
        }

        $model->delete();
        flash('data berhasil dihapus');
        return back();
    }
}
