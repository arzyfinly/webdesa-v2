<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Period extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'periods';
    public function items()
    {
        return $this->hasMany(APBdesa::class);
    }
    
}
