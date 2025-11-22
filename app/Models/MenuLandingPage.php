<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuLandingPage extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'menu_landing_pages';

    public function modulePositions() {
        return $this->hasMany(ModulePosition::class);
    }
    public function children()
    {
        return $this->hasMany(MenuLandingPage::class, 'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(MenuLandingPage::class, 'parent_id');
    }
}
