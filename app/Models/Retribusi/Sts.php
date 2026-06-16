<?php

namespace App\Models\Retribusi;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sts extends Model
{
    use HasFactory;

    protected $table = 't_sts';

    protected $fillable = [
        'nomor_sts',
        'skrd_type',
        'skrd_id',
        'tanggal_terbit',
        'total_rupiah',
        'nomor_rekening_kas',
        'bank_kas',
        'kode_rekening_pad',
        'file_pdf_path',
        'catatan',
        'created_by',
    ];

    protected $casts = [
        'tanggal_terbit' => 'date',
        'total_rupiah' => 'integer',
    ];

    public function skrd()
    {
        return $this->morphTo('skrd', 'skrd_type', 'skrd_id');
    }

    public function penerbit()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
