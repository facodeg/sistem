<?php

namespace App\Http\Controllers\Admin;

use App\Models\Data\DataSosial as Model;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DataSosialController extends Controller
{
    private $viewIndex = 'datasosial_index';
    private $viewCreate = 'datasosial_form';
    private $viewEdit = 'datasosial_form';
    private $viewShow = 'datasosial_show';
    private $routePrefix = 'sosial';

    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        return view('backend.menu.pegawai.'. $this->viewIndex, [
            'title' => 'ADMIN | DATA SOSIAL',
            'menus'=>(new  HomeAdminController)->menus(),
            'models' => Model::latest()->paginate(1000)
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
            'title' => 'TAMBAH DATA sosial ORGANISASI',
        ];
        return view('backend.menu.pegawai.' . $this->viewCreate, $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $requestData = $request->validate([
            'name' => 'required|min:3|max:50',
            'email' => 'required|unique:m_sosials',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:1999',
            'role' => 'required',
            'sosial' => ['required'],
            'password' => 'required',
        ]);
        try {

        $requestData['password'] = bcrypt($requestData['password']);


        if ($request->hasFile('image')) {
            $requestData['image'] = $request->file('image')->store('pejabat/avatar','public');
        }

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
            'title' => 'EDIT DATA sosial',
            'button' => 'SIMPAN',
            'sosial' => Model::latest()->pluck('nama','id'),
            'role' => Role::latest()->pluck('name','id'),
        ];
        return view('backend.menu.pegawai.' . $this->viewEdit, $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $requestData = $request->validate([
            'name' => 'required|min:3|max:50',
            'email' => 'required|unique:tb_sosials,email,' . $id,
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:1999',
            'role' => 'required',
            'sosial' => ['required'],
            'password' => 'nullable',
        ]);

        try {

            $modelsosial = Model::findOrFail($id);


            if ($requestData['password'] == null) {
                unset($requestData['password']);
            } else {
                $requestData['password'] = bcrypt($requestData['password']);
            }

            if ($request->hasFile('image')) {

                if ($modelsosial->foto) {
                    Storage::delete($modelsosial->foto);
                }
                $modelsosial->foto = $request->file('image')->store('pejabat/avatar','public');
            }

            $modelsosial->update($requestData);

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
        $modelsosial = Model::findOrFail($id);
        if ($modelsosial->id == 1) {
            flash('Data Tidak bisa dihapus')->error();
            return back();
        }

        $modelsosial->delete();
        flash('data berhasil dihapus');
        return back();
    }
}
