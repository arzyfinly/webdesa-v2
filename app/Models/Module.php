<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $table = 'modules';
    protected $fillable = ['module_type_id', 'title', 'content', 'image','date','time','slug','random'];

    public function type()
    {
        return $this->belongsTo(ModuleType::class, 'module_type_id');
    }

    public function positions() {
        return $this->hasMany(ModulePosition::class);
    }

}
