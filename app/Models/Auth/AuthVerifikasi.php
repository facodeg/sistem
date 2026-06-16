<?php

namespace App\Models\Auth;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuthVerifikasi extends Model
{
    use HasFactory;
    protected $table = 'r_verifikasi_temp';

    protected $fillable = [
        'id',
        'waktu',
        'ipaddress',
        'passcode',
        'token',
        'email'
    ];
}
