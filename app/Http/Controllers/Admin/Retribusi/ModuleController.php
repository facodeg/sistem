<?php

namespace App\Http\Controllers\Admin\Retribusi;

use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Controller;
use App\Support\ModuleRegistry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ModuleController extends Controller
{
    private $viewPath = 'backend.menu.pengaturan.';

    public function index()
    {
        $modules = ModuleRegistry::all();

        // Enrich dengan stats tabel + dependent info
        foreach ($modules as $slug => &$mod) {
            $mod['stats'] = ModuleRegistry::tableStats($mod['tables'] ?? []);
            $mod['dependents'] = ModuleRegistry::dependents($slug);
        }
        unset($mod);

        // Group by kategori
        $grouped = collect($modules)->groupBy('kategori');
        $kategoriLabel = [
            'A' => 'Sewa Alat Berat',
            'B' => 'Laboratorium Sipil',
            'X' => 'Lintas Layanan',
        ];

        return view($this->viewPath . 'module_index', [
            'title' => 'MANAJEMEN MODUL RETRIBUSI',
            'menus' => (new HomeAdminController)->menus(),
            'grouped' => $grouped,
            'kategoriLabel' => $kategoriLabel,
            'totalAktif' => collect($modules)->where('is_active', true)->count(),
            'totalNonaktif' => collect($modules)->where('is_active', false)->count(),
        ]);
    }

    public function show(string $slug)
    {
        $mod = ModuleRegistry::get($slug);
        if (!$mod) {
            flash('Modul tidak ditemukan.')->error();
            return redirect()->route('modul.index');
        }
        $mod['stats'] = ModuleRegistry::tableStats($mod['tables'] ?? []);
        $mod['dependents'] = ModuleRegistry::dependents($slug);

        // Resolve route berdasarkan nama dari listmenu
        return view($this->viewPath . 'module_show', [
            'title' => 'DETAIL MODUL: ' . $mod['name'],
            'menus' => (new HomeAdminController)->menus(),
            'mod' => $mod,
        ]);
    }

    public function toggle(Request $request, string $slug)
    {
        $active = $request->boolean('active');
        try {
            ModuleRegistry::setActive($slug, $active, Auth::id());
            flash('Status modul berhasil diperbarui.');
        } catch (\Throwable $e) {
            flash($e->getMessage())->error();
        }
        return back();
    }
}
