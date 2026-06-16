<?php

namespace App\Models\Retribusi;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotaDinasTransfer extends Model
{
    use HasFactory;

    protected $table = 't_nota_dinas_transfer';

    protected $fillable = [
        'nomor_nota', 'skrd_type', 'skrd_id',
        'tanggal_terbit', 'jumlah_transfer',
        'rekening_tujuan', 'bank_tujuan', 'atas_nama',
        'perihal', 'catatan',
        'status', 'dibuat_oleh_user_id',
        'disetujui_oleh_user_id', 'disetujui_pada', 'catatan_persetujuan',
        'file_pdf_path',
    ];

    protected $casts = [
        'tanggal_terbit' => 'date',
        'disetujui_pada' => 'datetime',
        'jumlah_transfer' => 'integer',
    ];

    public function skrd()
    {
        return $this->morphTo('skrd', 'skrd_type', 'skrd_id');
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_user_id');
    }

    public function penyetuju()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh_user_id');
    }
}
