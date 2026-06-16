<?php

namespace App\Http\Controllers\Admin;

use App\Models\Data\DataUnit as Unit;
use Illuminate\Http\Request;
use App\Models\Component\Menu as Model;
use App\Http\Controllers\Controller;

class MenuController extends Controller
{
    private $viewIndex = 'menu_index';
    private $viewCreate = 'menu_form';
    private $viewEdit = 'menu_edit';
    private $viewShow = 'menu_show';
    private $routePrefix = 'menu';

    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $data=[
            'menus'=>(new  HomeAdminController)->menus(),
            'models' => Model::latest()->get()
        ];
        return view('backend.menu.master.'. $this->viewIndex,$data );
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
            'title' => 'TAMBAH DATA MENU',
            'units' => Unit::latest()->pluck('name','id'),
        ];
        return view('backend.menu.master.' . $this->viewCreate, $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $requestData = $request->validate([
            'units' => 'required',
            'name' => 'required|min:3|max:50',
            'urutan' => 'required',
            'routes' => 'required',
            'icons' => 'required',
            'rdi-status' => 'required',
        ]);
        try {
            Model::create([
                'name'=>$requestData['name'],
                'route'=>$requestData['routes'],
                'status'=>$requestData['rdi-status'],
                'urut'=>$requestData['urutan'],
                'icons'=>$requestData['icons'],
                'unit_id'=>$requestData['units'],
            ])->save();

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
            'title' => 'EDIT DATA MENU',
            'button' => 'SIMPAN',
            'units' => Unit::latest()->pluck('name','id'),
        ];
        return view('backend.menu.master.' . $this->viewEdit, $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $requestData = $request->validate([
            'units' => 'required',
            'name' => 'required|min:3|max:50',
            'urutan' => 'required',
            'routes' => 'required',
            'icons' => 'required',
            'rdi-status' => 'required',
        ]);

        try {

            $modelmenu = Model::findOrFail($id);

            $modelmenu->update([
                    'name'=>$requestData['name'],
                    'route'=>$requestData['routes'],
                    'status'=>$requestData['rdi-status'],
                    'urut'=>$requestData['urutan'],
                    'icons'=>$requestData['icons'],
                    'unit_id'=>$requestData['units'],
                ]);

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
        $modelmenu = Model::findOrFail($id);
        if ($modelmenu->id == 1) {
            flash('Data Tidak bisa dihapus')->error();
            return back();
        }

        $modelmenu->delete();
        flash('data berhasil dihapus');
        return back();
    }
}
