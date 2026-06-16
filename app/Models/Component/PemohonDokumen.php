<?php

namespace App\Models\Component;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Auth\UserExternal;
class PemohonDokumen extends Model
{
    use HasFactory;

    protected $table = 't_pemohon_dokumen';

    protected $fillable = [
        'pemohon_user_id', 'jenis_dokumen', 'nama_dokumen',
        'file_path', 'file_ext', 'file_size',
        'status', 'catatan_verifikasi',
        'diverifikasi_oleh', 'diverifikasi_pada',
    ];

    protected $casts = [
        'diverifikasi_pada' => 'datetime',
    ];

    public function pemohon()
    {
        return $this->belongsTo(UserExternal::class, 'pemohon_user_id');
    }
}
