<?php

namespace App\Models\Retribusi;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tbp extends Model
{
    use HasFactory;

    protected $table = 't_tbp';

    protected $fillable = [
        'nomor_tbp',
        'pembayaran_type',
        'pembayaran_id',
        'tanggal_terbit',
        'jumlah_bayar',
        'diterbitkan_oleh',
        'file_pdf_path',
        'catatan',
    ];

    protected $casts = [
        'tanggal_terbit' => 'datetime',
        'jumlah_bayar' => 'integer',
    ];

    public function pembayaran()
    {
        return $this->morphTo('pembayaran', 'pembayaran_type', 'pembayaran_id');
    }

    public function penerbit()
    {
        return $this->belongsTo(User::class, 'diterbitkan_oleh');
    }
}
