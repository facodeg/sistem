<?php

namespace App\Models\Component;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Provinsi extends Model
{
    use HasFactory;
    protected $table = 'm_provinsi';
    // public $timestamps = false;
    protected $primaryKey = 'id';
    protected $fillable = [
        'name',
        'locationid',
        'status'
    ];
}
