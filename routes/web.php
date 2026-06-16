<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Admin\PdfController;
use App\Http\Controllers\Admin\EmailSendController;

// Admin — Retribusi
use App\Http\Controllers\Admin\Retribusi\AlatBeratController;
use App\Http\Controllers\Admin\Retribusi\TarifController;use App\Http\Controllers\Admin\Retribusi\DokumentRetribusiController;
use App\Http\Controllers\Admin\Retribusi\JenisUjiController;
use App\Http\Controllers\Admin\Retribusi\JadwalAlatController;
use App\Http\Controllers\Admin\Retribusi\RekapPadController;
use App\Http\Controllers\Admin\Retribusi\RekapHarianController;
use App\Http\Controllers\Admin\Retribusi\SkrdController;
use App\Http\Controllers\Admin\Retribusi\LaporanController;
use App\Http\Controllers\Admin\Retribusi\NotaDinasController;
use App\Http\Controllers\Admin\Retribusi\PerjanjianSewaController;
use App\Http\Controllers\Admin\Retribusi\DokumenRetribusiController;
use App\Http\Controllers\Admin\Retribusi\PermohonanSewaController;
use App\Http\Controllers\Admin\Retribusi\PermohonanUjiController;
use App\Http\Controllers\Admin\Retribusi\SewaPembayaranController;
use App\Http\Controllers\Admin\Retribusi\SewaBastController;
use App\Http\Controllers\Admin\Retribusi\UjiPembayaranController;
use App\Http\Controllers\Admin\Retribusi\SertifikatUjiController;

// Admin — Manajemen & Lainnya
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AjuanController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\Admin\SubMenuController;
use App\Http\Controllers\Admin\WilayahController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ListmenuController;
use App\Http\Controllers\Admin\StrukturController;

use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Admin\PelatihanController;
use App\Http\Controllers\Admin\DataSosialController;
use App\Http\Controllers\Admin\DataPegawaiController;

// Auth Management
use App\Http\Controllers\Admin\ClientUserController;

use App\Http\Controllers\Auth\Admin\LoginController;
use App\Http\Controllers\Auth\Admin\RegistrasiController;
use App\Http\Controllers\Auth\Admin\LoginClientController;


// Frontend Controllers
use App\Http\Controllers\Frontend\LandingPageController;
use App\Http\Controllers\Frontend\FrontendAuthController;
use App\Http\Controllers\Frontend\KatalogController;
use App\Http\Controllers\Frontend\InformasiController;
use App\Http\Controllers\Frontend\PemohonDashboardController;
use App\Http\Controllers\Frontend\PemohonPortalController;
use App\Http\Controllers\Frontend\PemohonFlowController;

// Vendor Management Controllers
use App\Http\Controllers\Frontend\VendorDashboardController;
use App\Http\Controllers\Vendors\HomeVendorController;
use App\Http\Controllers\Vendors\PartnershipController;
use App\Http\Controllers\Vendors\MyDokumentController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::controller(LandingPageController::class)->group(function () {
    Route::get('/', 'index')->name('beranda');
    Route::get('/home/login', 'login_index')->name('login.home');
});

/*Frontend auth pages (UI layer - form submission tetap ke backend routes existing)
Route::controller(FrontendAuthController::class)->group(function () {
    Route::get('/login', 'loginPage')->name('frontend.auth.login');
    Route::get('/daftar', 'registerPage')->name('frontend.auth.register');
    Route::get('/daftar/verifikasi', 'registerVerifyPage')->name('frontend.auth.register.verify');
    Route::get('/lupa-password', 'forgotPasswordPage')->name('frontend.auth.forgot-password');
    Route::get('/reset-password', 'resetPasswordPage')->name('frontend.auth.reset-password');
});

// Frontend public pages — katalog
Route::controller(KatalogController::class)->group(function () {
    Route::get('/katalog/alat-berat', 'alatBerat')->name('frontend.katalog.alat-berat');
    Route::get('/katalog/laboratorium', 'laboratorium')->name('frontend.katalog.laboratorium');
});

// Frontend public pages — informasi
Route::controller(InformasiController::class)->group(function () {
    Route::get('/persyaratan', 'persyaratan')->name('frontend.persyaratan');
    Route::get('/tentang', 'tentang')->name('frontend.tentang');
});
*/
/*  route frontend 2  */
// Katalog publik
Route::controller(\App\Http\Controllers\Frontend\KatalogController::class)->group(function () {
    Route::get('/katalog/alat-berat', 'alat')->name('katalog.alat');
    Route::get('/katalog/laboratorium', 'lab')->name('katalog.lab');
});

