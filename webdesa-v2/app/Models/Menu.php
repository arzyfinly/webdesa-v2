<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'menus';

    protected $fillable = [
        'title', 'route', 'url', 'icon', 'parent_id', 'visibility',
        'role_name', 'permission_name', 'order'
    ];

    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id')->with('children')->orderBy('order');
    }
}
