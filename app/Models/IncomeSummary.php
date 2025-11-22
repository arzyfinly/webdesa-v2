<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncomeSummary extends Model
{
    use HasFactory;
    protected $table = 'income_summaries';

    protected $fillable = ['category_id', 'period_id', 'total_collected'];

    public function category()
    {
        return $this->belongsTo(ApbdesCategory::class);
    }

    public function period()
    {
        return $this->belongsTo(Period::class);
    }
}