// Portal Pemohon (publik, tanpa login)
Route::controller(\App\Http\Controllers\Frontend\PortalPemohonController::class)
    ->prefix('cek-status')->name('portal.pemohon.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'cekStatus')->name('cek');
        Route::get('/{nomor}/skrd', 'unduhSkrd')->name('unduh-skrd');
        Route::get('/{nomor}/tbp/{tbpId}', 'unduhTbp')->name('unduh-tbp');
        Route::get('/{nomor}/sertifikat/{sertifikatId}', 'unduhSertifikat')->name('unduh-sertifikat');
    });

// Pelacakan status publik — verifikasi nomor registrasi + kontak (Task 11)
Route::controller(\App\Http\Controllers\Frontend\PelacakanController::class)
    ->prefix('lacak')->name('lacak.publik.')->group(function () {
        Route::get('/', 'form')->name('form');
        Route::post('/', 'cari')->name('cari');
    });

/*
 * ==========================================================
 * Google OAuth (Login Pemohon Publik / Instansi)
 * ==========================================================
 */
Route::controller(\App\Http\Controllers\Auth\GoogleController::class)->group(function () {
    Route::get('/auth/google', 'redirect')->name('auth.google.redirect');
    Route::get('/auth/google/callback', 'callback')->name('auth.google.callback');
    Route::get('/pemohon/logout', 'logout')->name('pemohon.logout');
});

/*
 * ==========================================================
 * Area Pemohon Publik (pakai guard pemohon)
 * ==========================================================
 */

Route::middleware('auth:pemohon')->prefix('pemohon')->name('pemohon.')->group(function () {
    Route::controller(PemohonPortalController::class)->group(function () {
        Route::get('/dashboard', 'dashboard')->name('dashboard');

        Route::get('/profile', 'profileEdit')->name('profile.edit');
        Route::post('/profile', 'profileUpdate')->name('profile.update');

        Route::post('/dokumen/upload', 'dokumenUpload')->name('dokumen.upload');

        // Sewa alat berat
        Route::get('/sewa/create', 'sewaCreate')->name('sewa.create');
        Route::post('/sewa', 'sewaStore')->name('sewa.store');

        // Pengujian lab
        Route::get('/uji/create', 'ujiCreate')->name('uji.create');
        Route::post('/uji', 'ujiStore')->name('uji.store');

        // Estimasi biaya real-time (AJAX)
        Route::post('/estimasi/sewa', 'estimasiSewa')->name('estimasi.sewa');
        Route::post('/estimasi/uji', 'estimasiUji')->name('estimasi.uji');
    });

    // Pelacakan status & unduh dokumen (Task 11)
    Route::controller(\App\Http\Controllers\Frontend\PelacakanController::class)->group(function () {
        Route::get('/lacak/sewa/{id}', 'statusSewa')->name('lacak.sewa');
        Route::get('/lacak/uji/{id}', 'statusUji')->name('lacak.uji');
        Route::get('/unduh/{jenis}/{id}', 'unduh')->name('unduh');
        Route::get('/notifikasi', 'notifikasi')->name('notifikasi');
        Route::post('/notifikasi/{id}/baca', 'notifikasiBaca')->name('notifikasi.baca');
    });
});

/* route halaman login admin  */

Route::controller(LoginController::class)->group(function () {
    Route::get('/admin', 'index')->name('admin.login');
    Route::get('/admin/login', 'index')->name('login');
    Route::post('/admin/auth', 'auth')->name('admin.auth');
    Route::get('/admin/logout', 'logout')->name('admin.logout');
});



