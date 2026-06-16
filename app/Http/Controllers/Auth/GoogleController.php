<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Auth\UserExternal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * Arahkan pengguna ke halaman OAuth Google.
     */
    public function redirect(Request $request)
    {
        // simpan intended url sebelum redirect
        $intended = $request->query('return');
        if ($intended) {
            $request->session()->put('google_intended_url', $intended);
        }

        return Socialite::driver('google')
            ->scopes(['openid', 'profile', 'email'])
            ->redirect();
    }

    /**
     * Handle callback dari Google lalu login/daftar user_external.
     */
    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Throwable $e) {
            Log::error('Google OAuth error', ['err' => $e->getMessage()]);
            flash('Login Google gagal: ' . $e->getMessage())->error();
            return redirect()->route('vendor.login.index');
        }

        $email = $googleUser->getEmail();
        if (! $email) {
            flash('Akun Google tidak memiliki alamat email publik.')->error();
            return redirect()->route('vendor.login.index');
        }

        // 1) Cari berdasarkan google_id, lalu email
        $user = UserExternal::where('google_id', $googleUser->getId())->first();

        if (! $user) {
            $user = UserExternal::where('email', $email)->first();
        }

        if ($user) {
            // Update data profile dari Google
            $user->google_id = $googleUser->getId();
            if (! $user->avatar_url) {
                $user->avatar_url = $googleUser->getAvatar();
            }
            if (empty($user->nama)) {
                $user->nama = $googleUser->getName() ?? $googleUser->getNickname() ?? $email;
            }
            $user->ipaddress = $request->ip();
            $user->device = substr((string) $request->userAgent(), 0, 120);
            $user->status = 'Y';
            $user->save();
        } else {
            // Daftar otomatis
            $username = $this->generateUsername($email);

            $user = UserExternal::create([
                'nama'        => $googleUser->getName() ?? $googleUser->getNickname() ?? $email,
                'email'       => $email,
                'google_id'   => $googleUser->getId(),
                'username'    => $username,
                'password'    => bcrypt(Str::random(32)),
                'avatar_url'  => $googleUser->getAvatar(),
                'status'      => 'Y',
                'profile_lengkap' => 0,
                'ipaddress'   => $request->ip(),
                'device'      => substr((string) $request->userAgent(), 0, 120),
            ]);
        }

        // 2) Login pakai guard pemohon (session based ke provider clients)
        Auth::guard('pemohon')->login($user, true);
        $request->session()->regenerate();
        $request->session()->put('access_pemohon', ['email' => $user->email]);

        // 3) Redirect: kalau profil belum lengkap -> ke profile; selain itu ke dashboard
        $intended = $request->session()->pull('google_intended_url');

        if (! $user->profile_lengkap) {
            flash('Selamat datang, ' . $user->nama . '. Mohon lengkapi profil terlebih dahulu.');
            return redirect()->route('pemohon.profile.edit');
        }

        flash('Selamat datang kembali, ' . $user->nama . '.');
        return redirect($intended ?: route('pemohon.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::guard('pemohon')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('beranda')->withSuccess('Anda telah keluar.');
    }

    private function generateUsername(string $email): string
    {
        $base = Str::slug(Str::before($email, '@'), '.');
        $try = $base;
        $n = 1;
        while (UserExternal::where('username', $try)->exists()) {
            $try = $base . $n;
            $n++;
            if ($n > 50) {
                $try = $base . Str::random(4);
                break;
            }
        }
        return $try;
    }
}
