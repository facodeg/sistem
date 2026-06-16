<?php

namespace App\Models\Auth;

use App\Models\Role;
use App\Models\Unit;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class UserClient extends  Authenticatable implements JWTSubject
{
    use HasApiTokens ,HasFactory, Notifiable;

    protected $table = 'm_users_client';
    protected $fillable = [
        'nama',
        'email',
        'contact',
        'username',
        'password',
        'foto',
        'role_id',
        'unit_id',
        'auth',
        'status',
        'ipaddress',
        'device',
        'token',
        'uuid',
        'kordinat',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class,'role_id');
    }

    public function units()
    {
        return $this->belongsTo(Unit::class,'unit_id');
    }

    public function getJWTIdentifier() {
        return $this->getKey();
    }

    public function getJWTCustomClaims() {
        return [];
    }
}
