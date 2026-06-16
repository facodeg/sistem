<?php

namespace App\Http\Controllers\Admin\Retribusi;

use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Controller;
use App\Models\Retribusi\AlatBerat;
use App\Models\Retribusi\PermohonanSewa;
use App\Models\Retribusi\SewaBast as Model;
use App\Models\Auth\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class SewaBastController extends Controller
{
    private $routePrefix = 'sewa-bast';
    private $viewPath = 'backend.menu.sewa.';

    public function index(Request $request)
    {
        $query = Model::with(['permohonan', 'alat', 'operator'])->latest('tanggal_serah');

        if ($jenis = $request->get('jenis')) {
            $query->where('jenis', $jenis);
        }

        $data = [
            'title' => 'BERITA ACARA SERAH TERIMA ALAT BERAT',
            'menus' => (new HomeAdminController)->menus(),
            'models' => $query->paginate(25)->appends($request->query()),
            'jenisFilter' => $jenis,
        ];
        return view($this->viewPath . 'bast_index', $data);
    }

    public function create(Request $request)
    {
        $permohonanId = $request->get('permohonan_id');
        $permohonan = $permohonanId ? PermohonanSewa::with('alat')->findOrFail($permohonanId) : null;

        if ($permohonan && !in_array($permohonan->status, ['Dibayar', 'Selesai'])) {
            flash('BAST hanya dapat diterbitkan pada permohonan status Dibayar.')->error();
            return redirect()->route('permohonan-sewa.show', $permohonan->id);
        }

        // Default jenis: kalau belum ada BAST serah → serah, kalau sudah ada serah dan belum kembali → kembali
        $defaultJenis = 'serah';
        if ($permohonan) {
            $hasSerah = $permohonan->bast()->where('jenis', 'serah')->exists();
            $hasKembali = $permohonan->bast()->where('jenis', 'kembali')->exists();
            if ($hasSerah && !$hasKembali) {
                $defaultJenis = 'kembali';
            }
        }

        $data = [
            'model' => new Model(['jenis' => $defaultJenis]),
            'menus' => (new HomeAdminController)->menus(),
            'method' => 'POST',
            'route' => $this->routePrefix . '.store',
            'button' => 'SIMPAN BAST',
            'title' => $defaultJenis === 'kembali' ? 'TERBITKAN BAST — PENGEMBALIAN ALAT' : 'TERBITKAN BAST — PENYERAHAN ALAT',
            'permohonanList' => PermohonanSewa::whereIn('status', ['Dibayar'])
                ->with('alat')
                ->orderByDesc('id')
                ->get(),
            'permohonanSelected' => $permohonan,
            'operatorList' => User::orderBy('nama')->get(['id', 'nama']),
            'defaultJenis' => $defaultJenis,
        ];
        return view($this->viewPath . 'bast_form', $data);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'permohonan_id' => 'required|integer|exists:t_permohonan_sewa,id',
            'jenis' => 'required|in:serah,kembali',
            'tanggal_serah' => 'required|date',
            'operator_user_id' => 'nullable|integer|exists:m_users,id',
            'lokasi_serah' => 'nullable|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'jam_hm' => 'nullable|numeric|min:0',
            'bbm_persen' => 'nullable|integer|min:0|max:100',
            'catatan_kondisi' => 'nullable|max:1000',
            'penerima_nama' => 'required|min:3|max:200',
            'penerima_kontak' => 'required|min:4|max:40',
            'tanda_tangan_operator' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'tanda_tangan_pemohon' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'catatan' => 'nullable|max:1000',
        ]);

        if ($validator->fails()) {
            flash($validator->messages()->first())->error();
            return back()->withInput();
        }

        $input = $request->all();

        try {
            DB::beginTransaction();

            $permohonan = PermohonanSewa::with('alat')->findOrFail($input['permohonan_id']);

            if (!in_array($permohonan->status, ['Dibayar'])) {
                DB::rollBack();
                flash('Permohonan tidak dalam status Dibayar.')->error();
                return back()->withInput();
            }

            $jenis = $input['jenis'];

            // Validasi urutan: harus ada BAST serah sebelum BAST kembali
            if ($jenis === 'kembali') {
                $hasSerah = $permohonan->bast()->where('jenis', 'serah')->exists();
                if (!$hasSerah) {
                    DB::rollBack();
                    flash('BAST pengembalian harus didahului BAST penyerahan.')->error();
                    return back()->withInput();
                }
                $hasKembali = $permohonan->bast()->where('jenis', 'kembali')->exists();
                if ($hasKembali) {
                    DB::rollBack();
                    flash('BAST pengembalian sudah pernah diterbitkan.')->error();
                    return back()->withInput();
                }
            } else {
                $hasSerah = $permohonan->bast()->where('jenis', 'serah')->exists();
                if ($hasSerah) {
                    DB::rollBack();
                    flash('BAST penyerahan sudah pernah diterbitkan.')->error();
                    return back()->withInput();
                }
            }

            $ttdOperatorPath = null;
            $ttdPemohonPath = null;
            if ($request->hasFile('tanda_tangan_operator')) {
                $ttdOperatorPath = $request->file('tanda_tangan_operator')->store('retribusi/bast-ttd', 'public');
            }
            if ($request->hasFile('tanda_tangan_pemohon')) {
                $ttdPemohonPath = $request->file('tanda_tangan_pemohon')->store('retribusi/bast-ttd', 'public');
            }

            $kondisiJson = [
                'kondisi' => $input['kondisi'],
                'jam_hm' => isset($input['jam_hm']) ? (float) $input['jam_hm'] : null,
                'bbm_persen' => isset($input['bbm_persen']) ? (int) $input['bbm_persen'] : null,
                'catatan' => $input['catatan_kondisi'] ?? null,
            ];

            $tanggal = Carbon::parse($input['tanggal_serah']);
            $nomor = $this->generateNomorBast($jenis, $tanggal);

            $bast = Model::create([
                'nomor_bast' => $nomor,
                'permohonan_id' => $permohonan->id,
                'alat_berat_id' => $permohonan->alat_berat_id,
                'operator_user_id' => $input['operator_user_id'] ?? Auth::id(),
                'jenis' => $jenis,
                'tanggal_serah' => $tanggal,
                'kondisi_serah_json' => $kondisiJson,
                'lokasi_serah' => $input['lokasi_serah'] ?? null,
                'latitude' => $input['latitude'] ?? null,
                'longitude' => $input['longitude'] ?? null,
                'penerima_nama' => $input['penerima_nama'],
                'penerima_kontak' => $input['penerima_kontak'],
                'tanda_tangan_operator_path' => $ttdOperatorPath,
                'tanda_tangan_pemohon_path' => $ttdPemohonPath,
                'catatan' => $input['catatan'] ?? null,
                'created_by' => Auth::id(),
            ]);

            // Transisi status alat + permohonan
            if ($jenis === 'serah') {
                // Alat dipindah ke status "disewa"
                if ($permohonan->alat) {
                    $permohonan->alat->update(['status' => 'disewa']);
                }
            } else {
                // BAST kembali → permohonan Selesai, alat kembali tersedia
                $permohonan->update([
                    'status' => 'Selesai',
                    'updated_by' => Auth::id(),
                ]);
                if ($permohonan->alat) {
                    $kondisi = $input['kondisi'];
                    $permohonan->alat->update([
                        'status' => 'tersedia',
                        'kondisi' => $kondisi,
                    ]);
                }
            }

            DB::commit();

            flash('BAST ' . $jenis . ' berhasil diterbitkan dengan nomor ' . $nomor);
            return redirect()->route($this->routePrefix . '.show', $bast->id);
        } catch (\Throwable $e) {
            DB::rollBack();
            flash($e->getMessage())->error();
            return back()->withInput();
        }
    }

    public function show(string $id)
    {
        $data = [
            'model' => Model::with(['permohonan.pemohon', 'alat', 'operator'])->findOrFail($id),
            'menus' => (new HomeAdminController)->menus(),
            'title' => 'DETAIL BERITA ACARA SERAH TERIMA',
        ];
        return view($this->viewPath . 'bast_show', $data);
    }

    public function destroy(string $id)
    {
        $bast = Model::with('permohonan')->findOrFail($id);

        try {
            DB::beginTransaction();

            // Rollback transisi status alat jika BAST serah dihapus
            if ($bast->jenis === 'serah' && $bast->permohonan && $bast->permohonan->alat) {
                $bast->permohonan->alat->update(['status' => 'tersedia']);
            }
            if ($bast->jenis === 'kembali' && $bast->permohonan) {
                $bast->permohonan->update(['status' => 'Dibayar']);
                if ($bast->permohonan->alat) {
                    $bast->permohonan->alat->update(['status' => 'disewa']);
                }
            }

            if ($bast->tanda_tangan_operator_path) Storage::disk('public')->delete($bast->tanda_tangan_operator_path);
            if ($bast->tanda_tangan_pemohon_path) Storage::disk('public')->delete($bast->tanda_tangan_pemohon_path);

            $bast->delete();

            DB::commit();

            flash('BAST berhasil dihapus dan status dikembalikan.');
            return redirect()->route($this->routePrefix . '.index');
        } catch (\Throwable $e) {
            DB::rollBack();
            flash($e->getMessage())->error();
            return back();
        }
    }

    private function generateNomorBast(string $jenis, Carbon $tanggal): string
    {
        $kodeJenis = $jenis === 'kembali' ? 'BAR' : 'BAST'; // BAR = Berita Acara Pengembalian
        $bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][$tanggal->month - 1];
        $tahun = $tanggal->year;
        $urut = Model::whereYear('tanggal_serah', $tahun)->where('jenis', $jenis)->count() + 1;
        return $kodeJenis . '/SAB/' . Str::padLeft($urut, 4, '0') . '/' . $bulanRomawi . '/' . $tahun;
    }
}
