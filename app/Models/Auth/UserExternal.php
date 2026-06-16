<?php

namespace App\Models\Auth;

use Laravel\Sanctum\HasApiTokens;
use App\Models\Component\PemohonDokumen;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class UserExternal extends Authenticatable implements JWTSubject
{
    use HasApiTokens ,HasFactory, Notifiable;

    protected $table = 'm_users_external';
    protected $fillable = [
        'nama',
        'email',
        'google_id',
        'telepon',
        'username',
        'password',
        'foto',
        'avatar_url',
        'ipaddress',
        'device',
        'api_token',
        'mobile_token',
        'status',
        'profile_lengkap',
        'identitas_tipe',
        'identitas_nomor',
        'alamat',
        'jenis_pemohon',
        'nama_badan',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'profile_lengkap' => 'boolean',
    ];

    public function dokumen()
    {
        return $this->hasMany(PemohonDokumen::class, 'pemohon_user_id');
    }


    public function getJWTIdentifier() {
        return $this->getKey();
    }

    public function getJWTCustomClaims() {
        return [];
    }
}
