<?php

namespace App\Http\Controllers\Auth\Admin;

use App\Models\Unit;
use App\Mail\SendEmail;
use App\Models\Data\DataPegawai;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Data\Provinsi;
use App\Models\User as Model;
use App\Models\Vendor;
use App\Models\Event;
use App\Models\Data\DataSiswa;
use App\Models\Auth\UserClient;
use Illuminate\Support\Facades\Auth;
use App\Models\Data\DataMahasiswa;
use App\Models\Data\DataOrganisasi;
use App\Models\Data\PesertaDiklat;
use App\Models\Auth\AuthVerifikasi;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Stevebauman\Location\Facades\Location;
use Symfony\Component\HttpFoundation\IpUtils;

class RegistrasiController extends Controller
{
        public function index(Request $request){
            if($request->session()->has('key-otp-employ')){
                return redirect()->route('employ.form.registrasi');
            }
            $data = [
                'method' => 'POST',
                ];
            return view('backend.login.employ_nik_verifikasi', $data);
        }

        public function index_batal(Request $request){
            if($request->session()->has('key-otp-employ')){
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return view('backend.login.employ_nik_verifikasi');
            }
            return redirect()->route('admin.login');

        }
        // Halaman untuk melakukan verifikasi NIP bagi pegawai
        public function employ_cek_nip(Request $request){
            $validator = Validator::make($request->all(),[
                'nip' => 'required|min:7|max:19',
                'email' => 'required|email',
            ]);

            if ($validator->fails()) {
                flash($validator->messages()->first())->error();
                return back()->withInput();
            }

            $input = $request->all();
            try {
            $dataPegawai = DataPegawai::where('nip',$input['nip'])->first();

            if(!$dataPegawai)
            {
                flash("NIP/NIPB/NRPTT Tidak di temukan...")->error();
                return back()->withInput();
            }

            if($dataPegawai->user_id === null)
            {
                if(Model::where('email',$input['email'])->first()){
                    flash("Email sudah terdaftar sebagai user orang lain, silahkan gunakan email lain..")->error();
                    return back()->withInput();
                }

                if($dataPegawai->unit_id === null)
                    {
                        flash("Penempatan Kerja Anda Belum Terdaftar Hubungi Admin Simdiklat")->error();
                        return back()->withInput();
                    }

                flash("Data pegawai ditemukan dan belum terdaftar sebagai user")->info();
                $data = [
                    'email' => $input['email'],
                    'nip' => $dataPegawai->nip,
                    'nama' => $dataPegawai->nama,
                    'unit' => $dataPegawai->unit->name ?? 'Belum Terdaftar',
                ];
                return redirect()->route('employ.form.registrasi', $data);

            }

            if($dataPegawai->user_id != null)
            {
                flash("Data pegawai ditemukan tetapi sudah terdaftar sebagai user (Hubungi admin..!)")->warning();
                return back()->withInput();
            }

                return false;

            } catch (Exception $e) {
                $errorResponseBody = json_decode($e->getResponse()->getBody('message'), true);
                flash($errorResponseBody['message'])->error();
                return back();
            }
        }
        // Halaman untuk melakukan verifikasi email bagi pegawai
        public function employ_form_registrasi(Request $request){
            $ip = $request->ip();
            $data = [
                'ip' => $ip, // Static IP: $ip = '162.159.24.227';
                'location' => Location::get($ip),
                'email' => $request->session()->get('key-otp-employ')['email'] ?? $request->query('email') ,
                'nip' => $request->session()->get('key-otp-employ')['nip'] ?? $request->query('nip'),
                'nama' => $request->session()->get('key-otp-employ')['nama'] ?? $request->query('nama'),
                'unit' => $request->session()->get('key-otp-employ')['unit'] ?? $request->query('unit'),
                'method' => 'POST',
            ];
            return view('backend.login.employ_form_send_registrasi', $data);
        }
        // Proses untuk mengirimkan OTP ke email pegawai
        public function employ_send_otp(Request $request){
            $validator = Validator::make($request->all(), [
                    'email' => 'required',
                    'kordinat' => 'required',
                ]);
                if ($validator->fails()) {
                    return response()->json(
                        [
                            'error' => true,
                            'message' => $validator->messages()->first(),
                        ],
                        201,
                    );
                }
                $input = $request->all();
                try {
                    $expiration = time()-10;//Menghapus data otp yang sudah lewat dari 70 menit
                    $temp = AuthVerifikasi::where('waktu','<?', $expiration)->get();
                    if($temp){
                        $temp->each->delete();
                    }

                    $otpCreated = AuthVerifikasi::create([
                        'id' => time()+1,
                        'waktu' => time(),
                        'ipaddress' => IpUtils::anonymize($request->ip()),
                        'passcode' => substr(time(), 4, 10),
                        'token' => Hash::make($input['email'].$input['kordinat']),
                        'email' => $input['email'],
                    ]);

                    $data = [
                        'nama' => $input['email'],
                        'otp' => $otpCreated->passcode,
                        'tanggal'=>date('Y-m-d H:i:s')
                    ];

                    $topik="Registrasi";
                    $send = Mail::to($input['email'])->send(new SendEmail($data,$topik));

                    if (!$send) {
                        return response()->json(
                            [
                                'error' => true,
                                'message' => json_encode($send),
                            ],
                            202,
                        );
                    }
                    $value = ['token'=>$otpCreated->token,'email'=>$otpCreated->email,'nip'=>$input['nip'],'nama'=>$input['nama'],'unit'=>$input['unit']];
                    $request->session()->put('key-otp-employ', $value);
                    $request->session()->regenerate();
                    $request->session()->save();
                    return response()->json(
                        [
                            'error' => false,
                            'message' => 'Kirim OTP BERHASIL',
                        ],
                        200,
                    );
                } catch (\Exception $e) {
                    return response()->json(
                        [
                            'error' => true,
                            'message' => $e->getMessage(),
                        ],
                        401,
                    );
                }
        }
        // Halaman untuk melakukan verifikasi OTP bagi pegawai
        public function employ_form_verify_otp(Request $request){
            if(!$request->session()->has('key-otp-employ')){
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('employ.form.registrasi');
            }

            $ip = $request->ip();
            $data = [
                'token' => $request->session()->get('key-otp-employ'),
                'ip' => $ip, // Static IP: $ip = '162.159.24.227';
                'location' => Location::get($ip),
                'method' => 'POST',
            ];
            return view('backend.login.employ_form_verifikasi_otp', $data);
        }
        // Proses untuk menyimpan data pegawai yang sudah melakukan verifikasi OTP serta melakukan registrasi user
        public function employ_send_registrasi(Request $request){
            $validator = Validator::make($request->all(), [
                    'passcode' => 'required|min:6|max:6',
                    'token' => 'required',
                    'kordinat' => 'required',
                    'nip' => 'required',
                    'email' => 'required',
                ]);
                if ($validator->fails()) {
                    return response()->json(
                        [
                            'error' => true,
                            'message' => $validator->messages()->first(),
                        ],
                        200,
                    );
                }
                $input = $request->all();
                try {

                    $passcode = AuthVerifikasi::where('passcode',$input['passcode'])->where('token',$input['token'])->first(); //Mencocokan Kode otp yang sudah dikirim email

                    if (!$passcode) {
                        return response()->json(
                            [
                                'error' => true,
                                'message' => 'Kode OTP invalid..!',
                            ],
                            202,
                        );
                    }

                    $value = Hash::make($passcode->token.$passcode->passcode);
                    $dataPegawai = DataPegawai::where('nip',$input['nip'])->first();
                    //Membuat user baru jika otp valid
                    $user = Model::create([
                        'nama'=> $dataPegawai->nama,
                        'username'=> Str::limit(str_replace(' ','',$dataPegawai->nama), 6, '').date('md'),
                        'password'=>bcrypt($passcode->passcode),
                        'contact'=> str_replace(' ','','-'),
                        'role_id'=> 5,
                        'unit_id'=> $dataPegawai->unit_id,
                        'email'=> $passcode->email,
                        'ipaddress'=> IpUtils::anonymize($request->ip()),
                        'kordinat'=> $input['kordinat']??"",
                    ]);

                     if($user){
                        $data = [
                            'nama' => $user->nama,
                            'username' => $user->username,
                            'email' => $user->email,
                            'password' => $passcode->passcode,
                            'tanggal'=>date('Y-m-d H:i:s')
                        ];

                        $topik="Daftar Diklat";
                        $send = Mail::to($user->email)->send(new SendEmail($data,$topik));

                        if (!$send) {
                            return response()->json(
                                [
                                    'error' => true,
                                    'message' => json_encode($send),
                                ],
                                202,
                            );
                        }
                        $dataPegawai->update([
                            'user_id' => $user->id,
                        ]);
                        $passcode->delete();
                        $request->session()->invalidate();
                        $request->session()->regenerateToken();
                        return response()->json(
                            [
                                'error' => false,
                                'message' => 'Success..',
                            ],
                            200,
                        );
                    }else{
                        return response()->json(
                            [
                                'error' => true,
                                'message' => 'Gagal menyimpan data user..!',
                            ],
                            202,
                        );
                    }

                } catch (\Exception $e) {
                    return response()->json(
                        [
                            'error' => true,
                            'message' => $e->getMessage(),
                        ],
                        401,
                    );
                }
        }

