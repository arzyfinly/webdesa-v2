<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MiddlewarePermission extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'middleware_permissions';
}
