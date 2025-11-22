<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModuleType extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'module_types';

    public function moduleType()
{
    return $this->belongsTo(ModuleType::class);
}
}
