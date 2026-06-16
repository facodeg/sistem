<?php

namespace App\Http\Controllers\Admin\Retribusi;

use App\Http\Controllers\Admin\HomeAdminController;
use App\Http\Controllers\Controller;
use App\Models\Retribusi\AuditLog;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Controller tampilan Audit Log — hanya read-only (Req 10.3).
 * Akses dibatasi untuk peran admin/auditor via middleware.
 */
class AuditLogController extends Controller
{
    private $viewPath = 'backend.menu.audit.';

    public function __construct()
    {
        $this->middleware('role:admin');
    }

    public function index(Request $request)
    {
        $query = AuditLog::query()->latest('created_at');

        // Filter berdasarkan aktor
        if ($userId = $request->get('user_id')) {
            $query->where('user_id', (int) $userId);
        }

        // Filter berdasarkan entitas
        if ($entityType = $request->get('entity_type')) {
            $query->where('auditable_type', $entityType);
        }
        if ($entityId = $request->get('entity_id')) {
            $query->where('auditable_id', (int) $entityId);
        }

        // Filter berdasarkan aksi
        if ($aksi = $request->get('aksi')) {
            $query->where('aksi', $aksi);
        }

        // Filter berdasarkan rentang waktu
        if ($dari = $request->get('dari')) {
            $query->where('created_at', '>=', Carbon::parse($dari)->startOfDay());
        }
        if ($sampai = $request->get('sampai')) {
            $query->where('created_at', '<=', Carbon::parse($sampai)->endOfDay());
        }

        $data = [
            'title' => 'AUDIT LOG',
            'menus' => (new HomeAdminController)->menus(),
            'logs' => $query->paginate(50)->appends($request->query()),
            'filters' => $request->only(['user_id', 'entity_type', 'entity_id', 'aksi', 'dari', 'sampai']),
            'aksiOptions' => ['created', 'updated', 'deleted', 'akses_ditolak'],
            'entityOptions' => $this->entityOptions(),
        ];

        return view($this->viewPath . 'index', $data);
    }

    public function show(string $id)
    {
        $log = AuditLog::findOrFail($id);

        $data = [
            'title' => 'DETAIL AUDIT LOG #' . $log->id,
            'menus' => (new HomeAdminController)->menus(),
            'log' => $log,
        ];

        return view($this->viewPath . 'show', $data);
    }

    private function entityOptions(): array
    {
        return [
            'App\\Models\\Retribusi\\PermohonanSewa' => 'Permohonan Sewa',
            'App\\Models\\Retribusi\\PermohonanUji' => 'Permohonan Uji',
            'App\\Models\\Retribusi\\SewaSkrd' => 'SKRD Sewa',
            'App\\Models\\Retribusi\\UjiSkrd' => 'SKRD Uji',
            'App\\Models\\Retribusi\\SewaPembayaran' => 'Pembayaran Sewa',
            'App\\Models\\Retribusi\\UjiPembayaran' => 'Pembayaran Uji',
            'App\\Models\\Retribusi\\TarifAlat' => 'Tarif Alat',
            'App\\Models\\Retribusi\\TarifUji' => 'Tarif Uji',
        ];
    }
}
