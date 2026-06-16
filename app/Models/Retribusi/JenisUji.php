<?php

namespace App\Models\Retribusi;

use App\Models\Data\DataUnit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JenisUji extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'm_jenis_uji';

    protected $fillable = [
        'kode_uji',
        'nama_uji',
        'kategori',
        'metode_standar',
        'satuan',
        'tarif_satuan',
        'deskripsi',
        'unit_id',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tarif_satuan' => 'integer',
        'is_active' => 'boolean',
    ];

    public function unit()
    {
        return $this->belongsTo(DataUnit::class, 'unit_id');
    }

    public function items()
    {
        return $this->hasMany(PermohonanUjiItem::class, 'jenis_uji_id');
    }
}
