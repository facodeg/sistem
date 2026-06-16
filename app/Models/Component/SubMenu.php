<?php

namespace App\Models\Component;

use App\Models\Component\Menu;
use App\Models\Component\Role;
use App\Models\Data\DataUnit;
use App\Models\Component\ListMenu;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SubMenu extends Model
{
    use HasFactory;

    protected $table = 'n_submenus';
    protected $fillable = [
        'menu_id',
        'list_id',
        'unit_id',
        'role_id',
        'status',
        'urut'
    ];


    public function units(){
        return $this->belongsTo(DataUnit::class,'unit_id');
    }
    public function roles(){
        return $this->belongsTo(Role::class,'role_id');
    }
    public function menu(){
        return $this->belongsTo(Menu::class,'menu_id');
    }
    public function listmenu(){
        return $this->belongsTo(ListMenu::class,'list_id');
    }
}
