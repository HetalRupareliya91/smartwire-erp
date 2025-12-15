<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surge extends Model
{
    protected $fillable = [
        'surge_name',
        'created_by',
        'isDeleted'
    ];
}

