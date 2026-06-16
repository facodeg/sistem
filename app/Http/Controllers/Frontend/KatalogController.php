<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Retribusi\AlatBerat;
use App\Models\Retribusi\JenisUji;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    /**
     * Halaman publik: Katalog Alat Berat
     */
    public function alat(Request $request)
    {
        $q = $request->get('q');
        $kategori = $request->get('jenis');
        $status = $request->get('status');

        $query = AlatBerat::where('status', '!=', 'nonaktif');

        if ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama', 'like', "%{$q}%")
                    ->orWhere('merek', 'like', "%{$q}%")
                    ->orWhere('kode_alat', 'like', "%{$q}%");
            });
        }
        if ($kategori) $query->where('jenis', $kategori);
        if ($status) $query->where('status', $status);

        $alat = $query->orderBy('status')->orderBy('nama')->get();

        // Ambil jenis unik untuk filter dropdown
        $jenisList = AlatBerat::where('status', '!=', 'nonaktif')
            ->distinct()->pluck('jenis')->sort()->values();

        return view('frontend.landingpage.katalog_alat', [
            'alat' => $alat,
            'jenisList' => $jenisList,
            'q' => $q,
            'kategori' => $kategori,
            'status' => $status,
        ]);
    }

    /**
     * Halaman publik: Jasa Laboratorium Sipil
     */
    public function lab(Request $request)
    {
        $q = $request->get('q');
        $kategori = $request->get('kategori');

        $query = JenisUji::where('is_active', 1);

        if ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_uji', 'like', "%{$q}%")
                    ->orWhere('metode_standar', 'like', "%{$q}%")
                    ->orWhere('kode_uji', 'like', "%{$q}%");
            });
        }
        if ($kategori) $query->where('kategori', $kategori);

        $jasa = $query->orderBy('kategori')->orderBy('nama_uji')->get();

        $kategoriList = JenisUji::where('is_active', 1)
            ->distinct()->pluck('kategori')->sort()->values();

        return view('frontend.landingpage.katalog_lab', [
            'jasa' => $jasa,
            'kategoriList' => $kategoriList,
            'q' => $q,
            'kategori' => $kategori,
        ]);
    }
}
