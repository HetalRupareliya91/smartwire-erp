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

    public function labourItem()
    {
        return $this->belongsTo(LabourItem::class, 'labour_item_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function scopeForOrder($query, $orderId)
    {
        return $query->where('order_id', $orderId);
    }
}
