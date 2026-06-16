<?php

namespace App\Models\Data;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataStruktur extends Model
{
    use HasFactory;

    protected $table = 'm_strukturs';
    protected $fillable = [
        'code',
        'name',
    ];
}
