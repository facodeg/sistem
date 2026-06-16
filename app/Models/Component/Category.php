<?php

namespace App\Models\Component;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;
    protected $table = 'tb_category';
    protected $fillable = [
        'name',
        'deskripsi',
    ];

}
