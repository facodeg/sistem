<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Registry modul Sistem Retribusi.
 * - Baca definisi dari config/retribusi_modules.php
 * - Baca/tulis status aktif ke tabel m_module_status
 * - Hitung dependency graph
 */
class ModuleRegistry
{
    private const CACHE_KEY = 'retribusi_module_status';
    private const CACHE_TTL = 300; // 5 menit

    /**
     * Semua modul dengan status aktif/nonaktif.
     * @return array<string, array>
     */
    public static function all(): array
    {
        $definitions = config('retribusi_modules.modules', []);
        $statusMap = self::statusMap();

        $result = [];
        foreach ($definitions as $slug => $def) {
            $isActive = $statusMap[$slug] ?? true;
            // Required modules selalu aktif
            if (!empty($def['required'])) $isActive = true;

            $result[$slug] = array_merge($def, [
                'slug' => $slug,
                'is_active' => $isActive,
            ]);
        }
        return $result;
    }

    public static function get(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }

    public static function isActive(string $slug): bool
    {
        $mod = self::get($slug);
        return $mod['is_active'] ?? false;
    }

    /**
     * Cek apakah route tertentu boleh diakses berdasarkan status modul.
     */
    public static function isRouteAllowed(?string $routeName): bool
    {
        if (!$routeName) return true;
        foreach (self::all() as $mod) {
            foreach ($mod['route_prefixes'] ?? [] as $prefix) {
                if (str_starts_with($routeName, $prefix)) {
                    return $mod['is_active'];
                }
            }
        }
        return true; // route bukan milik modul apapun → default allow
    }

    /**
     * Cek apakah route listmenu boleh tampil di sidebar.
     */
    public static function isSubmenuVisible(?string $routeName): bool
    {
        return self::isRouteAllowed($routeName);
    }

    /**
     * Toggle aktif/nonaktif.
     * @throws \RuntimeException kalau required atau ada dependent aktif yang tidak dinonaktifkan juga
     */
    public static function setActive(string $slug, bool $active, ?int $userId = null): void
    {
        $mod = self::get($slug);
        if (!$mod) throw new \RuntimeException("Modul {$slug} tidak ditemukan.");

        if (!empty($mod['required']) && !$active) {
            throw new \RuntimeException("Modul {$mod['name']} bersifat wajib dan tidak dapat dinonaktifkan.");
        }

        // Kalau menonaktifkan: pastikan tidak ada dependent aktif
        if (!$active) {
            $dependents = self::dependents($slug);
            $dependentAktif = array_filter($dependents, fn($d) => $d['is_active']);
            if (!empty($dependentAktif)) {
                $names = implode(', ', array_map(fn($d) => $d['name'], $dependentAktif));
                throw new \RuntimeException("Tidak bisa menonaktifkan modul ini karena masih dibutuhkan: {$names}. Nonaktifkan modul tersebut terlebih dahulu.");
            }
        }

        // Kalau mengaktifkan: pastikan semua dependency aktif
        if ($active) {
            foreach ($mod['dependencies'] ?? [] as $dep) {
                if (!self::isActive($dep)) {
                    $depName = self::get($dep)['name'] ?? $dep;
                    throw new \RuntimeException("Modul ini memerlukan modul '{$depName}' yang saat ini nonaktif. Aktifkan terlebih dahulu.");
                }
            }
        }

        DB::table('m_module_status')->updateOrInsert(
            ['slug' => $slug],
            ['is_active' => $active, 'updated_by' => $userId, 'updated_at' => now()]
        );

        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Daftar modul yang depend on $slug.
     * @return array<string, array>
     */
    public static function dependents(string $slug): array
    {
        $out = [];
        foreach (self::all() as $s => $mod) {
            if (in_array($slug, $mod['dependencies'] ?? [])) {
                $out[$s] = $mod;
            }
        }
        return $out;
    }

    /**
     * Agregat statistik per modul (jumlah row untuk tabel terkait).
     * @return array<string, int>
     */
    public static function tableStats(array $tables): array
    {
        $stats = [];
        foreach ($tables as $t) {
            try {
                $stats[$t] = DB::table($t)->count();
            } catch (\Throwable $e) {
                $stats[$t] = null;
            }
        }
        return $stats;
    }

    /**
     * Status map dari DB, cached.
     * @return array<string, bool>
     */
    private static function statusMap(): array
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            try {
                return DB::table('m_module_status')
                    ->pluck('is_active', 'slug')
                    ->map(fn($v) => (bool) $v)
                    ->toArray();
            } catch (\Throwable $e) {
                return [];
            }
        });
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
