<?php

namespace App\Models\Component;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListMenu extends Model
{
    use HasFactory;
    protected $table = 'n_listmenus';
    protected $fillable = [
        'name',
        'routes',
        'keterangan',
        'status',
    ];
}
