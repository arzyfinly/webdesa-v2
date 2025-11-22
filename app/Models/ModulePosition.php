<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModulePosition extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'module_positions';


    public function module() {
        return $this->belongsTo(Module::class);
    }

    public function menu_landing_page() {
        return $this->belongsTo(MenuLandingPage::class);
    }
}
