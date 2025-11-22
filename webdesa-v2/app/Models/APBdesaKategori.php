<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class APBdesaKategori extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'apbdesa_categories';

    public function items()
    {
        return $this->hasMany(APBdesa::class, 'category_id');
    }
}
