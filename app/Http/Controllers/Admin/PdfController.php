<?php

namespace App\Http\Controllers\Admin;

use PDF;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PdfController extends Controller
{

    public function generatePDF(Request $request)

    {
        try{
        if(Auth::check())
            {
                $input = $request->get('link');
                $data = [
                    'title' => 'Repository Diklat RSUD Leuwiliang',
                    'date' => date('m/d/Y')
                ];
                $link = Storage::url($input);
                // $pdf = PDF::loadView($link, $data);
                // return $pdf->download('itsolutionstuff.pdf');
                return print($link);
            }
        }catch (Exception $th){
            dd($th->getMessage()) ;
        }

    }
}