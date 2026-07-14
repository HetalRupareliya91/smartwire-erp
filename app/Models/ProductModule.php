<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductModule extends Model
{
    use HasFactory;
    protected $table = 'product_modules';

    protected $fillable = [
        'material_id',
        'branch_id',
        'name',
        'type',
        'isDeleted',
    ];

    protected $casts = [
        'name' => 'array',
    ];

    // Relationship to ProductMaterial
    public function material()
    {
        return $this->belongsTo(ProductMaterial::class, 'material_id');
    }
}
