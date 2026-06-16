<?php

namespace App\Models\Data;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataSosial extends Model
{
    use HasFactory;
    protected $table = 'm_datasosials';
    protected $fillable = [
        'npwp',
        'nik',
        'nama',
        'tmpt_lahir',
        'tgl_lahir',
        'kelamin',
        'alamat',
        'email',
        'phone',
    ];
}
