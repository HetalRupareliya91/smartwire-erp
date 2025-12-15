<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

    class Sales_Labour_Items extends Model
{
    use HasFactory;

    protected $table = 'sales_labour_items';
    protected $fillable = [
        'order_id',
        'user_id',
        'labour_item_id',
        'qty',
        'price',
        'created_at',
        'updated_at',
    ];
}
