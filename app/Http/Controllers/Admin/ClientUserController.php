<?php

namespace App\Http\Controllers\Admin;

use App\Models\Component\Role;
use App\Models\Data\DataUnit;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Auth\UserClient as Model;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Admin\HomeAdminController;

class ClientUserController extends Controller
{
    private $viewIndex = 'client_index';
    private $viewCreate = 'client_form';
    private $viewEdit = 'client_edit';
    private $viewShow = 'client_profil';
    private $routePrefix = 'client_user';

    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        // $modelUsers = Model::Latest()->paginate(50);
        // $data['models'] = $modelUsers;
        return view('backend.menu.client.'. $this->viewIndex, [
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
            'title' => 'TAMBAH DATA USER',
            'role' => Role::latest()->pluck('name','id'),
            'unit' => Unit::latest()->pluck('name','id'),
        ];
        return view('backend.menu.user.' . $this->viewCreate, $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'nama' => 'required|min:3|max:50',
            'email' => 'required|unique:m_users',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:1999',
            'role' => 'required',
            'unit' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            session()->flash('message', $validator->messages()->first());
            return back()->withInput();
        }

        $input = $request->all();
        try {

            if ($request->hasFile('image')) {
                $input['image'] = $request->file('image')->store('users/avatar','public');
            }

            $name = Str::replace(' ', '',$input['nama']);

            Model::create([
                'nama'=> $input['nama'],
                'username'=> Str::limit($name, 6, '').date('md'),
                'password'=> bcrypt( $input['password']),
                'role_id'=> $input['role'],
                'unit_id'=> $input['unit'],
                'email'=> $input['email'],
                'foto'=> $input['image'],
            ]);

            session()->flash('message', 'Data Berhasil Disimpan','success');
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
            'title' => 'EDIT DATA USER',
            'button' => 'SIMPAN',
            'role' => Role::latest()->pluck('name','id'),
            'unit' => Unit::latest()->pluck('name','id'),
        ];
        return view('backend.menu.user.' . $this->viewEdit, $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $validator = Validator::make($request->all(),[
            'nama' => 'required|min:3|max:50',
            'email' => 'required|unique:m_users,email,' . $id,
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:1999',
            'role' => 'required',
            'unit' => 'required',
            'rdi-status' => 'required',
            'password' => 'nullable',
        ]);

        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }

        $input = $request->all();
        try {

            $modelUser = Model::findOrFail($id);


            if ($input['password'] == null) {
                unset($input['password']);
            } else {
                $modelUser->password = bcrypt($input['password']);
            }

            if ($request->hasFile('image')) {

                if ($modelUser->foto) {
                    Storage::delete($modelUser->foto);
                }
                $input['image'] = $request->file('image')->store('users/avatar','public');
            }

            $modelUser->update([
                'nama'=>$input['nama'],
                'email'=>$input['email'],
                'role_id'=>$input['role'],
                'unit_id'=>$input['unit'],
                'status'=>$input['rdi-status'],
                'foto'=> $input['image']??$modelUser->foto,
            ]);
            flash($validator->messages()->first());
            return back()->withInput();
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $modelUser = Model::findOrFail($id);
        if ($modelUser->id == 1) {
            flash('Data Tidak bisa dihapus')->error();
            return back();
        }

        $modelUser->delete();
        flash('data berhasil dihapus');
        return back();
    }
}
