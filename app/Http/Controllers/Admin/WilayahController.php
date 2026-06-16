<?php

namespace App\Http\Controllers\Admin;

use App\Models\Data\Kota;
use Illuminate\Http\Request;
use App\Models\Data\Provinsi;
use App\Models\Data\Kecamatan;
use App\Models\Data\Kelurahan;
use App\Http\Controllers\Controller;

class WilayahController extends Controller
{
    //menampilkan tabel provinsi
    public function views_provinsi(Request $request){
        try{
            $menu = Provinsi::latest()->get();
            return response()->json([
                'error'=>false,
                'message'=>'success',
                'data'=>$menu,
                ],200);

        }catch (\Exception $e)
        {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                ], 401);
        }
    }

    public function views_kota(Request $request){
        try{
            $menu = Kota::latest()->get();
            return response()->json([
                'error'=>false,
                'message'=>'success',
                'data'=>$menu,
                ],200);

        }catch (\Exception $e)
        {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                ], 401);
        }
    }

    public function get_kota(Request $request,$id){
        try{
            $menu = Kota::where('idprovinsi', $id)->get();
            return response()->json([
                'error'=>false,
                'message'=>'success',
                'data'=>$menu,
                ],200);

        }catch (\Exception $e)
        {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                ], 401);
        }
    }

     public function views_kecamatan(Request $request){
        try{
            $menu = Kecamatan::latest()->get();
            return response()->json([
                'error'=>false,
                'message'=>'success',
                'data'=>$menu,
                ],200);

        }catch (\Exception $e)
        {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                ], 401);
        }
    }

    public function  get_kecamatan(Request $request, $id){
        try{
            $menu = Kecamatan::where('idkota', $id)->get();
            return response()->json([
                'error'=>false,
                'message'=>'success',
                'data'=>$menu,
                ],200);

        }catch (\Exception $e)
        {
            return response()->json([
                'error' =>true,
                'message' => $e->getMessage(),
                ], 401);
        }
    }

    public function views_kelurahan(Request $request){
        try{
            $menu = Kelurahan::latest()->get();
            return response()->json([
                'error'=>false,
                'message'=>'success',
                'data'=>$menu,
                ],200);

        }catch (\Exception $e)
        {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                ], 401);
        }
    }

    public function get_kelurahan(Request $request,$id){
        try{
            $menu = Kelurahan::where('idKecamatan', $id)->get();
            return response()->json([
                'error'=>false,
                'message'=>'success',
                'data'=>$menu,
                ],200);

        }catch (\Exception $e)
        {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                ], 401);
        }
    }
}
