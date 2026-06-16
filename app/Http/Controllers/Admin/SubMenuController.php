<?php

namespace App\Http\Controllers\Admin;

use App\Models\Component\Menu;
use App\Models\Component\Role;
use App\Models\Data\DataUnit;
use App\Models\Component\ListMenu;
use Illuminate\Http\Request;
use App\Models\Component\SubMenu as Model;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class SubMenuController extends Controller
{
    private $viewIndex = 'submenu_index';
    private $viewCreate = 'submenu_form';
    private $viewEdit = 'submenu_edit';
    private $viewShow = 'submenu_show';
    private $routePrefix = 'submenu';

    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        return view('backend.menu.master.'. $this->viewIndex, [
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
            'title' => 'TAMBAH DATA SUBMENU',
            'moduls' => Menu::latest()->pluck('name','id'),
            'lists' => ListMenu::latest()->pluck('name','id'),
            'units' => Unit::latest()->pluck('name','id'),
            'roles' => Role::latest()->pluck('name','id'),
        ];
        return view('backend.menu.master.' . $this->viewCreate, $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(),[
            'mainmenu'=> 'required',
            'listsmenu'=> 'required',
            'units'=> 'required',
            'roles'=> 'required',
            'rdi-status'=> 'required',
            'urutan'=> 'required'
        ]);

        if ($validator->fails()) {
            session()->flash('message', $validator->messages()->first());
            return back()->withInput();
        }
        $input = $request->all();
        try {
            Model::create(
                [
                    'menu_id'=> $input['mainmenu'],
                    'list_id'=> $input['listsmenu'],
                    'unit_id'=> $input['units'],
                    'role_id'=> $input['roles'],
                    'status'=> $input['rdi-status'],
                    'urut'=> $input['urutan']
                ]
            );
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
    public function selected_menu(Request $request)
    {
        try {

            $modul = Menu::where('unit_id',$request->id)->get();

            $data=[
                'error'=>false,
                'code'=>200,
                'data'=>$modul,
            ];
            if($modul){
                return response()->json($data);
            }

        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }
    public function selected_submenu(Request $request)
    {
        try {

            $modul = SubMenu::where('menu_id',$request->id)->first();

            $data=[
                'error'=>false,
                'code'=>200,
                'data'=>$modul,
            ];
            if($modul){
                return response()->json($data);
            }

        } catch (\Exception $e) {
            dd($e->getMessage());
        }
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
            'mainmenu' => Menu::where('unit_id', $models->unit_id)->latest()->pluck('name','id'),
            'lists' => ListMenu::latest()->pluck('name','id'),
            'units' => Unit::latest()->pluck('name','id'),
            'roles' => Role::latest()->pluck('name','id'),
        ];
        return view('backend.menu.master.' . $this->viewEdit, $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $validator = Validator::make($request->all(),[
            'mainmenu'=> 'required',
            'listsmenu'=> 'required',
            'units'=> 'required',
            'roles'=> 'required',
            'rdi-status'=> 'required',
            'urutan'=> 'required'
        ]);

        if ($validator->fails()) {
            session()->flash('message', $validator->messages()->first());
            return back()->withInput();
        }
        $input = $request->all();
        try {

            $modelsubmenu = Model::findOrFail($id);

            $modelsubmenu->update([
                'menu_id'=> $input['mainmenu'],
                'list_id'=> $input['listsmenu'],
                'unit_id'=> $input['units'],
                'role_id'=> $input['roles'],
                'status'=> $input['rdi-status'],
                'urut'=> $input['urutan']
            ]);

            flash('Data berhasil diupdate'); // Complete your flash message
            return redirect()->route('submenu.index');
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
