<?php

namespace App\Models\Data;

use App\Models\Data\DataUnit;
use App\Models\Data\DataSosial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DataPegawai extends Model
{
    use HasFactory;

    protected $table = 'm_datapegawais';
    protected $fillable = [
        'nip',
        'nama',
        'tmt_dinas',
        'golongan',
        'jabatan',
        'pendidikan',
        'perguruan',
        'thn_lulus',
        'profesi',
        'sts_kerja',
        'unit_id',
        'sosial_id',
        'user_id',
        'status',
        'foto',
    ];

    public function unit()
    {
        return $this->belongsTo(DataUnit::class,'unit_id','id');
    }

    public function sosial()
    {
        return $this->belongsTo(DataSosial::class,'sosial_id','id');
    }

}