        public function vendor_form_email_otp(Request $request){
            if($request->session()->has('key-otp')){
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }
            $ip = $request->ip();
            $position = Location::get($ip);

            $data = [
                'ip' => $ip, // Static IP: $ip = '162.159.24.227';
                'method' => 'POST',
            ];
            return view('backend.login.vendor_form_email_otp', $data);
        }

        public function vendor_form_verifikasi_otp(Request $request){
            if(!$request->session()->has('key-otp')){
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('vendor.form.email.otp');
            }

            $ip = $request->ip();
            $data = [
                'token' => $request->session()->get('key-otp'),
                'ip' => $ip, // Static IP: $ip = '162.159.24.227';
                'location' => Location::get($ip),
                'method' => 'POST',
            ];
            return view('backend.login.vendor_form_verifikasi_otp', $data);
        }

        public function vendor_registration_index(Request $request){

            if(!$request->session()->has('registrasi')){
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('student.form.email.otp');
            }

            $data = [
                'token' => $request->session()->get('registrasi'),
                'email' => $request->session()->get('registrasi')['email'],
                'kordinat' => $request->session()->get('registrasi')['kordinat'],
                'provinsi' => Provinsi::latest()->pluck('name','id'),
                'jenis_diklat' => Category::latest()->pluck('name','id'),
                'method' => 'POST',
            ];
            return view('backend.login.vendor_registrasi_index', $data);
        }

