<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Component\ListMenu as Model;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;

class ListmenuController extends Controller
{
    private $viewIndex = 'listmenu_index';
    private $viewCreate = 'listmenu_form';
    private $viewEdit = 'listmenu_edit';
    private $viewShow = 'listmenu_show';
    private $routePrefix = 'listmenu';

    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        return view('backend.menu.master.'. $this->viewIndex, [
            'menus'=>(new  HomeAdminController)->menus(),
            'models' => Model::latest()->paginate(50),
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
            'title' => 'TAMBAH DATA SUBMENU',
        ];
        return view('backend.menu.master.' . $this->viewCreate, $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(),[
            'name'=> 'required',
            'routes'=> 'required',
            'deskripsi'=> 'required',
        ]);

        if ($validator->fails()) {
            session()->flash('message', $validator->messages()->first());
            return back()->withInput();
        }
        $input = $request->all();
        try {
            Model::create(
                [
                    'name'=> $input['name'],
                    'routes'=> $input['routes'],
                    'keterangan'=> $input['deskripsi'],
                ]
            );
            return redirect()->route('listmenu.index')->with('message','Data Berhasil Disimpan');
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
        $models = Model::findOrFail($id);
        $data = [
            'model' => $models,
            'method' => 'PUT',
            'menus'=>(new  HomeAdminController)->menus(),
            'route' => [$this->routePrefix . '.update', $id],
            'title' => 'EDIT DATA SUBMENU',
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
            'name'=> 'required',
            'routes'=> 'required',
            'deskripsi'=> 'required',
            'rdi-status'=> 'required',
        ]);

        if ($validator->fails()) {
            session()->flash('message', $validator->messages()->first());
            return back()->withInput();
        }
        $input = $request->all();
        try {

            $modelsubmenu = Model::findOrFail($id);

            $modelsubmenu->update([
                'name'=> $input['name'],
                'routes'=> $input['routes'],
                'keterangan'=> $input['deskripsi'],
                'status'=> $input['rdi-status'],
            ]);

            return redirect()->route('listmenu.index')->with('message','Data berhasil diupdate');
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $modelsubmenu = Model::findOrFail($id);
        if ($modelsubmenu->id == 1) {
            flash('Data Tidak bisa dihapus')->error();
            return back();
        }

        $modelsubmenu->delete();
        flash('data berhasil dihapus');
        return back();
    }
}
