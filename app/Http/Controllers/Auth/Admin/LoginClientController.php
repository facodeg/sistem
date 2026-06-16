<?php

namespace App\Http\Controllers\Auth\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

/**
 * Login pemohon publik / instansi.
 *
 * Konsolidasi (Req 9 / Task 4.1): seluruh alur pemohon memakai guard `pemohon`
 * (model UserExternal / tabel m_users_external), selaras dengan login Google
 * (GoogleController) dan portal pemohon (PemohonPortalController). Sebelumnya
 * login ini keliru memakai guard `vendors` (UserClient) sehingga terputus dari
 * portal.
 */
class LoginClientController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except(['logout', 'vendor_logout']);
    }

    public function index(Request $request)
    {
        if (Auth::guard('pemohon')->check()) {
            return redirect()->route('pemohon.dashboard');
        }

        return view('backend.login.vendor_login_index');
    }

    public function auth(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email-username' => 'required|string',
            'password' => 'required|string|min:6|max:50',
        ]);

        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }

        $login = $request->input('email-username');
        $loginType = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $loginType => $login,
            'password' => $request->input('password'),
        ];

        $remember = (bool) $request->input('remember', false);

        if (Auth::guard('pemohon')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->route('pemohon.dashboard')->withSuccess('Berhasil masuk.');
        }

        flash('Email/username atau password salah.')->error();
        return back()->withInput();
    }

    public function vendor_logout(Request $request)
    {
        Auth::guard('pemohon')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login.home')->withSuccess('Anda telah keluar.');
    }
}
