<?php

namespace App\Models\Component;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelurahan extends Model
{
    use HasFactory;
    protected $table = 'm_kelurahan';
    // public $timestamps = false;
    protected $primaryKey = 'id';
    protected $fillable = [
        'name',
        'idkecamatan',
    ];
}