Route::middleware(['auth','auth'])->group(function () {

    Route::controller(HomeAdminController::class)->group(function () {
        Route::get('admin/dashboard', 'index')->name('dashboard.index');
        Route::get('admin/dashboard/diklat', 'diklat_index')->name('dashboard.diklat');
        Route::post('admin/dashboard/diklat/confirm', 'diklat_confirm')->name('dashboard.diklat.confirm');
        Route::post('admin/dashboard/diklat/created', 'diklat_created')->name('dashboard.diklat.created');
        Route::get('admin/dashboard/diklat/detail', 'diklat_detail')->name('dashboard.diklat.detail');
        Route::get('admin/dashboard/profil', 'profil_index')->name('dashboard.profil');
        Route::post('admin/dashboard/profil/change', 'profil_change')->name('dashboard.profil.change');
        Route::get('admin/dashboard/security', 'password_index')->name('dashboard.password');
        Route::get('admin/dashboard/security/change', 'password_change')->name('dashboard.password.change');
        Route::get('admin/dashboard/employ', 'employ_index')->name('dashboard.employ');
        Route::post('admin/dashboard/employ/change/{id}', 'employ_change')->name('dashboard.employ.change');
        Route::get('admin/dashboard/sosial', 'sosial_index')->name('dashboard.sosial');
        Route::get('admin/dashboard/dokument', 'dokument_index')->name('dashboard.dokument');
        Route::post('admin/dashboard/upload/dokument', 'upload')->name('dashboard.upload.dokument');
    });

    Route::controller(PdfController::class)->group(function () {
        Route::get('admin/load/pdfviews', 'generatePDF')->name('load.pdfviews');
    });

    Route::controller(SubMenuController::class)->group(function () {
        Route::post('admin/menu/selected', 'selected_menu')->name('selected.menu');
        Route::post('admin/submenu/selected', 'selected_submenu')->name('selected.submenu');
    });

    Route::controller(DataPegawaiController::class)->group(function () {
        Route::get('admin/pegawai/export/index', 'export')->name('pegawai.export.index');
        Route::post('admin/pegawai/export/prosess', 'export_prosess')->name('pegawai.export.prosess');

        Route::get('admin/pegawai/import/index', 'import')->name('pegawai.import.index');
        Route::post('admin/pegawai/import/upload', 'import_upload')->name('pegawai.import.upload');
        Route::post('admin/pegawai/import/prosess', 'import_prosess')->name('pegawai.import.prosess');

        Route::get('admin/pegawai/print/prosess', 'print_prosess')->name('pegawai.print.prosess');
    });

    Route::controller(EmailSendController::class)->group(function () {
        Route::post('admin/send/email', 'sendEmail')->name('admin.send.email');
    });
    Route::resources([
        'admin/dashboard' => HomeAdminController::class,
        'admin/user' => UserController::class,
        'admin/client' => ClientUserController::class,
        // 'admin/external' => ExternalUserController::class, // dinonaktifkan: controller tidak ada

        'admin/menu' => MenuController::class,
        'admin/submenu' => SubMenuController::class,
        'admin/listmenu' => ListmenuController::class,
        'admin/struktur' => StrukturController::class,
        'admin/unit' => UnitController::class,
        'admin/role' => RoleController::class,

        'admin/sosial' => DataSosialController::class,
        'admin/pegawai' => DataPegawaiController::class,

        // Retribusi — Sewa Alat Berat
        'admin/alat-berat' => AlatBeratController::class,
        'admin/permohonan-sewa' => PermohonanSewaController::class,
        'admin/sewa-pembayaran' => SewaPembayaranController::class,
        'admin/sewa-bast' => SewaBastController::class,

        // Retribusi — Laboratorium Sipil (Pengujian Material)
        'admin/jenis-uji' => JenisUjiController::class,
        'admin/permohonan-uji' => PermohonanUjiController::class,
        'admin/uji-pembayaran' => UjiPembayaranController::class,
        'admin/sertifikat-uji' => SertifikatUjiController::class,
    ]);

    // Transisi status & aksi non-resource untuk Sewa Alat Berat
    Route::post('admin/permohonan-sewa/{id}/status', [PermohonanSewaController::class, 'updateStatus'])->name('permohonan-sewa.status');
    Route::post('admin/permohonan-sewa/{id}/skrd/terbit', [PermohonanSewaController::class, 'terbitkanSkrd'])->name('permohonan-sewa.skrd.terbit');

    // Master Tarif Retribusi berversi (Req 1)
    Route::get('admin/tarif/{type}', [TarifController::class, 'index'])
        ->where('type', 'alat|uji')->name('tarif.index');
    Route::get('admin/tarif/{type}/{id}/riwayat', [TarifController::class, 'riwayat'])
        ->where('type', 'alat|uji')->name('tarif.riwayat');
    Route::post('admin/tarif/{type}/{id}', [TarifController::class, 'store'])
        ->where('type', 'alat|uji')->name('tarif.store');

    // Jadwal & Kapasitas Alat Berat
    Route::get('admin/jadwal-alat', [JadwalAlatController::class, 'index'])->name('jadwal-alat.index');
    Route::get('admin/jadwal-alat/events', [JadwalAlatController::class, 'events'])->name('jadwal-alat.events');
    Route::post('admin/jadwal-alat/cek-bentrok', [JadwalAlatController::class, 'cekBentrok'])->name('jadwal-alat.cek-bentrok');

    // Jadwal & Kapasitas Laboratorium (Req 6)
    Route::get('admin/jadwal-lab', [\App\Http\Controllers\Admin\Retribusi\JadwalLabController::class, 'index'])->name('jadwal-lab.index');
    Route::get('admin/jadwal-lab/events', [\App\Http\Controllers\Admin\Retribusi\JadwalLabController::class, 'events'])->name('jadwal-lab.events');
    Route::post('admin/jadwal-lab/cek-kapasitas', [\App\Http\Controllers\Admin\Retribusi\JadwalLabController::class, 'cekKapasitas'])->name('jadwal-lab.cek-kapasitas');

    // Transisi status & aksi non-resource untuk Pengujian Material
    Route::post('admin/permohonan-uji/{id}/status', [PermohonanUjiController::class, 'updateStatus'])->name('permohonan-uji.status');
    Route::post('admin/permohonan-uji/{id}/skrd/terbit', [PermohonanUjiController::class, 'terbitkanSkrd'])->name('permohonan-uji.skrd.terbit');

    // Transaksi & Keuangan — SKRD gabungan & verifikasi
    Route::get('admin/transaksi/skrd', [SkrdController::class, 'index'])->name('transaksi-skrd.index');
    Route::get('admin/transaksi/skrd/{type}/{id}', [SkrdController::class, 'show'])
        ->where('type', 'sewa|uji')
        ->name('transaksi-skrd.show');
    Route::post('admin/transaksi/skrd/{type}/{id}/verifikasi', [SkrdController::class, 'verifikasi'])
        ->where('type', 'sewa|uji')
        ->middleware('role:kepala_upt,ppk_skpd,pa')
        ->name('transaksi-skrd.verifikasi');

    // Transaksi & Keuangan — Rekap PAD
    Route::get('admin/transaksi/rekap-pad', [RekapPadController::class, 'index'])->name('transaksi-rekap.index');

    // Laporan
    Route::prefix('admin/laporan-retribusi')->name('laporan.')->group(function () {
        Route::get('permohonan', [LaporanController::class, 'permohonan'])->name('permohonan');
        Route::get('tunggakan', [LaporanController::class, 'tunggakan'])->name('tunggakan');
        Route::get('utilisasi', [LaporanController::class, 'utilisasi'])->name('utilisasi');
        Route::get('pengujian', [LaporanController::class, 'pengujian'])->name('pengujian');
        Route::get('skrd/{type}/{id}/cetak', [LaporanController::class, 'cetakSkrd'])
            ->where('type', 'sewa|uji')
            ->name('skrd.cetak');
    });

    // Dokumen (STS, TBP, BAS)
    Route::prefix('admin/dokumen')->name('dokumen.')->group(function () {
        Route::get('sts', [DokumenRetribusiController::class, 'stsIndex'])->name('sts.index');
        Route::get('sts/{id}', [DokumenRetribusiController::class, 'stsShow'])->name('sts.show');
        Route::get('sts/{id}/cetak', [DokumenRetribusiController::class, 'stsCetak'])->name('sts.cetak');
        Route::get('tbp', [DokumenRetribusiController::class, 'tbpIndex'])->name('tbp.index');
        Route::get('tbp/{id}', [DokumenRetribusiController::class, 'tbpShow'])->name('tbp.show');
        Route::get('tbp/{id}/cetak', [DokumenRetribusiController::class, 'tbpCetak'])->name('tbp.cetak');
        Route::get('bas', [DokumenRetribusiController::class, 'basIndex'])->name('bas.index');
        Route::get('bas/{id}', [DokumenRetribusiController::class, 'basShow'])->name('bas.show');
        Route::get('bas/{id}/cetak', [DokumenRetribusiController::class, 'basCetak'])->name('bas.cetak');
    });

    // Perjanjian Sewa
    Route::prefix('admin/perjanjian-sewa')->name('perjanjian-sewa.')->group(function () {
        Route::get('/', [PerjanjianSewaController::class, 'index'])->name('index');
        Route::get('/create', [PerjanjianSewaController::class, 'create'])->name('create');
        Route::post('/', [PerjanjianSewaController::class, 'store'])->name('store');
        Route::get('/{id}', [PerjanjianSewaController::class, 'show'])->name('show');
        Route::post('/{id}/ttd', [PerjanjianSewaController::class, 'tandatangan'])->name('ttd');
        Route::post('/{id}/batal', [PerjanjianSewaController::class, 'batalkan'])->name('batal');
        Route::get('/{id}/cetak', [PerjanjianSewaController::class, 'cetak'])->name('cetak');
    });

    // Nota Dinas Persetujuan Transfer
    Route::prefix('admin/nota-dinas')->name('nota-dinas.')->group(function () {
        Route::get('/', [NotaDinasController::class, 'index'])->name('index');
        Route::get('/create', [NotaDinasController::class, 'create'])->name('create');
        Route::post('/', [NotaDinasController::class, 'store'])->name('store');
        Route::get('/{id}', [NotaDinasController::class, 'show'])->name('show');
        Route::post('/{id}/setujui', [NotaDinasController::class, 'setujui'])->name('setujui');
        Route::post('/{id}/tolak', [NotaDinasController::class, 'tolak'])->name('tolak');
        Route::get('/{id}/cetak', [NotaDinasController::class, 'cetak'])->name('cetak');
    });

    // Rekap Harian Bendahara
    Route::get('admin/transaksi/rekap-harian', [RekapHarianController::class, 'index'])->name('transaksi-rekap.harian');

    // Audit Trail — read-only (Req 10 / Task 10)
    Route::prefix('admin/audit-log')->name('audit-log.')->middleware('role:admin')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\Retribusi\AuditLogController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Admin\Retribusi\AuditLogController::class, 'show'])->name('show');
    });

    // Manajemen Modul Retribusi
    Route::prefix('admin/pengaturan/modul')->name('modul.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\Retribusi\ModuleController::class, 'index'])->name('index');
        Route::get('/{slug}', [\App\Http\Controllers\Admin\Retribusi\ModuleController::class, 'show'])->name('show');
        Route::post('/{slug}/toggle', [\App\Http\Controllers\Admin\Retribusi\ModuleController::class, 'toggle'])->name('toggle');
    });

});

