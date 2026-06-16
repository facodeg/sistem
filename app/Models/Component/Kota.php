<?php

namespace App\Models\Component;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kota extends Model
{
    use HasFactory;
    protected $table = 'm_kota';
    // public $timestamps = false;
    protected $primaryKey = 'id';
    protected $fillable = [
        'name',
        'idprovinsi',
    ];
}
