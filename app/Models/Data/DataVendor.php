<?php

namespace App\Models\Data;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataVendor extends Model
{
    use HasFactory;
    protected $table = 'tb_vendors';
    protected $fillable = [
        'name',
        'deskripsi',
        'alamat',
        'pic',
        'contact',
    ];

}
