<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Watt extends Model
{
    protected $fillable = [
        'wattname',
        'created_by',
        'isDeleted'
    ];
}
