<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Connectivity extends Model
{
    protected $table = 'connectivities';
    protected $fillable = [
        'connectivity_name',
        'created_by',
        'isDeleted'
    ];
}

