<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voltage extends Model
{
    protected $table = 'voltages';
    protected $fillable = [
        'voltage_name',
        'created_by',
        'isDeleted'
    ];
}

