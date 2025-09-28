<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $fillable = ['upload_id','entity_type','entity_id','path','variants','is_primary'];
    protected $casts = ['variants' => 'array', 'is_primary' => 'boolean'];
}
