<?php

namespace App\Http\Controllers\Admin;

use App\Models\Data\DataUnit;
use Illuminate\Http\Request;
use App\Models\Data\DataPegawai as Model;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class DataPegawaiController extends Controller
{
    private $viewIndex = 'datapegawai_index';
    private $viewCreate = 'datapegawai_form';
    private $viewEdit = 'datapegawai_edit';
    private $viewShow = 'datapegawai_show';
    private $viewExport = 'datapegawai_export';
    private $viewImport = 'datapegawai_import';
    private $routePrefix = 'pegawai';

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('backend.menu.pegawai.'. $this->viewIndex, [
            'title' => 'ADMIN | DATA PEGAWAI',
            'menus'=>(new  HomeAdminController)->menus(),
            'models' =>  Model::latest()->get(),
        ]);
    }

    public function export()
    {
        return view('backend.menu.pegawai.'. $this->viewExport, [
            'title' => 'ADMIN | EXPORT DATA PEGAWAI',
            'menus'=>(new  HomeAdminController)->menus(),
            'models' => Model::latest()->get(),
            'units' => Unit::latest()->pluck('name','id'),
        ]);
    }

    public function import(Request $request)
    {
        return view('backend.menu.pegawai.'. $this->viewImport, [
            'title' => 'ADMIN | EXPORT DATA PEGAWAI',
            'menus'=>(new  HomeAdminController)->menus(),
        ]);
    }

    public function import_upload(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'files' => 'required|mimes:csv',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' =>  true,
                'message' =>  $validator->messages()->all()], 200);
        }
        $input = $request->all();
        try{
            if ($request->hasFile('files')) {
                $file_n =$request->file('files');
                $fileContents = file($file_n->getPathname());
                foreach ($fileContents as $value){
                    $data = str_getcsv($value);
                    $hasil[]= $data;
                }
                return response()->json([
                    'error' => false,
                    'message' => 'data berhasil di buka',
                    'data' => $hasil,
                    ], 200);
                }
            return response()->json([
                    'error' =>  true,
                    'message' =>  "Gagal Membuka files"], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' =>  true,
                'message' =>  $e->getMessage()], 500);
        }
    }
    public function import_get_data()
    {
        try{
            $file_n = Storage::url('data.csv');
            $file = fopen($file_n, "r");
            $all_data = array();
            $data = fgetcsv($file, 200, ",");
            foreach ($data as $value){
                $name = $value[0];
                $city = $value[1];
                $all_data = $name. " ".$city;

                array_push($array, $all_data);
             }
             fclose($file);
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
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
            'title' => 'TAMBAH DATA PEGAWAI',
            'unit' => Unit::latest()->get(),
        ];
        return view('backend.menu.pegawai.' . $this->viewCreate, $data);
    }

    public function import_prosess(Request $request)
    {

        try {
            $data = $request->input('data');
            $data = str_replace("^",".",$data);
            $data = str_replace("-","+",$data);
            $data = str_replace("_","/",$data);
            $hasil = json_decode(base64_decode($data));

            foreach ($hasil->tables as $key => $value)
                {
                    $pegawai = Model::where('nip',$value[1])->first();
                    if(!$pegawai){
                        Model::create([
                            'nip' => $value[1],
                            'nama' => $value[2],
                            'pendidikan' => $value[3],
                            'perguruan' => $value[4],
                            'sts_kerja' => $value[5],
                            'jabatan' =>$value[6],
                            'profesi' => $value[7],
                            'golongan' =>$value[8],
                            'status' =>'Aktif',
                        ]);
                    }else{
                        $pegawai->update([
                            // 'nip' => $value[1],
                            'nama' => $value[2],
                            'pendidikan' => $value[3],
                            'perguruan' => $value[4],
                            'sts_kerja' => $value[5],
                            'jabatan' =>$value[6],
                            'profesi' => $value[7],
                            'golongan' =>$value[8],
                            'status' =>'Aktif',
                        ]);
                    }

                }
                return response()->json([
                    'error' => false,
                    'message' => 'data berhasil di import',
                    ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'error' =>  true,
                'message' =>  $e->getMessage()], 500);
        }
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'nip' => 'required|unique:m_datapegawais|min:7|max:18',
            'nama' => 'required|min:4|max:60',
            'tgl-masuk' => 'required',
            'pendidikan' => 'required',
            // 'golongan' => 'nullabel',
            'jabatan' => 'required',
            'unit' => 'required',
            'lulus' => 'required',
            'perguruan' =>'required|min:3|max:100',
            'profesi' => 'required',
            'sts_kerja' => 'required',
            'status' => 'required',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:1999',
        ]);

        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }
        $input = $request->all();
        try {


            if ($request->hasFile('image')) {
                $input['image'] = $request->file('image')->store('pegawai/avatar','public');
            }

            Model::create([
                'nip' => $input['nip'],
                'nama' => $input['nama'],
                'tmt_dinas' => $input['tgl-masuk'],
                'golongan' =>$input['golongan'] ??"",
                'jabatan' =>$input['jabatan'],
                'pendidikan' => $input['pendidikan'],
                'perguruan' => $input['perguruan'],
                'thn_lulus' => $input['lulus'],
                'profesi' => $input['profesi'],
                'sts_kerja' => $input['sts_kerja'],
                'status' => $input['status'],
                'unit_id' => $input['unit'],
                'foto' => $input['image'],
            ]);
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
            'title' => 'EDIT DATA PEGAWAI',
            'button' => 'SIMPAN',
            'unit' => Unit::latest()->get(),
        ];
        return view('backend.menu.pegawai.' . $this->viewEdit, $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(),[
            'nip' => 'required|min:7|max:18|unique:m_datapegawais,nip,'. $id,
            'nama' => 'required|min:4|max:60',
            'tgl-masuk' => 'required',
            'pendidikan' => 'required',
            // 'golongan' => 'nullabel',
            'jabatan' => 'required',
            'unit' => 'required',
            'lulus' => 'required',
            'perguruan' =>'required|min:3|max:100',
            'profesi' => 'required',
            'sts_kerja' => 'required',
            'status' => 'required',
            'image' => 'nullabel|image|mimes:jpg,jpeg,png|max:1999',
        ]);

        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }
        $input = $request->all();
        try {

            $modelpegawai = Model::findOrFail($id);

            if ($request->hasFile('image')) {

                if ($modelpegawai->foto) {
                    Storage::delete($modelpegawai->foto);
                }
                $modelpegawai->foto = $request->file('image')->store('pegawai/avatar','public');
            }

            $modelpegawai->update(['nip' => $input['nip'],
                'nama' => $input['nama'],
                'tmt_dinas' => $input['tgl-masuk'],
                'golongan' =>$input['golongan'] ?? "",
                'jabatan' =>$input['jabatan'],
                'pendidikan' => $input['pendidikan'],
                'perguruan' => $input['perguruan'],
                'thn_lulus' => $input['lulus'],
                'profesi' => $input['profesi'],
                'sts_kerja' => $input['sts_kerja'],
                'status' => $input['status'],
                'unit_id' => $input['unit'],
                'foto' => $input['image']??$modelpegawai->foto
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
