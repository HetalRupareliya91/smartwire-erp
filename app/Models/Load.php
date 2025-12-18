<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Load extends Model
{
    protected $table = 'loads';
    protected $fillable = [
        'load_name',
        'created_by',
        'isDeleted'
    ];
}

