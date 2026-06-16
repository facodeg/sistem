<?php

namespace Tests\Feature;

use App\Http\Middleware\RoleMiddleware;
use App\Models\Auth\User;
use App\Models\Component\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\Concerns\SkipsOnProductionDatabase;
use Tests\TestCase;

/**
 * Menguji otorisasi berbasis peran (Req 9).
 */
class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;
    use SkipsOnProductionDatabase;

    private function userDenganPeran(string $peran): User
    {
        $role = Role::firstOrCreate(['name' => $peran]);
        return User::create([
            'nama' => 'User ' . $peran,
            'username' => $peran . '_user',
            'email' => $peran . '@test.local',
            'password' => bcrypt('password'),
            'role_id' => $role->id,
            'auth' => 'Y', 'status' => 'Y',
        ]);
    }

    /** Jalankan middleware dengan user tertentu; kembalikan true bila lolos. */
    private function lolos(User $user, string $roleArg): bool
    {
        $this->actingAs($user);
        $mw = new RoleMiddleware();
        $diteruskan = false;

        $resp = $mw->handle(Request::create('/uji', 'POST'), function () use (&$diteruskan) {
            $diteruskan = true;
            return response('OK', 200);
        }, ...explode(',', $roleArg));

        return $diteruskan && $resp->getStatusCode() === 200;
    }

    /** @test */
    public function bendahara_diizinkan_aksi_bendahara(): void
    {
        $this->assertTrue($this->lolos($this->userDenganPeran('bendahara'), 'bendahara'));
    }

    /** @test */
    public function non_bendahara_ditolak_aksi_bendahara(): void
    {
        $this->assertFalse($this->lolos($this->userDenganPeran('front_office'), 'bendahara'));
    }

    /** @test */
    public function admin_selalu_diizinkan(): void
    {
        $this->assertTrue($this->lolos($this->userDenganPeran('admin'), 'bendahara'));
    }

    /** @test */
    public function verifikator_diizinkan_multi_peran(): void
    {
        $this->assertTrue($this->lolos($this->userDenganPeran('kepala_upt'), 'kepala_upt,ppk_skpd,pa'));
        $this->assertTrue($this->lolos($this->userDenganPeran('pa'), 'kepala_upt,ppk_skpd,pa'));
        $this->assertFalse($this->lolos($this->userDenganPeran('surveyor'), 'kepala_upt,ppk_skpd,pa'));
    }
}
