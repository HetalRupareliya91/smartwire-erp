<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Amp extends Model
{
    protected $table = 'amps';
    protected $fillable = [
        'amp_name',
        'created_by',
        'isDeleted'
    ];
}

