<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BodyColor extends Model
{
    protected $fillable = [
        'color_name',
        'created_by',
        'isDeleted'
    ];
}

