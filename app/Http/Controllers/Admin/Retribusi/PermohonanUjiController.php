<?php

namespace App\Http\Controllers\Admin\Retribusi;

use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Controller;
use App\Models\Retribusi\BeritaAcaraSurvey;
use App\Models\Retribusi\JenisUji;
use App\Models\Retribusi\PermohonanUji as Model;
use App\Models\Retribusi\PermohonanUjiItem;
use App\Models\Retribusi\Sts;
use App\Models\Retribusi\UjiSkrd;
use App\Models\Data\DataUnit as Unit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PermohonanUjiController extends Controller
{
    private $routePrefix = 'permohonan-uji';
    private $viewPath = 'backend.menu.lab.';

    public function index(Request $request)
    {
        $query = Model::with(['unit', 'skrd', 'items'])->latest();

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $data = [
            'title' => 'PERMOHONAN | PENGUJIAN MATERIAL',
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
            'title' => 'PENGAJUAN PENGUJIAN MATERIAL',
            'jenisUji' => JenisUji::where('is_active', 1)->orderBy('kategori')->orderBy('nama_uji')->get(),
            'units' => Unit::latest()->pluck('name', 'id'),
            'itemsExisting' => collect(),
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
            'unit_id' => 'nullable|integer',
            'nama_proyek' => 'nullable|max:255',
            'lokasi_proyek' => 'nullable|max:255',
            'deskripsi_material' => 'nullable',
            'tanggal_penerimaan_sampel' => 'nullable|date',
            'items' => 'required|array|min:1',
            'items.*.jenis_uji_id' => 'required|integer|exists:m_jenis_uji,id',
            'items.*.jumlah_sampel' => 'required|integer|min:1',
            'items.*.deskripsi_sampel' => 'nullable|max:255',
        ], [
            'items.required' => 'Minimal satu jenis uji harus dipilih.',
        ]);

        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }

        $input = $request->all();

        try {
            DB::beginTransaction();

            $nomorReg = $this->generateNomorRegistrasi();
            $permohonan = Model::create([
                'nomor_registrasi' => $nomorReg,
                'pemohon_user_id' => null,
                'pemohon_nama' => $input['pemohon_nama'],
                'pemohon_identitas_tipe' => $input['pemohon_identitas_tipe'],
                'pemohon_identitas_nomor' => $input['pemohon_identitas_nomor'],
                'pemohon_alamat' => $input['pemohon_alamat'],
                'pemohon_kontak' => $input['pemohon_kontak'],
                'pemohon_email' => $input['pemohon_email'] ?? null,
                'unit_id' => $input['unit_id'] ?? null,
                'nama_proyek' => $input['nama_proyek'] ?? null,
                'lokasi_proyek' => $input['lokasi_proyek'] ?? null,
                'deskripsi_material' => $input['deskripsi_material'] ?? null,
                'tanggal_penerimaan_sampel' => $input['tanggal_penerimaan_sampel'] ?? null,
                'front_office_user_id' => Auth::id(),
                'status' => 'Diajukan',
                'tanggal_pengajuan' => now(),
                'created_by' => Auth::id(),
            ]);

            foreach ($input['items'] as $row) {
                $jenis = JenisUji::findOrFail($row['jenis_uji_id']);
                PermohonanUjiItem::create([
                    'permohonan_id' => $permohonan->id,
                    'jenis_uji_id' => $jenis->id,
                    'jumlah_sampel' => (int) $row['jumlah_sampel'],
                    'tarif_satuan_snapshot' => (int) $jenis->tarif_satuan,
                    'deskripsi_sampel' => $row['deskripsi_sampel'] ?? null,
                ]);
            }

            DB::commit();

            flash('Permohonan pengujian berhasil dibuat dengan nomor ' . $nomorReg);
            return redirect()->route($this->routePrefix . '.show', $permohonan->id);
        } catch (\Exception $e) {
            DB::rollBack();
            flash($e->getMessage())->error();
            return back()->withInput();
        }
    }

    public function show(string $id)
    {
        $data = [
            'model' => Model::with([
                'unit', 'items.jenisUji', 'skrd.pembayaran', 'sertifikat', 'frontOffice',
            ])->findOrFail($id),
            'menus' => (new HomeAdminController)->menus(),
            'title' => 'DETAIL PERMOHONAN PENGUJIAN',
        ];
        return view($this->viewPath . 'permohonan_show', $data);
    }

    public function edit(string $id)
    {
        $model = Model::with('items')->findOrFail($id);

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
            'title' => 'EDIT PERMOHONAN PENGUJIAN',
            'jenisUji' => JenisUji::where('is_active', 1)->orderBy('kategori')->orderBy('nama_uji')->get(),
            'units' => Unit::latest()->pluck('name', 'id'),
            'itemsExisting' => $model->items,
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
            'items' => 'required|array|min:1',
            'items.*.jenis_uji_id' => 'required|integer|exists:m_jenis_uji,id',
            'items.*.jumlah_sampel' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }

        $input = $request->all();
        try {
            DB::beginTransaction();

            $model->update([
                'pemohon_nama' => $input['pemohon_nama'],
                'pemohon_identitas_tipe' => $input['pemohon_identitas_tipe'] ?? $model->pemohon_identitas_tipe,
                'pemohon_identitas_nomor' => $input['pemohon_identitas_nomor'] ?? $model->pemohon_identitas_nomor,
                'pemohon_alamat' => $input['pemohon_alamat'],
                'pemohon_kontak' => $input['pemohon_kontak'],
                'pemohon_email' => $input['pemohon_email'] ?? $model->pemohon_email,
                'unit_id' => $input['unit_id'] ?? $model->unit_id,
                'nama_proyek' => $input['nama_proyek'] ?? $model->nama_proyek,
                'lokasi_proyek' => $input['lokasi_proyek'] ?? $model->lokasi_proyek,
                'deskripsi_material' => $input['deskripsi_material'] ?? $model->deskripsi_material,
                'tanggal_penerimaan_sampel' => $input['tanggal_penerimaan_sampel'] ?? $model->tanggal_penerimaan_sampel,
                'updated_by' => Auth::id(),
            ]);

            // Replace items
            $model->items()->delete();
            foreach ($input['items'] as $row) {
                $jenis = JenisUji::findOrFail($row['jenis_uji_id']);
                PermohonanUjiItem::create([
                    'permohonan_id' => $model->id,
                    'jenis_uji_id' => $jenis->id,
                    'jumlah_sampel' => (int) $row['jumlah_sampel'],
                    'tarif_satuan_snapshot' => (int) $jenis->tarif_satuan,
                    'deskripsi_sampel' => $row['deskripsi_sampel'] ?? null,
                ]);
            }

            DB::commit();

            flash('Permohonan berhasil diupdate');
            return redirect()->route($this->routePrefix . '.show', $id);
        } catch (\Exception $e) {
            DB::rollBack();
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

        $model->items()->delete();
        $model->delete();
        flash('Permohonan berhasil dihapus');
        return back();
    }

    public function updateStatus(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:Disurvey,Pengujian,Ditolak,Dibatalkan',
            'catatan' => 'nullable|max:500',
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

        $model->update([
            'status' => $baru,
            'catatan_penolakan' => in_array($baru, ['Ditolak', 'Dibatalkan']) ? $catatan : null,
            'catatan' => in_array($baru, ['Disurvey', 'Pengujian']) ? ($catatan ?: $model->catatan) : $model->catatan,
            'updated_by' => Auth::id(),
        ]);

        // Auto-generate BAS saat Disurvey
        if ($baru === 'Disurvey' && !$model->beritaAcaraSurvey) {
            $tanggal = Carbon::today();
            $bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][$tanggal->month - 1];
            $urut = BeritaAcaraSurvey::where('permohonan_type', Model::class)
                ->whereYear('tanggal_survey', $tanggal->year)->count() + 1;
            BeritaAcaraSurvey::create([
                'nomor_bas' => 'BAS/LAB/' . Str::padLeft($urut, 4, '0') . '/' . $bulanRomawi . '/' . $tanggal->year,
                'permohonan_type' => Model::class,
                'permohonan_id' => $model->id,
                'tanggal_survey' => $tanggal->toDateString(),
                'surveyor_user_id' => Auth::id(),
                'lokasi_survey' => $model->lokasi_proyek,
                'hasil_survey' => $catatan ?: 'Verifikasi sampel dan parameter pengujian dinyatakan memenuhi.',
                'keputusan' => 'layak',
                'parameter_teknis_json' => [
                    'nama_proyek' => $model->nama_proyek,
                    'jumlah_item' => $model->items()->count(),
                    'jumlah_sampel_total' => $model->items()->sum('jumlah_sampel'),
                ],
                'created_by' => Auth::id(),
            ]);
        }

        flash('Status permohonan berhasil diubah menjadi ' . $baru);
        return back();
    }

    public function terbitkanSkrd(string $id)
    {
        $permohonan = Model::with('items.jenisUji')->findOrFail($id);

        if (!in_array($permohonan->status, ['Disurvey', 'Diajukan'])) {
            flash('SKRD hanya dapat diterbitkan pada permohonan yang sudah disurvey.')->error();
            return back();
        }

        if ($permohonan->skrd) {
            flash('SKRD untuk permohonan ini sudah diterbitkan.')->error();
            return back();
        }

        if ($permohonan->items->isEmpty()) {
            flash('Permohonan belum memiliki item pengujian.')->error();
            return back();
        }

        try {
            DB::beginTransaction();

            $rincian = [];
            $subtotal = 0;
            $tarifItems = [];
            foreach ($permohonan->items as $item) {
                $tarif = (int) $item->tarif_satuan_snapshot;
                $qty = (int) $item->jumlah_sampel;
                $sub = (int) floor($tarif * $qty);
                $subtotal += $sub;

                $rincian[] = [
                    'nama' => $item->jenisUji->nama_uji ?? '-',
                    'kode' => $item->jenisUji->kode_uji ?? '-',
                    'satuan' => $item->jenisUji->satuan ?? 'sampel',
                    'kuantitas' => $qty,
                    'tarif_satuan' => $tarif,
                    'subtotal' => $sub,
                ];

                $tarifItems[] = [
                    'jenis_uji_id' => $item->jenis_uji_id,
                    'tarif_satuan' => $tarif,
                ];
            }

            $biayaTambahan = 0;
            $total = $subtotal + $biayaTambahan;

            // Referensi dasar tarif: untuk uji, tarif dibekukan per item saat pengajuan.
            $tarifRef = ['sumber' => 'snapshot_item', 'items' => $tarifItems];

            $tanggalTerbit = Carbon::today();
            $nomorSkrd = $this->generateNomorSkrd($tanggalTerbit);

            UjiSkrd::create([
                'nomor_skrd' => $nomorSkrd,
                'permohonan_id' => $permohonan->id,
                'tanggal_terbit' => $tanggalTerbit->toDateString(),
                'tanggal_jatuh_tempo' => $tanggalTerbit->copy()->addDays(30)->toDateString(),
                'subtotal_uji' => $subtotal,
                'biaya_tambahan' => $biayaTambahan,
                'total_rupiah' => $total,
                'rincian_json' => $rincian,
                'tarif_versi_ref_json' => $tarifRef,
                'status_skrd' => 'terbit',
                'diterbitkan_oleh_user_id' => Auth::id(),
                'created_by' => Auth::id(),
            ]);

            // Auto-generate STS — rekening kas/PAD dari konfigurasi (Req 8.1)
            $skrdBaru = UjiSkrd::where('nomor_skrd', $nomorSkrd)->first();
            $kas = \App\Models\Retribusi\KonfigurasiKas::resolusi('uji', $permohonan->unit_id);
            $bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][$tanggalTerbit->month - 1];
            $urutSts = Sts::where('skrd_type', UjiSkrd::class)
                ->whereYear('tanggal_terbit', $tanggalTerbit->year)->count() + 1;
            Sts::create([
                'nomor_sts' => 'STS/LAB/' . Str::padLeft($urutSts, 4, '0') . '/' . $bulanRomawi . '/' . $tanggalTerbit->year,
                'skrd_type' => UjiSkrd::class,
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
        return 'REG-LAB/' . $tanggal . '/' . Str::padLeft($urut, 4, '0');
    }

    private function generateNomorSkrd(Carbon $tanggal): string
    {
        $bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][$tanggal->month - 1];
        $tahun = $tanggal->year;
        $urut = UjiSkrd::whereYear('tanggal_terbit', $tahun)->count() + 1;
        return 'SKRD/LAB/' . Str::padLeft($urut, 4, '0') . '/' . $bulanRomawi . '/' . $tahun;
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
            'Pengujian' => 'Pengujian',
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
            'Dibayar'      => ['Pengujian'],
            'Pengujian'    => [],
            'Selesai'      => [],
            'Ditolak'      => [],
            'Dibatalkan'   => [],
        ];
    }
}
