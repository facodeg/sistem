<?php

namespace App\Http\Controllers\Admin;

use App\Mail\SendEmail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class EmailSendController extends Controller
{
    public function index()
    {
        //
    }

    public function sendEmail(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'email' => 'required|email|max:255',
            'nama' => 'required|min:3|max:125',
            'subject' => 'required|min:3|max:125',
            'status' => 'required|min:3|max:125',
            'message' => 'required|min:3|max:255',
            'attachment' => 'nullable|min:3|max:255',
        ]);

        if ($validator->fails()) {
                return response()->json([
                    'error' => true,
                    'code'=>201,
                    'message' => $validator->messages()->first(),
                ]);
            }

        $input = $request->all();
        try {
            // Logic to send email goes here
            $user = Auth::guard()->user();
            $topik ='Informasi Diklat';

            $data = [
                    'nama' =>$input['nama'],
                    'email' => $input['email'],
                    'subject' => $input['subject'],
                    'status' => $input['status'],
                    'message' => $input['message'],
                    'admin' => $user->nama,
                    'tanggal'=>date('Y-m-d H:i:s')
                ];

            $send = Mail::to($input['email'])->send(new SendEmail($data,$topik));

            if (!$send) {
                    return response()->json([
                    'error' =>true,
                    'message' => 'Ada masalah pada fungsi aplikasi',
                    ],201);
                }

            return response()->json(['error' => false,'message' => 'Email sent successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => true,'message' => 'Failed to send email', 'error' => $e->getMessage()], 500);
        }
    }

    public function show(string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }

    public function create()
    {
        //
    }
}
