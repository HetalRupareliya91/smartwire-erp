<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lense extends Model
{
    protected $table = 'lenses';
    protected $fillable = [
        'lense_name',
        'created_by',
        'isDeleted'
    ];
}

