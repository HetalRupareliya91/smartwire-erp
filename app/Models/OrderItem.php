<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
class OrderItem extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_id',
        'user_id',
        'product_id',
        'category_id',
        'quantity',
        'delivered_quantity',
        'price',
        'discount',
        'discount_amount',
        'total_amount',
        'profit_amt',
        'branch_id',
        'created_by',
        'isDeleted',
        'conf_switches_6a',
        'conf_switches_16a',
        'conf_switch_2way',
        'conf_switches_heavy',
        'conf_switches_curtain',
        'conf_switch_dimmer_2',
        'conf_socket_6a',
        'conf_socket_16a',
        'conf_fan_reg',
        'conf_door_bell',
        'conf_scene_ctrl',
        'conf_panel_color',
        'conf_frame_color',
        'conf_icon_color',
        'conf_door_lock',
        'conf_room',
        'conf_location_in_room',
        'conf_custom_icon',
        'conf_technology',
        'conf_curtain_motor',
        'conf_curtain_type',
        'conf_curtain_capacity',
        'conf_curtain_track_type',
        'conf_track_size',
        'is_wifi',
        'wifi_price',
        'created_at',
        'updated_at',
    ];
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
    // public function product()
    // {
    //     return $this->belongsTo(Product::class);
    // }

    public function invoice()
    {
        return $this->belongsTo(Order::class, 'order_id'); // Assuming invoice means the order
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    /**
     * Get all deliveries for this order item.
     */
    public function deliveries()
    {
        return $this->hasMany(Delivery::class, 'order_item_id');
    }
     protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->created_at = Carbon::now('Asia/Kolkata');
            $model->updated_at = Carbon::now('Asia/Kolkata');
        });

        static::updating(function ($model) {
            $model->updated_at = Carbon::now('Asia/Kolkata');
        });
    }
}
