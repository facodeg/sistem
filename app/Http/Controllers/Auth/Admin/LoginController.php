<?php

namespace App\Http\Controllers\Auth\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\IpUtils;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except([
            'logout', 'admin/dashboard'
        ]);
    }

    public function index(){
        if(Auth::check()){
            return redirect()->route('dashboard.index');
        }
        if(Auth::guard('vendors')->check()){
            return redirect()->route('vendor');
        }
        return view('backend.login.login_form');
    }

    public function auth(Request $request){
        try {
            $recaptcha_response = $request->input('g-recaptcha-response');

            if (is_null($recaptcha_response)) {
                flash('Silakan Lengkapi Recaptcha untuk melanjutkan')->error();
                return back();
            }

            $url = "https://www.google.com/recaptcha/api/siteverify";

            $body = [
                'secret' => config('services.recaptcha.secret'),
                'response' => $recaptcha_response,
                'remoteip' => IpUtils::anonymize($request->ip()) //anonymize the ip to be GDPR compliant. Otherwise just pass the default ip address
            ];

            $response = Http::asForm()->post($url, $body);

            $result = json_decode($response);

            $validator = Validator::make($request->all(),[
                'email' => 'required|email',
                'password' => 'required|string|min:6',

            ]);

            if ($validator->fails()) {
                flash($validator->messages()->first())->error();
                return back()->withInput();
            }
            $input = $request->all();
            $loginType = filter_var($input['email'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

            $credentials = [
                $loginType => $input['email'],
                'password' => $input['password']
            ];

            if(Auth::attempt($credentials))
            {
                if ($response->successful() && $result->success == true) {
                    $request->session()->put('access_admin');
                    $request->session()->regenerate();
                    return redirect()->route('dashboard.index')->withSuccess('You have successfully logged in!');
                }
                else{
                    flash('Silakan Lengkapi Recaptcha untuk melanjutkan')->error();
                    return back();
                }
            }
                flash('username or password salah..!')->error();
                return back();
            } catch (Exception $e) {
                //throw $th;
            }
        }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('beranda')->withSuccess('You have logged out successfully!');
    }

}