/*  route halaman login vendor  */
Route::controller(LoginClientController::class)->group(function () {
    Route::get('vendor/login/index', 'index')->name('vendor.login.index');
    Route::post('vendor/auth', 'auth_vendor')->name('vendor.auth');
    Route::get('vendor/logout', 'vendor_logout')->name('vendor.logout');
});

Route::controller(RegistrasiController::class)->group(function () {
    Route::get('/employ/form/verifikasi', 'index')->name('employ.form.verifikasi.nip');
    Route::get('/employ/back/login', 'index_batal')->name('employ.back.login');
    Route::post('/employ/cek/nip', 'employ_cek_nip')->name('employ.cek.nip');

    Route::get('/employ/form/registrasi', 'employ_form_registrasi')->name('employ.form.registrasi');
    Route::post('/employ/send/otp', 'employ_send_otp')->name('employ.send.otp');

    Route::get('/employ/verify/otp', 'employ_form_verify_otp')->name('employ.form.verify.otp');
    Route::post('/employ/send/registrasi', 'employ_send_registrasi')->name('employ.send.registrasi');
    /**
     * route langkah pertama masuk ke form verifikasi email
     */
    Route::get('student/form/email/otp', 'student_form_email_otp')->name('student.form.email.otp');
    Route::post('student/send/email/otp', 'sendOTPmail')->name('student.send.email.otp');
    /*
        * route langkah kedua masuk ke form verifikasi otp
    */
    Route::get('student/from/verifikasi/otp', 'student_form_verifikasi_otp')->name('student.form.verifikasi.otp');
    Route::post('student/send/verifikasi/otp', 'varifikasiPasscodeOtp')->name('student.send.verifikasi.otp');

    /*
        * route langkah ketiga masuk ke form registrasi
    */
    Route::get('student/form/registrasi/index', 'student_registration_index')->name('student.form.registration.index');
    Route::post('student/save/registrasi', 'student_registration_save')->name('student.save.registrasi');

    Route::get('student/forgot/password', 'student_forgot_password')->name('student.forgot.password');
    Route::get('student/forgot/verifikasi/password', 'student_forgot_verifikasi')->name('student.forgot.verifikasi.password');
    Route::post('student/forgot/change/password', 'student_forgot_change_password')->name('student.forgot.change.password');

    // SIPENTA / frontend JSON — lupa password (Build 02; method ada di RegistrasiController)
    Route::post('student/forgot/password/otp', 'sendOTPLupaPassword')->name('student.forgot.password.otp');
    Route::post('student/forgot/verifikasi/password/otp', 'varifikasiOtpForgotPassword')->name('student.forgot.verifikasi.password.otp');
    Route::post('student/forgot/password/apply', 'updateForgotpassword')->name('student.forgot.password.apply');

    /*
        untuk vendor
    */

    Route::get('vendor/form/email/otp', 'vendor_form_email_otp')->name('vendor.form.email.otp');
    Route::post('vendor/send/email/otp', 'sendOTPmail')->name('vendor.send.email.otp');

    Route::get('vendor/from/verifikasi/otp', 'vendor_form_verifikasi_otp')->name('vendor.form.verifikasi.otp');
    Route::post('vendor/send/verifikasi/otp', 'varifikasiPasscodeOtp')->name('vendor.send.verifikasi.otp');

    Route::get('vendor/form/registrasi/index', 'vendor_registration_index')->name('vendor.form.registration.index');
    Route::post('vendor/save/registrasi', 'vendor_registration_save')->name('vendor.save.registrasi');

});

