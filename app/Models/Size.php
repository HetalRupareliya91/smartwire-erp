<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Size extends Model
{
    use HasFactory;

    protected $table = 'sizes';

    protected $fillable = [
        'size_name',
        'created_by',
        'isDeleted',
    ];

    protected $casts = [
        'isDeleted' => 'boolean',
    ];
}