        public function vendor_registration_save(Request $request){
            try {
                $recaptcha_response = $request->input('g-recaptcha-response');

                if (is_null($recaptcha_response)) {
                    return response()->json(
                        [
                            'error' => true,
                            'message' => 'Silakan Lengkapi Recaptcha untuk melanjutkan',
                        ],
                    201);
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
                    'namaAkun' => 'required|min:3|max:50',
                    'emailAkun' => 'required|email|unique:m_users_client,email',
                    'password' => 'required|min:8',
                    'confirmPassword' => 'required|min:6|same:password',
                    'namaLengkap' => 'required|min:3|max:125',
                    'optionKelamin' => 'required|in:Laki-Laki,Perempuan',
                    'tempatLahir' => 'required|min:3|max:125',
                    'tanggalLahir'=> 'required|min:10|max:10',
                    'phone' => 'required|min:10|max:16',
                    'alamat' => 'required|min:10|max:500',
                    'provinsi'=> 'required|max:125',
                    'kota'=> 'required|max:125',
                    'kecamatan'=> 'required|max:125',
                    'kelurahan'=> 'required|max:125',
                    'Rt'=> 'required|min:3|max:3',
                    'Rw'=> 'required|min:3|max:3',
                    'customRadioIcon'=> 'required|in:Mitra,Vendor',
                    'selectJenis' => 'required|integer',
                    'selectProgram' => 'required|integer',

                    'nikInstansi'=> 'nullable|min:3|max:16',
                    'namaInstansi'=> 'nullable|min:3|max:125',
                    'picInstansi'=> 'nullable|min:3|max:125',
                    'bidangInstansi'=> 'nullable|min:3|max:125',
                    'jabatanInstansi'   => 'nullable|min:3|max:50',
                    'alamatInstansi' => 'nullable|min:3|max:255',
                    'contactInstansi' => 'nullable|min:10|max:16',

                    'nikPerusahaan'   => 'nullable|min:3|max:16',
                    'namaPerusahaan'   => 'nullable|min:3|max:125',
                    'picPerusahaan' => 'nullable|min:3|max:125',
                    'bidangPerusahaan'   => 'nullable|min:3|max:125',
                    'jabatanPerusahaan' => 'nullable|min:3|max:45',
                    'alamatPerusahaan' => 'nullable|min:3|max:255',
                    'contactPerusahaan' => 'nullable|min:10|max:16',

                ]);

                if ($validator->fails()) {
                    return response()->json(
                        [
                        'error' => true,
                        'message' => $validator->messages()->first(),
                        ],
                        201,
                    );
                }

                $input = $request->all();

                if ($response->successful() && $result->success == true) {
                        $cekUser = UserExternal::where('email',$input['emailAkun'])->first();
                        if($cekUser){
                                return response()->json(
                                [
                                    'error' => true,
                                    'message' => 'Data user anda sudah terdaftar hubungi admin..!',
                                ],202);
                            }

                        $user = UserExternal::create([
                            'nama'=> $input['namaAkun'],
                            'username'=> Str::limit(str_replace(' ','',$input['namaAkun']), 6, '').date('md'),
                            'password'=>bcrypt($input['password']),
                            'contact'=> str_replace(' ','',$input['phone']),
                            'role_id'=> 5,
                            'unit_id'=> 72,
                            'email'=> $input['emailAkun'],
                            'ipaddress'=> IpUtils::anonymize($request->ip()),
                            'kordinat'=> $input['kordinat']??"",
                        ]);

                    if($user){

                        if($input['customRadioIcon']=="Vendor"){
                            $cekVendor = DataOrganisasi::where('user_id',$user->id)->where('nik',$input['nikPerusahaan'])->first();
                            if($cekVendor){
                                return response()->json(
                                [
                                    'error' => true,
                                    'message' => 'Data Vendor / Perusahaan anda sudah terdaftar hubungi admin..!',
                                ],202);
                            }

                            $organisasi = DataOrganisasi::create([
                                'nik'=>$input['nikPerusahaan'],
                                'nama'=>$input['namaLengkap'],
                                'jenis_kelamin'=>$input['optionKelamin'],
                                'tempat_lahir'=>$input['tempatLahir'],
                                'tanggal_lahir'=>$input['tanggalLahir'],
                                'alamat'=>$input['alamat'],
                                'provinsi'=>$input['provinsi'],
                                'kota'=>$input['kota'],
                                'kecamatan'=>$input['kecamatan'],
                                'kelurahan'=>$input['kelurahan'],
                                'rt'=>$input['Rt'],
                                'rw'=>$input['Rw'],
                                'nama_organisasi'=>$input['namaPerusahaan'],
                                'bidang_organisasi'=>$input['bidangPerusahaan'],
                                'jabatan_organisasi'=>$input['jabatanPerusahaan'],
                                'alamat_organisasi'=>$input['contactPerusahaan'],
                                'email'=>$user->email,
                                'phone'=>$user->contact,
                                'user_id'=>$user->id,
                            ]);

                            $vendor = Vendor::create([
                                'name'=>$input['namaPerusahaan'],
                                'deskripsi'=>$input['bidangPerusahaan'],
                                'alamat'=>$input['alamatPerusahaan'],
                                'pic'=>$input['picPerusahaan'],
                                'contact'=>$input['contactPerusahaan'],
                            ]);

                            // Tambahan untuk membuat permohonan baru jasa layanan

                        }

                        if($input['customRadioIcon']=="Mitra"){
                            $cekMitra = DataOrganisasi::where('user_id',$user->id)->where('nik',$input['nikInstansi'])->first();
                            if($cekMitra){
                                return response()->json(
                                [
                                    'error' => true,
                                    'message' => 'Data Mitra / Instansi anda sudah terdaftar hubungi admin..!',
                                ],202);
                            }
                            $organisasi = DataOrganisasi::create([
                                'nik'=>$input['nikInstansi'],
                                'nama'=>$input['namaLengkap'],
                                'jenis_kelamin'=>$input['optionKelamin'],
                                'tempat_lahir'=>$input['tempatLahir'],
                                'tanggal_lahir'=>$input['tanggalLahir'],
                                'alamat'=>$input['alamat'],
                                'provinsi'=>$input['provinsi'],
                                'kota'=>$input['kota'],
                                'kecamatan'=>$input['kecamatan'],
                                'kelurahan'=>$input['kelurahan'],
                                'rt'=>$input['Rt'],
                                'rw'=>$input['Rw'],
                                'nama_organisasi'=>$input['namaInstansi'],
                                'bidang_organisasi'=>$input['bidangInstansi'],
                                'jabatan_organisasi'=>$input['jabatanInstansi'],
                                'alamat_organisasi'=>$input['contactInstansi'],
                                'email'=>$user->email,
                                'phone'=>$user->contact,
                                'user_id'=>$user->id,
                            ]);

                            $vendor = Vendor::create([
                                'name'=>$input['namaInstansi'],
                                'deskripsi'=>$input['bidangInstansi'],
                                'alamat'=>$input['alamatInstansi'],
                                'pic'=>$input['picInstansi'],
                                'contact'=>$input['contactInstansi'],
                            ]);


                        }
                    }

                    if($result){
                        $data = [
                            'nama' => $user->nama,
                            'username' => $user->username,
                            'email' => $user->email,
                            'role' => $user->role,
                            'password' => $input['password'],
                            'tanggal'=>date('Y-m-d H:i:s')
                        ];

                        $topik="Daftar SIPENTA";
                        $send = Mail::to($user->email)->send(new SendEmail($data,$topik));

                        if (!$send) {
                            return response()->json(
                                [
                                    'error' => true,
                                    'message' => json_encode($send),
                                ],
                                202,
                            );
                        }

                        $request->session()->invalidate();
                        $request->session()->regenerateToken();
                        return response()->json(
                        [
                            'error' => false,
                            'message' => 'Berhasil Melakukan Registrasi silahkan login untuk melajutkan..',
                        ],200);

                    }else{
                        return response()->json(
                        [
                            'error' => true,
                            'message' => 'Terjadi Kesalahan terhadap sistem, mohon untuk menghubungi kami..',
                        ],202);
                    }

                }
                return response()->json(
                        [
                            'error' => true,
                            'message' => 'Recaptcha tidak valid...',
                        ],
                    201);

            } catch (Exception $e) {
                return response()->json(
                        [
                            'error' => true,
                            'message' => 'Terjadi Kesalahan '.$e->message(),
                        ],
                    401);
            }
        }


        //kirim otp untuk registrasi
        public function sendOTPmail(Request $request)
            {
                $validator = Validator::make($request->all(), [
                    'email' => 'required',
                    'kordinat' => 'required',
                ]);
                if ($validator->fails()) {
                    return response()->json(
                        [
                            'error' => true,
                            'message' => $validator->messages()->first(),
                        ],
                        201,
                    );
                }
                $input = $request->all();
                try {
                    $expiration = time()-10;//Menghapus data otp yang sudah lewat dari 70 menit
                    $temp = AuthVerifikasi::where('waktu','<?', $expiration)->get();
                    if($temp){
                        $temp->each->delete();
                    }

                    $otpCreated = AuthVerifikasi::create([
                        'id' => time()+1,
                        'waktu' => time(),
                        'ipaddress' => IpUtils::anonymize($request->ip()),
                        'passcode' => substr(time(), 4, 10),
                        'token' => Hash::make($input['email'].$input['kordinat']),
                        'email' => $input['email'],
                    ]);

                    $data = [
                        'nama' => $input['email'],
                        'otp' => $otpCreated->passcode,
                        'tanggal'=>date('Y-m-d H:i:s')
                    ];

                    $topik="Registrasi";
                    $send = Mail::to($input['email'])->send(new SendEmail($data,$topik));

                    if (!$send) {
                        return response()->json(
                            [
                                'error' => true,
                                'message' => json_encode($send),
                            ],
                            202,
                        );
                    }
                    $value = $otpCreated->token;
                    $request->session()->put('key-otp', $value);
                    $request->session()->regenerate();
                    $request->session()->save();
                    return response()->json(
                        [
                            'error' => false,
                            'message' => 'Kirim OTP BERHASIL',
                        ],
                        200,
                    );
                } catch (\Exception $e) {
                    return response()->json(
                        [
                            'error' => true,
                            'message' => $e->getMessage(),
                        ],
                        401,
                    );
                }
            }

        public function varifikasiPasscodeOtp(Request $request)
            {
                $validator = Validator::make($request->all(), [
                    'passcode' => 'required|min:6|max:6',
                    'token' => 'required',
                    'kordinat' => 'required',
                ]);
                if ($validator->fails()) {
                    return response()->json(
                        [
                            'error' => true,
                            'message' => $validator->messages()->first(),
                        ],
                        200,
                    );
                }
                $input = $request->all();
                try {

                    $passcode = AuthVerifikasi::where('passcode',$input['passcode'])->where('token',$input['token'])->first(); //Mencocokan Kode otp yang sudah dikirim email

                    if (!$passcode) {
                        return response()->json(
                            [
                                'error' => true,
                                'message' => 'Kode OTP invalid..!',
                            ],
                            202,
                        );
                    }

                    $value = Hash::make($passcode->token.$passcode->passcode);
                    $request->session()->put('registrasi', ['token'=>$value,'email'=>$passcode->email,'kordinat'=>$input['kordinat']]);
                    $request->session()->regenerate();
                    $request->session()->save();

                    $passcode->delete();
                    return response()->json(
                        [
                            'error' => false,
                            'message' => 'Success..',
                        ],
                        200,
                    );
                } catch (\Exception $e) {
                    return response()->json(
                        [
                            'error' => true,
                            'message' => $e->getMessage(),
                        ],
                        401,
                    );
                }
            }

        //kirim otp untuk lupa password
        public function sendOTPLupaPassword(Request $request)
            {
                $validator = Validator::make($request->all(), [
                    'email' => 'required',
                    'token' => 'required',
                ]);
                if ($validator->fails()) {
                    return response()->json(
                        [
                            'error' => true,
                            'message' => $validator->messages()->first(),
                        ],
                        200,
                    );
                }
                $input = $request->all();
                try {

                    // Pemohon (student guard) — tabel m_users_client
                    $is_email = UserClient::where('email', $input['email'])->first();
                    if(!$is_email){
                        return response()->json(
                        [
                            'error' => true,
                            'message' => 'User Email Tidak Terdaftar...!',
                        ],
                        202,);
                    }

                    $expiration = time()-70;//Menghapus data otp yang sudah lewat dari 70 menit
                    $temp = AuthVerifikasi::where('waktu','<?', $expiration)->get();
                    if($temp){
                        $temp->each->delete();
                    }

                    $otpCreated = AuthVerifikasi::create([
                        'id' => time()+10,
                        'waktu' => time(),
                        'ipaddress' => IpUtils::anonymize($request->ip()),
                        'passcode' => (string) random_int(100000, 999999),
                        'token' => $input['token'],
                        'email' => $input['email'],
                    ]);

                    $data = [
                        'nama' => $input['email'],
                        'otp' => $otpCreated->passcode,
                        'tanggal'=>date('Y-m-d H:i:s')
                    ];
                    $topik="Forgot";

                    $send = Mail::to($input['email'])->send(new SendEmail($data,$topik));

                    if (!$send) {
                        return response()->json(
                            [
                                'error' => true,
                                'message' => json_encode($send),
                            ],
                            202,
                        );
                    }
                    return response()->json(
                        [
                            'error' => false,
                            'message' => 'Kirim OTP BERHASIL',
                        ],
                        200,
                    );
                } catch (\Exception $e) {
                    return response()->json(
                        [
                            'error' => true,
                            'message' => $e->getMessage(),
                        ],
                        500,
                    );
                }
            }

        public function varifikasiOtpForgotPassword(Request $request)
            {
                $validator = Validator::make($request->all(), [
                    'passcode' => 'required|digits:6',
                ]);
                if ($validator->fails()) {
                    return response()->json(
                        [
                            'error' => true,
                            'message' => $validator->messages()->first(),
                        ],
                        200,
                    );
                }
                $input = $request->all();
                try {

                    $passcode = AuthVerifikasi::where('passcode', (string) $input['passcode'])->first();

                    if (!$passcode) {
                        return response()->json(
                            [
                                'error' => true,
                                'message' => 'Kode OTP invalid..!',
                            ],
                            202,
                        );
                    }
                    $user = UserClient::where('email', $passcode->email)->first();
                    if (!$user) {
                        $passcode->delete();
                        return response()->json(
                            [
                                'error' => true,
                                'message' => 'Akun tidak ditemukan.',
                            ],
                            202,
                        );
                    }

                    $passcode->delete();
                    $request->session()->put('sipenta_forgot_password_client_id', $user->id);
                    $request->session()->put('sipenta_forgot_password_email', $user->email);

                    return response()->json(
                        [
                            'error' => false,
                            'message' => 'Verifikasi berhasil. Silakan atur password baru.',
                        ],
                        200,
                    );

                } catch (\Exception $e) {
                    return response()->json(
                        [
                            'error' => true,
                            'message' => $e->getMessage(),
                        ],
                        401,
                    );
                }
            }

        public function updateForgotpassword(Request $request)
        {
            $validator = Validator::make($request->all(),[
                    'newPassword' => 'required|min:8',
                    'confirmPassword' => 'required|min:8|same:newPassword',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'error' =>  true,
                    'message' =>  $validator->messages()->all()], 200);
            }

            $input = $request->all();
            try {
                $clientId = $request->session()->get('sipenta_forgot_password_client_id');
                if (!$clientId) {
                    return response()->json([
                        'error' => true,
                        'message' => 'Sesi reset tidak valid atau kadaluarsa. Ulangi dari lupa password.',
                    ], 422);
                }

                $user = UserClient::find($clientId);
                if (!$user) {
                    $request->session()->forget(['sipenta_forgot_password_client_id', 'sipenta_forgot_password_email']);
                    return response()->json([
                        'error' => true,
                        'message' => 'Akun tidak ditemukan.',
                    ], 422);
                }

                $user->password = Hash::make($input['newPassword']);
                $user->save();

                $request->session()->forget(['sipenta_forgot_password_client_id', 'sipenta_forgot_password_email']);

                return response()->json([
                    'error'=>false,
                    'message'=>'Password berhasil diperbarui.',
                ],200);
                } catch (\Exception $e) {
                    return response()->json([
                        'error' => true,
                        'message' => $e->getMessage(),
                        ], 402);
                }
        }
}
