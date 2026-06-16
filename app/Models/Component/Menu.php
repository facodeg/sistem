<?php

namespace App\Models\Component;

use App\Models\Data\DataUnit;
use App\Models\Data\SubMenu;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'n_menus';
    protected $fillable = [
        'name',
        'route',
        'status',
        'urut',
        'icons',
        'unit_id'
    ];

    public function submenu(){
        return $this->belongsTo(SubMenu::class,'menu_id');
    }

    public function units(){
        return $this->belongsTo(DataUnit::class,'unit_id');
    }
}
