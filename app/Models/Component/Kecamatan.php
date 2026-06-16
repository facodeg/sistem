<?php

namespace App\Models\Component;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kecamatan extends Model
{
    use HasFactory;
    protected $table = 'm_kecamatan';
    // public $timestamps = false;
    protected $primaryKey = 'id';
    protected $fillable = [
        'name',
        'idkota',
    ];
}
