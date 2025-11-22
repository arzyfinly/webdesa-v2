<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class APBdesa extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'apbdes_items';

    public function category()
    {
        return $this->belongsTo(APBdesaKategori::class);
    }

      public function periods()
    {
        return $this->belongsTo(Period::class, 'period_id'); // Relasi 'belongsTo', menghubungkan dengan period_id
    }
}
