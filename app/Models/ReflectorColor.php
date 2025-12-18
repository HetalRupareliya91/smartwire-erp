<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReflectorColor extends Model
{
    protected $table = 'reflector_colors';
    protected $fillable = [
        'reflector_color_name',
        'created_by',
        'isDeleted'
    ];
}

