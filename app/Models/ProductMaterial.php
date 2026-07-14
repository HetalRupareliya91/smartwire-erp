<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductMaterial extends Model
{
    use HasFactory;
    protected $table = 'product_materials';
    protected $fillable = [
        'name',
        'branch_id',
        'isDeleted'
    ];
}
