<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shape extends Model
{
    protected $fillable = [
        'shape_name',
        'created_by',
        'isDeleted'
    ];
}

