<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Otorisasi berbasis peran fungsional (Req 9).
 *
 * Penggunaan pada route: ->middleware('role:bendahara')
 *                        ->middleware('role:kepala_upt,ppk_skpd,pa')
 *
 * Peran 'admin' selalu diizinkan (superuser). Peran diambil dari relasi
 * m_users.role_id -> m_roles.name pada pengguna terautentikasi (guard web).
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::user();

        if (! $user) {
            return $this->tolak($request, 'Anda harus masuk terlebih dahulu.', 401);
        }

        $peran = optional($user->role)->name;

        // admin = superuser, selalu lolos
        if ($peran === 'admin') {
            return $next($request);
        }

        if ($peran !== null && in_array($peran, $roles, true)) {
            return $next($request);
        }

        // Catat percobaan akses tidak sah ke audit trail (Task 10)
        \App\Observers\AuditObserver::catatAksesDitolak(
            $request->route()?->getActionName() ?? 'unknown',
            null,
            'Peran ' . ($peran ?? 'null') . ' mencoba akses yang membutuhkan: ' . implode(',', $roles)
        );

        return $this->tolak($request, 'Anda tidak memiliki hak akses untuk tindakan ini.', 403);
    }

    private function tolak(Request $request, string $pesan, int $status): Response
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => false, 'pesan' => $pesan], $status);
        }

        if (function_exists('flash')) {
            flash($pesan)->error();
        }

        return redirect()->back()->setStatusCode(302);
    }
}
