<?php

namespace App\Http\Controllers\Vendors;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

use App\Models\Data\DataVendor;
use App\Models\Data\DataOrganisasi;
use App\Models\Data\DokumentSpo;
use App\Models\Component\Category;
use App\Models\Component\FileUpload;
use Illuminate\Http\Request;

class HomeVendorController extends Controller
{
    public function index(Request $request)
    {
        if(Auth::guard('vendors')->check())
        {
                $user = Auth::guard('vendors')->user();
                $data=[
                    'Title'=>'E-Office | Dashboard',
                    'menus'=>$this->menus(),
                    'users'=>$user,
                ];
            return view('backend.menu.vendors.vendor_dashboard',$data);
        }
        return redirect()->route('login.home');
    }
    public function menus(){
        try {
            $result=[];
            $user = Auth::guard('vendors')->user();
            $menu = Menu::where('status','Y')->where('unit_id',$user->unit_id)->get();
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
    private function vendor_sop_doc(){

        $acount = Auth::guard('vendors')->user();
        if($acount){

            $client = DataOrganisasi::where('user_id',$acount->id)->first();
            // $event = Event::where('client_id',$acount->id)->latest()->first();

            $result =[
                'client'=>$client,
                'event'=>$event,
                // 'spo'=>DokumentSpo::where('id_program_diklat',$event->program_id)->get(),
                'dokument'=>$fileUploads = FileUpload::where('uploadable_id',$event->id)->where('uploadable_type',Event::class)->get(),
            ];

            return $result;
        }
        return false;
    }

    public function upload(Request $request){

        $validator = Validator::make($request->all(),[
            'filename'=>  ['required','max:125'],
            'keterangan'=>  ['required','max:500'],
            'id_spo' =>  ['required','integer'],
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
        $acount = Auth::guard('vendors')->user();
        $peserta = Event::where('client_id',$acount->id)->first();
        $input = $request->all();
        $fileUploads= [];
        if($request->file('file_data')){
                    $file = $request->file('file_data');
                    $path = $file->store('event/documents','public');

                    $fileUploads= [
                        'filename' => $input['filename'],
                        'file_type' =>  'dokumen',
                        'file_data' => $path,
                        'uploadable_id' => $peserta->id,
                        'spo_id' => $input['id_spo'],
                        'uploadable_type' => Event::class,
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
}
