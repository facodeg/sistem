<?php

namespace App\Models\Data;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataOrganisasi extends Model
{
    use HasFactory;
    protected $table = 'm_organisasi';
    protected $fillable = [
        'nik',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'provinsi',
        'kota',
        'kecamatan',
        'kelurahan',
        'rt',
        'rw',
        'nama_organisasi',
        'bidang_organisasi',
        'jabatan_organisasi',
        'alamat_organisasi',
        'email',
        'phone',
        'user_id',
    ];
}
