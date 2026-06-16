<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Carbon\Carbon;
use App\Models\Component\Menu;
use App\Models\Data\DataUnit as Unit;
use App\Models\Auth\User;
use App\Models\Data\DataPegawai;
use App\Models\Data\DokumentSpo;
use App\Models\Component\SubMenu;
use App\Models\Component\Category;
use App\Models\Component\FileUpload;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class HomeAdminController extends Controller
{
    public function index(Request $request)
    {
        if(Auth::check())
        {
            $user = Auth::user();
            $years = $request->get('years');
            $data=[
                'Title'=>'Admin | Dashboard',
                'menus'=>$this->menus(),
                'users'=>$user,
                'personil'=>DataPegawai::where('unit_id',$user->unit_id)->get(),
            ];
            return view('backend.menu.dashboard.index',$data);
        }

        if(Auth::guard('vendors')->check()){
            return redirect()->route('vendor');

        }

        return redirect()->route('login')->withErrors(['email' => 'Please login to access the dashboard.',])->onlyInput('email');
    }

    public function upload(Request $request){

        $validator = Validator::make($request->all(),[
            'filename'=>  ['required','max:125'],
            'keterangan'=>  ['required','max:500'],
            'id_spo' =>  ['required','integer'],
            'id_ajuan' =>  ['required','integer'],
            'file_data' =>  ['required','file','mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx','max:5120'],
            'file_type' =>  ['required','in:gambar,dokumen'],
        ]);
            if ($validator->fails()) {
                return response()->json([
                    'error' => true,
                    'code'=>201,
                    'message' => $validator->messages()->first(),
                ]);
            }
        try{

        $input = $request->all();
        $peserta = Ajuan::findOrFail($input['id_ajuan']);
        $fileUploads= [];
        if($request->file('file_data')){

                    $file = $request->file('file_data');
                    $path = $file->store('ajuan/documents','public');

                    $fileUploads= [
                        'filename' => $input['filename'],
                        'file_type' =>  'dokumen',
                        'file_data' => $path,
                        'uploadable_id' => $peserta->id,
                        'spo_id' => $input['id_spo'],
                        'uploadable_type' => Ajuan::class,
                    ];

            FileUpload::insert($fileUploads);

            $response = [
                'error' => false,
                'code'=>200,
                'message' => 'Upload data berhasil..',
            ];
        }else{
            $response = [
                    'error' => true,
                    'code'=>201,
                    'message' => 'Upload data gagal..',
                ];
        }

        return response()->json($response);

        }catch(\Exception $e){
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                ], 401);
        }
    }


    public function profil_index(Request $request)
    {
        if(Auth::check())
        {
            $user = Auth::user();
            $years = $request->get('years');
            $data=[
                'Title'=>'Profil',
                'menus'=>$this->menus(),
                'employ' =>DataPegawai::where('user_id',$user->id)->first(),
                'users'=>$user,
                'logaktivitas'=>'null',
            ];
            return view('backend.menu.user.user_profil',$data);
        }

        return redirect()->route('login')->withErrors(['email' => 'Please login to access the dashboard.',])->onlyInput('email');
    }

    public function profil_change(Request $request)
    {
        if(Auth::check())
        {
            $user = Auth::user();
            $validator = Validator::make($request->all(),[
                'profilName' => 'required|min:3|max:50',
                'profilContact' => 'required|min:6|max:12',
                'profilImage' =>  'required|image|mimes:jpg,jpeg,png|max:1999',
            ]);

            if ($validator->fails()) {
                return json_encode([
                    'error' => true,
                    'message' => $validator->messages()->first(),
                ],201);
            }

            $input = $request->all();
            try {
                $table = User::findOrFail($user->id);
                if ($request->hasFile('profilImage')) {
                    if ($table->foto) {
                        Storage::delete($table->foto);
                    }
                    $input['profilImage'] = $request->file('profilImage')->store('users/avatar','public');
                }

                $table->update([
                    'nama'=> $input['profilName'],
                    'contact'=> $input['profilContact'],
                    'foto'=> $input['profilImage'] ,
                ]);

                return json_encode([
                    'error' => false,
                    'message' => 'Profil berhasil di ubah..',
                ],200);

            } catch (\Exception $e) {
                dd($e->getMessage());
            }
        }
    }

    public function password_index(Request $request)
    {
        if(Auth::check())
        {
            $user = Auth::user();
            $data=[
                'Title'=>'Keamanan Akun',
                'menus'=>$this->menus(),
                'users'=>$user,
            ];
            return view('backend.menu.user.user_password',$data);
        }
        return redirect()->route('login')->withErrors(['email' => 'Please login to access the dashboard.',])->onlyInput('email');
    }

    public function password_change(Request $request)
    {
        if(Auth::check())
        {
            $validator = Validator::make($request->all(),[
                'newPassword' => 'required|min:6',
                'confirmPassword' => 'required|min:6|same:newPassword',
            ]);

            if ($validator->fails()) {
                flash($validator->messages()->first())->error();
                return back()->withInput();
            }

            $input = $request->all();
            try {
                Auth::user()->update([
                    'password'=> bcrypt( $input['newPassword']),
                ]);

                flash('Password berhasil di ubah..');
                return back()->withInput();
            } catch (\Exception $e) {
                dd($e->getMessage());
            }
        }
        return redirect()->route('login')->withErrors(['email' => 'Please login to access the dashboard.',])->onlyInput('email');
    }

    public function employ_index(Request $request)
    {
        if(Auth::check())
        {
            $user = Auth::user();
            $employ = DataPegawai::where('user_id',$user->id)->first();
            $data=[
                'title'=>'Data Pegawai',
                'menus'=>$this->menus(),
                'users'=>$user,
                'model' =>  $employ,
                'method' => 'POST',
                'route' => ['dashboard.employ.change',$user->id],
                'button' => 'SIMPAN',
                'unit' => Unit::latest()->get(),
            ];
            return view('backend.menu.user.user_employ',$data);
        }

        return redirect()->route('login')->withErrors(['email' => 'Please login to access the dashboard.',])->onlyInput('email');
    }

    public function employ_change(Request $request, string $id)
    {
        if(Auth::check())
        {
            $validator = Validator::make($request->all(),[
                'nip' => 'required|min:18|max:18',
                'nama' => 'required|min:4|max:60',
                'tgl-masuk' => 'required',
                'pendidikan' => 'required',
                'golongan' => 'nullable',
                'jabatan' => 'required',
                'unit' => 'required',
                'lulus' => 'required',
                'perguruan' =>'required|min:4|max:100',
                'profesi' => 'required',
                'sts_kerja' => 'required',
                'status' => 'required',
                'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2999',
            ]);

            if ($validator->fails()) {
                flash($validator->messages()->first())->error();
                return back()->withInput();
            }
            $user = Auth::user();
            $input = $request->all();
            try {
                $employ = DataPegawai::where('user_id',$user->id)->orWhere('nip',$input['nip'])->first();
                if(!$employ){
                    if ($request->hasFile('image')) {
                        $input['image'] = $request->file('image')->store('pegawai/avatar','public');
                    }
                    DataPegawai::create([
                        'nip' => $input['nip'],
                        'nama' => $input['nama'],
                        'tmt_dinas' => $input['tgl-masuk'],
                        'golongan' =>$input['golongan'],
                        'jabatan' =>$input['jabatan'],
                        'pendidikan' => $input['pendidikan'],
                        'perguruan' => $input['perguruan'],
                        'thn_lulus' => $input['lulus'],
                        'profesi' => $input['profesi'],
                        'sts_kerja' => $input['sts_kerja'],
                        'status' => $input['status'],
                        'unit_id' => $input['unit'],
                        'user_id' => $user->id,
                        'foto' => $input['image'] ?? null,
                    ]);
                    flash('Data Berhasil Disimpan');
                    return back();
                }else {

                    if ($request->hasFile('image')) {
                        if ($employ->foto) {
                            Storage::delete($employ->foto);
                        }
                        $employ->foto = $request->file('image')->store('pegawai/avatar','public');
                    }

                    $employ->update([
                        'nip' => $input['nip'],
                        'nama' => $input['nama'],
                        'tmt_dinas' => $input['tgl-masuk'],
                        'golongan' =>$input['golongan'],
                        'jabatan' =>$input['jabatan'],
                        'pendidikan' => $input['pendidikan'],
                        'perguruan' => $input['perguruan'],
                        'thn_lulus' => $input['lulus'],
                        'profesi' => $input['profesi'],
                        'sts_kerja' => $input['sts_kerja'],
                        'status' => $input['status'],
                        'unit_id' => $input['unit'],
                        'user_id' => $user->id,
                        'foto' => $employ->foto,
                    ]);

                    flash('Data di update..');
                    return back();
                }

            } catch (\Exception $e) {
                dd($e->getMessage());
            }
        }

        return redirect()->route('login')->withErrors(['email' => 'Please login to access the dashboard.',])->onlyInput('email');
    }

    public function sosial_index()
    {
        if(Auth::check())
        {
            $data=[
                'Title'=>'Data Sosial',
                'menus'=>$this->menus(),
                'users'=>User::findOrFail(Auth::user()->id),
            ];
            return view('backend.menu.user.user_sosial',$data);
        }

        return redirect()->route('login')->withErrors(['email' => 'Please login to access the dashboard.',])->onlyInput('email');
    }
    public function dokument_index()
    {
        if(Auth::check())
        {
            $data=[
                'Title'=>'Dokument',
                'model' =>  DataPegawai::where('user_id',Auth::user()->id)->first(),
                'menus'=>$this->menus(),
                'users'=>User::findOrFail(Auth::user()->id),
                'category' => Category::latest()->pluck('name','id'),
            ];
            return view('backend.menu.user.user_dokument',$data);
        }

        return redirect()->route('login')->withErrors(['email' => 'Please login to access the dashboard.',])->onlyInput('email');
    }

    public function menus(){
        try {
            $result=[];
            $user = Auth::user();
            $menu = Menu::where('status','Y')->where('unit_id',$user->unit_id)->orderBy('urut', 'ASC')->get();
            foreach($menu as $values){
                $submenu = SubMenu::where('menu_id',$values->id)->where('role_id',$user->role_id)->orderBy('urut', 'ASC')->get();
                $result[]=[
                    'name'=>$values->name,
                    'route'=>$values->route,
                    'icons'=>$values->icons,
                    'submenu'=>$submenu
                    ];
            }
            return $result;
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
