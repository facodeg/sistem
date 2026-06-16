<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Component\Role as Model;
class RoleController extends Controller
{
    private $viewIndex = 'roles_index';
    private $viewCreate = 'roles_form';
    private $viewEdit = 'roles_form';
    private $viewShow = 'roles_show';
    private $routePrefix = 'role';

    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        return view('backend.menu.master.'. $this->viewIndex, [
            'title' => 'DATA ROLES',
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
            'title' => 'TAMBAH DATA ROLES',
        ];
        return view('backend.menu.master.' . $this->viewCreate, $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $requestData = $request->validate([
            'name' => 'required|min:3|max:10',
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
            'title' => 'EDIT DATA ROLES',
            'button' => 'SIMPAN',
        ];
        return view('backend.menu.master.' . $this->viewEdit, $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $requestData = $request->validate([
            'name' => 'required|min:3|max:10',
        ]);

        try {

            $modelroles = Model::findOrFail($id);

            $modelroles->update($requestData);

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
        $modelroles = Model::findOrFail($id);
        if ($modelroles->id == 1) {
            flash('Data Tidak bisa dihapus')->error();
            return back();
        }

        $modelroles->delete();
        flash('data berhasil dihapus');
        return back();
    }
}