Route::middleware('auth:vendors')->group(function() {
    Route::controller(HomeVendorController::class)->group(function () {
        Route::get('vendor', 'index')->name('vendor');
        Route::get('vendor/dashboard/', 'index')->name('vendor.dashboard');
        Route::post('vendor/dashboard/upload/dokument', 'upload')->name('vendor.dashboard.upload.dokument');
    });
    Route::controller(PartnershipController::class)->group(function () {});
    Route::controller(MyDokumentController::class)->group(function () {});

});

Route::controller(WilayahController::class)->group(function () {
    Route::get('admin/wilayah/provinsi', 'views_provinsi')->name('wilayah.provinsi');
    Route::get('admin/wilayah/kota', 'views_kota')->name('wilayah.kota');
    Route::get('admin/wilayah/kota/{id}', 'get_kota')->name('wilayah.get.kota');
    Route::get('admin/wilayah/kecamatan/{id}', 'get_kecamatan')->name('wilayah.get.kecamatan');
    Route::get('admin/wilayah/kelurahan/{id}', 'get_kelurahan')->name('wilayah.get.kelurahan');
});


/* route halaman login external */


Route::get('/generate', function(){
   // \Illuminate\Support\Facades\Artisan::call('storage:unlink');
   // \Illuminate\Support\Facades\Artisan::call('storage:link');
    \Illuminate\Support\Facades\Artisan::call('config:clear');
    \Illuminate\Support\Facades\Artisan::call('config:cache');
    \Illuminate\Support\Facades\Artisan::call('route:clear');
    echo 'ok';
});
