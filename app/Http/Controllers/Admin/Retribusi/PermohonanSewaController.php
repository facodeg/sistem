<?php

namespace App\Http\Controllers\Admin\Retribusi;

use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Controller;
use App\Models\Retribusi\AlatBerat;
use App\Models\Retribusi\BeritaAcaraSurvey;
use App\Models\Retribusi\PermohonanSewa as Model;
use App\Models\Retribusi\SewaSkrd;
use App\Models\Retribusi\Sts;
use App\Models\Data\DataUnit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PermohonanSewaController extends Controller
{
    private $routePrefix = 'permohonan-sewa';
    private $viewPath = 'backend.menu.sewa.';

    public function index(Request $request)
    {
        $query = Model::with(['alat', 'unit', 'skrd'])->latest();

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $data = [
            'title' => 'PERMOHONAN | SEWA ALAT BERAT',
            'menus' => (new HomeAdminController)->menus(),
            'models' => $query->paginate(25)->appends($request->query()),
            'statusFilter' => $status,
            'statusList' => $this->statusList(),
        ];
        return view($this->viewPath . 'permohonan_index', $data);
    }

    public function create()
    {
        $data = [
            'model' => new Model(),
            'menus' => (new HomeAdminController)->menus(),
            'method' => 'POST',
            'route' => $this->routePrefix . '.store',
            'button' => 'SIMPAN',
            'title' => 'PENGAJUAN PERMOHONAN SEWA ALAT BERAT',
            'alatList' => AlatBerat::where('status', 'tersedia')->orderBy('nama')->get(),
            'units' => DataUnit::latest()->pluck('name', 'id'),
        ];
        return view($this->viewPath . 'permohonan_form', $data);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pemohon_nama' => 'required|min:3|max:200',
            'pemohon_identitas_tipe' => 'required|in:NIK,NPWP,NIB',
            'pemohon_identitas_nomor' => 'required|min:4|max:40',
            'pemohon_alamat' => 'required|min:5',
            'pemohon_kontak' => 'required|min:6|max:40',
            'pemohon_email' => 'nullable|email|max:120',
            'alat_berat_id' => 'required|integer|exists:m_alat_berat,id',
            'unit_id' => 'nullable|integer',
            'lokasi_pakai' => 'required|min:3|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'estimasi_jam_operasional' => 'required|numeric|min:0',
            'jarak_mobilisasi_km' => 'required|numeric|min:0',
            'deskripsi_pekerjaan' => 'nullable',
        ]);

        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }

        $input = $request->all();

        // Req 1.6 — tanggal mulai tidak boleh lebih awal dari hari ini
        $tanggalMulai = Carbon::parse($input['tanggal_mulai'])->startOfDay();
        if ($tanggalMulai->lt(Carbon::today())) {
            flash('Tanggal mulai sewa tidak boleh lebih awal dari tanggal pengajuan.')->error();
            return back()->withInput();
        }

        // Deteksi bentrok jadwal alat
        $konflik = Model::checkConflict(
            (int) $input['alat_berat_id'],
            $input['tanggal_mulai'],
            $input['tanggal_selesai']
        );
        if ($konflik->isNotEmpty()) {
            $daftar = $konflik->map(fn($k) =>
                "{$k->nomor_registrasi} ({$k->tanggal_mulai?->format('d-m-Y')} s/d {$k->tanggal_selesai?->format('d-m-Y')}, status {$k->status})"
            )->implode('; ');
            flash('Alat bentrok dengan permohonan: ' . $daftar)->error();
            return back()->withInput();
        }

        try {
            $nomorReg = $this->generateNomorRegistrasi();
            Model::create([
                'nomor_registrasi' => $nomorReg,
                'pemohon_user_id' => null,
                'pemohon_nama' => $input['pemohon_nama'],
                'pemohon_identitas_tipe' => $input['pemohon_identitas_tipe'],
                'pemohon_identitas_nomor' => $input['pemohon_identitas_nomor'],
                'pemohon_alamat' => $input['pemohon_alamat'],
                'pemohon_kontak' => $input['pemohon_kontak'],
                'pemohon_email' => $input['pemohon_email'] ?? null,
                'alat_berat_id' => $input['alat_berat_id'],
                'unit_id' => $input['unit_id'] ?? null,
                'lokasi_pakai' => $input['lokasi_pakai'],
                'tanggal_mulai' => $input['tanggal_mulai'],
                'tanggal_selesai' => $input['tanggal_selesai'],
                'estimasi_jam_operasional' => (float) $input['estimasi_jam_operasional'],
                'jarak_mobilisasi_km' => (float) $input['jarak_mobilisasi_km'],
                'deskripsi_pekerjaan' => $input['deskripsi_pekerjaan'] ?? null,
                'front_office_user_id' => Auth::id(),
                'status' => 'Diajukan',
                'tanggal_pengajuan' => now(),
                'created_by' => Auth::id(),
            ]);

            flash('Permohonan berhasil dibuat dengan nomor ' . $nomorReg);
            return redirect()->route($this->routePrefix . '.index');
        } catch (\Exception $e) {
            flash($e->getMessage())->error();
            return back()->withInput();
        }
    }

    public function show(string $id)
    {
        $data = [
            'model' => Model::with(['alat', 'unit', 'skrd.pembayaran', 'bast', 'frontOffice', 'perjanjian'])->findOrFail($id),
            'menus' => (new HomeAdminController)->menus(),
            'title' => 'DETAIL PERMOHONAN SEWA ALAT BERAT',
        ];
        return view($this->viewPath . 'permohonan_show', $data);
    }

    public function edit(string $id)
    {
        $model = Model::findOrFail($id);

        if (!in_array($model->status, ['Diajukan', 'Disurvey'])) {
            flash('Permohonan dengan status ' . $model->status . ' tidak dapat diubah.')->error();
            return redirect()->route($this->routePrefix . '.show', $id);
        }

        $data = [
            'model' => $model,
            'menus' => (new HomeAdminController)->menus(),
            'method' => 'PUT',
            'route' => [$this->routePrefix . '.update', $id],
            'button' => 'SIMPAN',
            'title' => 'EDIT PERMOHONAN SEWA ALAT BERAT',
            'alatList' => AlatBerat::orderBy('nama')->get(),
            'units' => DataUnit::latest()->pluck('name', 'id'),
        ];
        return view($this->viewPath . 'permohonan_form', $data);
    }

    public function update(Request $request, string $id)
    {
        $model = Model::findOrFail($id);

        if (!in_array($model->status, ['Diajukan', 'Disurvey'])) {
            flash('Permohonan tidak dapat diubah pada status ' . $model->status)->error();
            return redirect()->route($this->routePrefix . '.show', $id);
        }

        $validator = Validator::make($request->all(), [
            'pemohon_nama' => 'required|min:3|max:200',
            'pemohon_alamat' => 'required|min:5',
            'pemohon_kontak' => 'required|min:6|max:40',
            'alat_berat_id' => 'required|integer|exists:m_alat_berat,id',
            'lokasi_pakai' => 'required|min:3|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'estimasi_jam_operasional' => 'required|numeric|min:0',
            'jarak_mobilisasi_km' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }

        $input = $request->all();
        try {
            // Deteksi bentrok saat edit (kecualikan permohonan sendiri)
            $konflik = Model::checkConflict(
                (int) $input['alat_berat_id'],
                $input['tanggal_mulai'],
                $input['tanggal_selesai'],
                $model->id
            );
            if ($konflik->isNotEmpty()) {
                $daftar = $konflik->map(fn($k) =>
                    "{$k->nomor_registrasi} ({$k->tanggal_mulai?->format('d-m-Y')} s/d {$k->tanggal_selesai?->format('d-m-Y')}, status {$k->status})"
                )->implode('; ');
                flash('Alat bentrok dengan permohonan: ' . $daftar)->error();
                return back()->withInput();
            }

            $model->update([
                'pemohon_nama' => $input['pemohon_nama'],
                'pemohon_identitas_tipe' => $input['pemohon_identitas_tipe'] ?? $model->pemohon_identitas_tipe,
                'pemohon_identitas_nomor' => $input['pemohon_identitas_nomor'] ?? $model->pemohon_identitas_nomor,
                'pemohon_alamat' => $input['pemohon_alamat'],
                'pemohon_kontak' => $input['pemohon_kontak'],
                'pemohon_email' => $input['pemohon_email'] ?? $model->pemohon_email,
                'alat_berat_id' => $input['alat_berat_id'],
                'unit_id' => $input['unit_id'] ?? $model->unit_id,
                'lokasi_pakai' => $input['lokasi_pakai'],
                'tanggal_mulai' => $input['tanggal_mulai'],
                'tanggal_selesai' => $input['tanggal_selesai'],
                'estimasi_jam_operasional' => (float) $input['estimasi_jam_operasional'],
                'jarak_mobilisasi_km' => (float) $input['jarak_mobilisasi_km'],
                'deskripsi_pekerjaan' => $input['deskripsi_pekerjaan'] ?? $model->deskripsi_pekerjaan,
                'updated_by' => Auth::id(),
            ]);

            flash('Permohonan berhasil diupdate');
            return redirect()->route($this->routePrefix . '.show', $id);
        } catch (\Exception $e) {
            flash($e->getMessage())->error();
            return back()->withInput();
        }
    }

    public function destroy(string $id)
    {
        $model = Model::findOrFail($id);

        if (!in_array($model->status, ['Diajukan', 'Ditolak', 'Dibatalkan'])) {
            flash('Permohonan pada status ' . $model->status . ' tidak dapat dihapus.')->error();
            return back();
        }

        $model->delete();
        flash('Permohonan berhasil dihapus');
        return back();
    }

    /**
     * Transisi status — disurvey / disetujui / ditolak / batal.
     */
    public function updateStatus(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:Disurvey,Ditolak,Dibatalkan',
            'catatan' => 'nullable|max:500',
            // Parameter teknis hanya divalidasi kalau transisi ke Disurvey
            'jam_operasional_efektif' => 'nullable|numeric|min:0',
            'jarak_mobilisasi_km' => 'nullable|numeric|min:0',
            'kondisi_lokasi' => 'nullable|max:1000',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'hasil_survey' => 'nullable|max:2000',
            'keputusan_survey' => 'nullable|in:layak,tidak_layak,perlu_revisi',
        ]);

        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back();
        }

        $model = Model::findOrFail($id);
        $baru = $request->input('status');
        $catatan = $request->input('catatan');

        $allowed = $this->allowedTransitions();
        if (!in_array($baru, $allowed[$model->status] ?? [])) {
            flash('Transisi status dari ' . $model->status . ' ke ' . $baru . ' tidak diizinkan.')->error();
            return back();
        }

        // Update parameter teknis jika transisi ke Disurvey dan ada input baru
        if ($baru === 'Disurvey') {
            $updates = [];
            if ($request->filled('jam_operasional_efektif')) {
                $updates['estimasi_jam_operasional'] = (float) $request->jam_operasional_efektif;
            }
            if ($request->filled('jarak_mobilisasi_km')) {
                $updates['jarak_mobilisasi_km'] = (float) $request->jarak_mobilisasi_km;
            }
            if (!empty($updates)) {
                $updates['updated_by'] = Auth::id();
                $model->update($updates);
                $model->refresh();
            }
        }

        $model->update([
            'status' => $baru,
            'catatan_penolakan' => in_array($baru, ['Ditolak', 'Dibatalkan']) ? $catatan : null,
            'catatan' => $baru === 'Disurvey' ? ($catatan ?: $model->catatan) : $model->catatan,
            'updated_by' => Auth::id(),
        ]);

        // Auto-generate Berita Acara Survey saat status jadi Disurvey
        if ($baru === 'Disurvey' && !$model->beritaAcaraSurvey) {
            $tanggal = Carbon::today();
            $bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][$tanggal->month - 1];
            $urut = BeritaAcaraSurvey::where('permohonan_type', Model::class)
                ->whereYear('tanggal_survey', $tanggal->year)->count() + 1;
            BeritaAcaraSurvey::create([
                'nomor_bas' => 'BAS/SAB/' . Str::padLeft($urut, 4, '0') . '/' . $bulanRomawi . '/' . $tanggal->year,
                'permohonan_type' => Model::class,
                'permohonan_id' => $model->id,
                'tanggal_survey' => $tanggal->toDateString(),
                'surveyor_user_id' => Auth::id(),
                'lokasi_survey' => $model->lokasi_pakai,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'hasil_survey' => $request->hasil_survey
                    ?: ($catatan ?: 'Survey lokasi dan verifikasi parameter teknis dinyatakan memenuhi.'),
                'keputusan' => $request->keputusan_survey ?: 'layak',
                'parameter_teknis_json' => [
                    'alat_berat_id' => $model->alat_berat_id,
                    'jam_operasional_efektif' => (float) $model->estimasi_jam_operasional,
                    'jarak_mobilisasi_km' => (float) $model->jarak_mobilisasi_km,
                    'kondisi_lokasi' => $request->kondisi_lokasi,
                    'tanggal_mulai' => $model->tanggal_mulai?->toDateString(),
                    'tanggal_selesai' => $model->tanggal_selesai?->toDateString(),
                ],
                'created_by' => Auth::id(),
            ]);
        }

        flash('Status permohonan berhasil diubah menjadi ' . $baru);
        return back();
    }

    /**
     * Generate SKRD + hitung tarif otomatis berdasarkan parameter alat.
     * Support biaya tambahan manual via request (nama, jumlah).
     */
    public function terbitkanSkrd(Request $request, string $id)
    {
        $permohonan = Model::with('alat')->findOrFail($id);

        if (!in_array($permohonan->status, ['Disurvey', 'Diajukan'])) {
            flash('SKRD hanya dapat diterbitkan pada permohonan yang sudah disurvey.')->error();
            return back();
        }

        if ($permohonan->skrd) {
            flash('SKRD untuk permohonan ini sudah diterbitkan.')->error();
            return back();
        }

        $alat = $permohonan->alat;
        if (!$alat) {
            flash('Data alat berat tidak ditemukan.')->error();
            return back();
        }

        try {
            DB::beginTransaction();

            $tanggalTerbit = Carbon::today();

            // Tarif efektif (versi resmi bila ada; fallback inline master) — Req 1.3/1.5
            $tarif = app(\App\Services\Retribusi\TarifService::class)
                ->tarifAlatEfektif($alat->id, $tanggalTerbit->toDateString());
            if (!$tarif) {
                DB::rollBack();
                flash('Tarif alat belum ditetapkan. Tetapkan tarif terlebih dahulu sebelum menerbitkan SKRD.')->error();
                return back();
            }

            $hari = max(1, Carbon::parse($permohonan->tanggal_mulai)
                ->diffInDays(Carbon::parse($permohonan->tanggal_selesai)) + 1);
            $jam = (float) $permohonan->estimasi_jam_operasional;
            $km = (float) $permohonan->jarak_mobilisasi_km;

            $tarifPerJam = (int) $tarif['tarif_per_jam'];
            $tarifPerHari = (int) $tarif['tarif_per_hari'];
            $tarifMobilisasi = (int) $tarif['tarif_mobilisasi_per_km'];

            $subtotalJam = (int) floor($jam * $tarifPerJam);
            $subtotalHari = (int) floor($hari * $tarifPerHari);
            $subtotalSewa = $subtotalJam + $subtotalHari;

            $biayaMobilisasi = (int) floor($km * $tarifMobilisasi);

            $tarifRef = [
                'sumber' => $tarif['sumber'],
                'tarif_versi_id' => $tarif['tarif_versi_id'],
                'nomor_perda' => $tarif['nomor_perda'],
                'tarif_per_jam' => $tarifPerJam,
                'tarif_per_hari' => $tarifPerHari,
                'tarif_mobilisasi_per_km' => $tarifMobilisasi,
            ];

            // Biaya tambahan manual
            $biayaTambahanItems = [];
            $biayaTambahan = 0;
            $inputBiaya = $request->input('biaya_tambahan', []);
            if (is_array($inputBiaya)) {
                foreach ($inputBiaya as $row) {
                    $nama = trim($row['nama'] ?? '');
                    $jml = (int) ($row['jumlah'] ?? 0);
                    if ($nama === '' || $jml <= 0) continue;
                    $biayaTambahanItems[] = ['nama' => $nama, 'jumlah' => $jml, 'keterangan' => $row['keterangan'] ?? null];
                    $biayaTambahan += $jml;
                }
            }

            $total = $subtotalSewa + $biayaMobilisasi + $biayaTambahan;

            $rincian = [
                ['nama' => 'Sewa alat per jam', 'kuantitas' => $jam, 'tarif_satuan' => $tarifPerJam, 'subtotal' => $subtotalJam],
                ['nama' => 'Sewa alat per hari', 'kuantitas' => $hari, 'tarif_satuan' => $tarifPerHari, 'subtotal' => $subtotalHari],
                ['nama' => 'Mobilisasi (per km)', 'kuantitas' => $km, 'tarif_satuan' => $tarifMobilisasi, 'subtotal' => $biayaMobilisasi],
            ];
            foreach ($biayaTambahanItems as $it) {
                $rincian[] = ['nama' => $it['nama'] . ' (biaya tambahan)', 'kuantitas' => 1, 'tarif_satuan' => $it['jumlah'], 'subtotal' => $it['jumlah']];
            }

            $nomorSkrd = $this->generateNomorSkrd($tanggalTerbit);

            SewaSkrd::create([
                'nomor_skrd' => $nomorSkrd,
                'permohonan_id' => $permohonan->id,
                'tanggal_terbit' => $tanggalTerbit->toDateString(),
                'tanggal_jatuh_tempo' => $tanggalTerbit->copy()->addDays(30)->toDateString(),
                'subtotal_sewa' => $subtotalSewa,
                'biaya_mobilisasi' => $biayaMobilisasi,
                'biaya_tambahan' => $biayaTambahan,
                'biaya_tambahan_items_json' => $biayaTambahanItems,
                'total_rupiah' => $total,
                'rincian_json' => $rincian,
                'tarif_versi_ref_json' => $tarifRef,
                'status_skrd' => 'terbit',
                'diterbitkan_oleh_user_id' => Auth::id(),
                'created_by' => Auth::id(),
            ]);

            // Auto-generate STS — rekening kas/PAD dari konfigurasi (Req 8.1)
            $skrdBaru = SewaSkrd::where('nomor_skrd', $nomorSkrd)->first();
            $kas = \App\Models\Retribusi\KonfigurasiKas::resolusi('sewa', $permohonan->unit_id);
            $bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][$tanggalTerbit->month - 1];
            $urutSts = Sts::where('skrd_type', SewaSkrd::class)
                ->whereYear('tanggal_terbit', $tanggalTerbit->year)->count() + 1;
            Sts::create([
                'nomor_sts' => 'STS/SAB/' . Str::padLeft($urutSts, 4, '0') . '/' . $bulanRomawi . '/' . $tanggalTerbit->year,
                'skrd_type' => SewaSkrd::class,
                'skrd_id' => $skrdBaru->id,
                'tanggal_terbit' => $tanggalTerbit->toDateString(),
                'total_rupiah' => $total,
                'nomor_rekening_kas' => $kas->nomor_rekening_kas ?? null,
                'bank_kas' => $kas->bank_kas ?? null,
                'kode_rekening_pad' => $kas->kode_rekening_pad ?? null,
                'created_by' => Auth::id(),
            ]);

            $permohonan->update([
                'status' => 'SKRD_Terbit',
                'updated_by' => Auth::id(),
            ]);

            // Notifikasi SKRD terbit ke pemohon (Task 9)
            app(\App\Services\Retribusi\NotifikasiService::class)
                ->skrdTerbit($skrdBaru, $permohonan);

            DB::commit();

            flash('SKRD berhasil diterbitkan dengan nomor ' . $nomorSkrd);
            return redirect()->route($this->routePrefix . '.show', $permohonan->id);
        } catch (\Exception $e) {
            DB::rollBack();
            flash($e->getMessage())->error();
            return back();
        }
    }

    private function generateNomorRegistrasi(): string
    {
        $tanggal = now()->format('Ymd');
        $urut = Model::whereDate('tanggal_pengajuan', today())->count() + 1;
        return 'REG-SAB/' . $tanggal . '/' . Str::padLeft($urut, 4, '0');
    }

    private function generateNomorSkrd(Carbon $tanggal): string
    {
        $bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][$tanggal->month - 1];
        $tahun = $tanggal->year;
        $urut = SewaSkrd::whereYear('tanggal_terbit', $tahun)->count() + 1;
        return 'SKRD/SAB/' . Str::padLeft($urut, 4, '0') . '/' . $bulanRomawi . '/' . $tahun;
    }

    private function statusList(): array
    {
        return [
            'Diajukan' => 'Diajukan',
            'Disurvey' => 'Disurvey',
            'SKRD_Terbit' => 'SKRD Terbit',
            'Diverifikasi' => 'Diverifikasi',
            'Disetujui_PA' => 'Disetujui PA',
            'Dibayar' => 'Dibayar',
            'Selesai' => 'Selesai',
            'Ditolak' => 'Ditolak',
            'Dibatalkan' => 'Dibatalkan',
        ];
    }

    private function allowedTransitions(): array
    {
        return [
            'Diajukan'     => ['Disurvey', 'Ditolak', 'Dibatalkan'],
            'Disurvey'     => ['Ditolak', 'Dibatalkan'],
            'SKRD_Terbit'  => ['Ditolak', 'Dibatalkan'],
            'Diverifikasi' => [],
            'Disetujui_PA' => [],
            'Dibayar'      => [],
            'Selesai'      => [],
            'Ditolak'      => [],
            'Dibatalkan'   => [],
        ];
    }
}
