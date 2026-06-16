<?php

namespace App\Models\Data;

use App\Models\Data\DataStruktur;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DataUnit extends Model
{
    use HasFactory;

    protected $table = 'm_units';
    protected $fillable = [
        'code',
        'name',
        'urutan',
        'struktur_id',
    ];

    public function struktur(){
        return $this->belongsTo(DataStruktur::class,'struktur_id');
    }
}
