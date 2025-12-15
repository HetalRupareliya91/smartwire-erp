<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Temparature extends Model
{
    protected $table = 'temparatures';
    
    protected $fillable = [
        'temparature_name',
        'created_by',
        'isDeleted'
    ];
}

