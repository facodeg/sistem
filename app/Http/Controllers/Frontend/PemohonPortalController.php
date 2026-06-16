<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Component\PemohonDokumen;
use App\Models\Retribusi\AlatBerat;
use App\Models\Retribusi\JenisUji;
use App\Models\Retribusi\PermohonanSewa;
use App\Models\Retribusi\PermohonanUji;
use App\Models\Retribusi\PermohonanUjiItem;
use App\Services\Retribusi\BerkasPolicy;
use App\Services\Retribusi\EstimasiService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PemohonPortalController extends Controller
{
    /**
     * Dashboard pemohon publik setelah login Google
     */
    public function dashboard()
    {
        $user = Auth::guard('pemohon')->user();

        $permohonanSewa = PermohonanSewa::with('alat')
            ->where('pemohon_user_id', $user->id)
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        $permohonanUji = PermohonanUji::where('pemohon_user_id', $user->id)
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        $stat = [
            'sewa_total'     => PermohonanSewa::where('pemohon_user_id', $user->id)->count(),
            'sewa_aktif'     => PermohonanSewa::where('pemohon_user_id', $user->id)
                                    ->whereIn('status', ['Diajukan','Disurvey','SKRD_Terbit','Diverifikasi','Disetujui_PA','Dibayar'])
                                    ->count(),
            'uji_total'      => PermohonanUji::where('pemohon_user_id', $user->id)->count(),
            'uji_berjalan'   => PermohonanUji::where('pemohon_user_id', $user->id)
                                    ->whereIn('status', ['Diajukan','Disurvey','SKRD_Terbit','Diverifikasi','Disetujui_PA','Dibayar','Pengujian'])
                                    ->count(),
        ];

        $dokumen = PemohonDokumen::where('pemohon_user_id', $user->id)->get()->keyBy('jenis_dokumen');

        return view('frontend.pemohon.dashboard', compact('user','permohonanSewa','permohonanUji','stat','dokumen'));
    }

    /** Profile lengkap */
    public function profileEdit()
    {
        $user = Auth::guard('pemohon')->user();
        $dokumen = PemohonDokumen::where('pemohon_user_id', $user->id)->get()->keyBy('jenis_dokumen');
        return view('frontend.pemohon.profile', compact('user','dokumen'));
    }

    public function profileUpdate(Request $request)
    {
        $user = Auth::guard('pemohon')->user();

        $v = Validator::make($request->all(), [
            'nama' => 'required|min:3|max:200',
            'telepon' => 'required|min:6|max:30',
            'identitas_tipe' => 'required|in:NIK,NPWP,NIB',
            'identitas_nomor' => 'required|min:4|max:40',
            'alamat' => 'required|min:5',
            'jenis_pemohon' => 'required|in:individu,badan_usaha,instansi',
            'nama_badan' => 'nullable|max:200',
        ]);
        if ($v->fails()) {
            flash($v->messages()->first())->error();
            return back()->withInput();
        }

        $user->fill($request->only([
            'nama','telepon','identitas_tipe','identitas_nomor','alamat','jenis_pemohon','nama_badan'
        ]));
        $user->profile_lengkap = 1;
        $user->save();

        flash('Profil berhasil disimpan.');
        return redirect()->route('pemohon.dashboard');
    }

    public function dokumenUpload(Request $request)
    {
        $user = Auth::guard('pemohon')->user();

        $v = Validator::make($request->all(), [
            'jenis_dokumen' => 'required|in:ktp,npwp,nib,sk_instansi,ttd_spesimen',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);
        if ($v->fails()) {
            flash($v->messages()->first())->error();
            return back();
        }

        $file = $request->file('file');
        $path = $file->store('pemohon/' . $user->id, 'public');

        // hapus dokumen lama kategori sama
        PemohonDokumen::where('pemohon_user_id', $user->id)
            ->where('jenis_dokumen', $request->jenis_dokumen)
            ->delete();

        PemohonDokumen::create([
            'pemohon_user_id' => $user->id,
            'jenis_dokumen'   => $request->jenis_dokumen,
            'nama_dokumen'    => $file->getClientOriginalName(),
            'file_path'       => $path,
            'file_ext'        => strtolower($file->getClientOriginalExtension()),
            'file_size'       => $file->getSize(),
            'status'          => 'pending',
        ]);

        flash('Dokumen berhasil diupload.');
        return back();
    }

    /* =====================================================
     * Permohonan Sewa Alat Berat (public pemohon)
     * ===================================================== */
    public function sewaCreate()
    {
        $this->ensureProfile();
        $alat = AlatBerat::whereIn('status', ['tersedia', 'disewa'])->orderBy('nama')->get();
        return view('frontend.pemohon.sewa_create', compact('alat'));
    }

    public function sewaStore(Request $request)
    {
        $this->ensureProfile();
        $this->ensureBerkasLengkap();
        $user = Auth::guard('pemohon')->user();

        $v = Validator::make($request->all(), [
            'alat_berat_id'           => 'required|integer|exists:m_alat_berat,id',
            'lokasi_pakai'            => 'required|min:3|max:255',
            'tanggal_mulai'           => 'required|date',
            'tanggal_selesai'         => 'required|date|after_or_equal:tanggal_mulai',
            'estimasi_jam_operasional'=> 'required|numeric|min:0',
            'jarak_mobilisasi_km'     => 'required|numeric|min:0',
            'deskripsi_pekerjaan'     => 'nullable',
        ]);
        if ($v->fails()) { flash($v->messages()->first())->error(); return back()->withInput(); }

        $tanggalMulai = Carbon::parse($request->tanggal_mulai)->startOfDay();
        if ($tanggalMulai->lt(Carbon::today())) {
            flash('Tanggal mulai sewa tidak boleh lebih awal dari hari ini.')->error();
            return back()->withInput();
        }

        // cek konflik jadwal alat
        $konflik = PermohonanSewa::checkConflict(
            (int) $request->alat_berat_id,
            $request->tanggal_mulai,
            $request->tanggal_selesai
        );
        if ($konflik->isNotEmpty()) {
            flash('Alat sudah dipesan pemohon lain pada rentang tanggal tersebut. Silakan pilih tanggal/alat lain.')->error();
            return back()->withInput();
        }

        $alat = AlatBerat::find($request->alat_berat_id);
        $nomor = $this->generateNomorRegistrasi('SAB');

        // Snapshot estimasi biaya (Req 2.5)
        $estimasiSvc = app(EstimasiService::class);
        $hari = $estimasiSvc->hitungHari($request->tanggal_mulai, $request->tanggal_selesai);
        $estimasi = $estimasiSvc->estimasiSewa(
            (int) $request->alat_berat_id,
            (float) $request->estimasi_jam_operasional,
            $hari,
            (float) $request->jarak_mobilisasi_km
        );

        PermohonanSewa::create([
            'nomor_registrasi'         => $nomor,
            'pemohon_user_id'          => $user->id,
            'pemohon_nama'             => $user->jenis_pemohon === 'individu' ? $user->nama : ($user->nama_badan ?? $user->nama),
            'pemohon_identitas_tipe'   => $user->identitas_tipe ?? 'NIK',
            'pemohon_identitas_nomor'  => $user->identitas_nomor,
            'pemohon_alamat'           => $user->alamat,
            'pemohon_kontak'           => $user->telepon,
            'pemohon_email'            => $user->email,
            'alat_berat_id'            => $request->alat_berat_id,
            'unit_id'                  => $alat?->unit_id,
            'lokasi_pakai'             => $request->lokasi_pakai,
            'tanggal_mulai'            => $request->tanggal_mulai,
            'tanggal_selesai'          => $request->tanggal_selesai,
            'estimasi_jam_operasional' => (float) $request->estimasi_jam_operasional,
            'jarak_mobilisasi_km'      => (float) $request->jarak_mobilisasi_km,
            'deskripsi_pekerjaan'      => $request->deskripsi_pekerjaan,
            'estimasi_biaya_json'      => $estimasi,
            'front_office_user_id'     => null,
            'status'                   => 'Diajukan',
            'tanggal_pengajuan'        => now(),
            'created_by'               => null,
        ]);

        flash('Permohonan berhasil diajukan. Nomor registrasi: ' . $nomor)->success();
        return redirect()->route('pemohon.dashboard');
    }

    /* =====================================================
     * Permohonan Pengujian Lab (public pemohon)
     * ===================================================== */
    public function ujiCreate()
    {
        $this->ensureProfile();
        $jenis = JenisUji::where('is_active', true)->orderBy('nama_uji')->get();
        return view('frontend.pemohon.uji_create', compact('jenis'));
    }

    public function ujiStore(Request $request)
    {
        $this->ensureProfile();
        $this->ensureBerkasLengkap();
        $user = Auth::guard('pemohon')->user();

        $v = Validator::make($request->all(), [
            'nama_proyek'        => 'required|min:3|max:255',
            'lokasi_proyek'      => 'required|min:3|max:255',
            'deskripsi_material' => 'nullable|max:500',
            'items'              => 'required|array|min:1',
            'items.*.jenis_uji_id' => 'required|integer|exists:m_jenis_uji,id',
            'items.*.jumlah'       => 'required|numeric|min:1',
            'items.*.keterangan'   => 'nullable|max:200',
        ]);
        if ($v->fails()) { flash($v->messages()->first())->error(); return back()->withInput(); }

        DB::beginTransaction();
        try {
            $nomor = $this->generateNomorRegistrasi('LAB');

            // Snapshot estimasi biaya (Req 2.5)
            $estimasi = app(EstimasiService::class)->estimasiUji($request->items);

            $permohonan = PermohonanUji::create([
                'nomor_registrasi'         => $nomor,
                'pemohon_user_id'          => $user->id,
                'pemohon_nama'             => $user->jenis_pemohon === 'individu' ? $user->nama : ($user->nama_badan ?? $user->nama),
                'pemohon_identitas_tipe'   => $user->identitas_tipe ?? 'NIK',
                'pemohon_identitas_nomor'  => $user->identitas_nomor,
                'pemohon_alamat'           => $user->alamat,
                'pemohon_kontak'           => $user->telepon,
                'pemohon_email'            => $user->email,
                'nama_proyek'              => $request->nama_proyek,
                'lokasi_proyek'            => $request->lokasi_proyek,
                'deskripsi_material'       => $request->deskripsi_material,
                'estimasi_biaya_json'      => $estimasi,
                'status'                   => 'Diajukan',
                'tanggal_pengajuan'        => now(),
                'front_office_user_id'     => null,
                'created_by'               => null,
            ]);

            foreach ($request->items as $it) {
                $jenis = JenisUji::find($it['jenis_uji_id']);
                if (!$jenis) continue;
                PermohonanUjiItem::create([
                    'permohonan_id'         => $permohonan->id,
                    'jenis_uji_id'          => $jenis->id,
                    'jumlah_sampel'         => (int) $it['jumlah'],
                    'tarif_satuan_snapshot' => (int) $jenis->tarif_satuan,
                    'deskripsi_sampel'      => $it['keterangan'] ?? null,
                ]);
            }
            DB::commit();

            flash('Permohonan pengujian berhasil diajukan. Nomor registrasi: ' . $nomor)->success();
            return redirect()->route('pemohon.dashboard');
        } catch (\Throwable $e) {
            DB::rollBack();
            flash($e->getMessage())->error();
            return back()->withInput();
        }
    }

    /* ================== estimasi biaya real-time (AJAX) ================== */

    public function estimasiSewa(Request $request, EstimasiService $estimasi)
    {
        $v = Validator::make($request->all(), [
            'alat_berat_id'            => 'required|integer|exists:m_alat_berat,id',
            'tanggal_mulai'            => 'required|date',
            'tanggal_selesai'          => 'required|date|after_or_equal:tanggal_mulai',
            'estimasi_jam_operasional' => 'required|numeric|min:0',
            'jarak_mobilisasi_km'      => 'required|numeric|min:0',
        ]);
        if ($v->fails()) {
            return response()->json(['ok' => false, 'pesan' => $v->messages()->first()], 422);
        }

        $hari = $estimasi->hitungHari($request->tanggal_mulai, $request->tanggal_selesai);
        $hasil = $estimasi->estimasiSewa(
            (int) $request->alat_berat_id,
            (float) $request->estimasi_jam_operasional,
            $hari,
            (float) $request->jarak_mobilisasi_km
        );

        return response()->json([
            'ok' => $hasil['tersedia'],
            'hari' => $hari,
            'total' => $hasil['total'],
            'total_format' => 'Rp ' . number_format($hasil['total'], 0, ',', '.'),
            'rincian' => $hasil['rincian'],
            'catatan' => $hasil['catatan'],
        ]);
    }

    public function estimasiUji(Request $request, EstimasiService $estimasi)
    {
        $v = Validator::make($request->all(), [
            'items'                => 'required|array|min:1',
            'items.*.jenis_uji_id' => 'required|integer|exists:m_jenis_uji,id',
            'items.*.jumlah'       => 'required|numeric|min:1',
        ]);
        if ($v->fails()) {
            return response()->json(['ok' => false, 'pesan' => $v->messages()->first()], 422);
        }

        $hasil = $estimasi->estimasiUji($request->items);

        return response()->json([
            'ok' => $hasil['tersedia'],
            'total' => $hasil['total'],
            'total_format' => 'Rp ' . number_format($hasil['total'], 0, ',', '.'),
            'rincian' => $hasil['rincian'],
            'catatan' => $hasil['catatan'],
        ]);
    }

    /* ================== utilities ================== */
    private function ensureProfile()
    {
        $user = Auth::guard('pemohon')->user();
        if (! $user || ! $user->profile_lengkap) {
            flash('Lengkapi profil Anda terlebih dahulu sebelum mengajukan layanan.')->warning();
            throw new \Illuminate\Http\Exceptions\HttpResponseException(
                redirect()->route('pemohon.profile.edit')
            );
        }
    }

    /**
     * Pastikan berkas wajib (sesuai jenis pemohon) sudah lengkap sebelum mengajukan.
     */
    private function ensureBerkasLengkap()
    {
        $user = Auth::guard('pemohon')->user();
        $policy = app(BerkasPolicy::class);

        if (! $policy->lengkapUntuk($user)) {
            $kurang = implode(', ', $policy->kekuranganLabel($user));
            flash('Lengkapi berkas wajib terlebih dahulu: ' . $kurang . '.')->warning();
            throw new \Illuminate\Http\Exceptions\HttpResponseException(
                redirect()->route('pemohon.profile.edit')
            );
        }
    }

    private function generateNomorRegistrasi(string $prefix): string
    {
        $yymm = now()->format('ym');
        $table = $prefix === 'SAB' ? 't_permohonan_sewa' : 't_permohonan_uji';
        $last = DB::table($table)
            ->where('nomor_registrasi', 'like', "$prefix-$yymm-%")
            ->orderByDesc('id')
            ->value('nomor_registrasi');
        $seq = 1;
        if ($last && preg_match('/-(\d+)$/', $last, $m)) {
            $seq = (int) $m[1] + 1;
        }
        return sprintf('%s-%s-%04d', $prefix, $yymm, $seq);
    }
}
