<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';
    protected $fillable = [
        'order_number',
        'shipping',
        'user_id',
        'discount',
        'discount_amount',
        'tax_id',
        'gst_option',
        'branch_id',
        'created_by',
        'total_amount',
        'remaining_amount',
        'payment_status',
        'delivery_status',
        'payment_method',
        'order_invoice',
        'quotation_status',
        'approved_status',
        'sale_profit',
        'remarks',
        'isDeleted',
        'sale_type',
        'quotation_number',
        'quotation_source',
        'configurator_type',
        'is_home_quotation',
        'configuration_json',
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
        'conf_door_lock',
        'conf_room',
        'conf_location_in_room',
        'conf_custom_icon',
        'conf_technology',
        'created_at',
        'updated_at',
    ];  
public function getTotalPaid()
{
    return PaymentStore::where('order_id', $this->id)
        ->where('isDeleted', 0)
        ->sum('payment_amount');
}

    public function order_items()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'id');
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'id');
    }
    public function payments()
    {
        return $this->hasMany(PaymentStore::class, 'order_id', 'id');
    }
    
    public function labour_items()
    {
        return $this->hasMany(Sales_Labour_Items::class, 'order_id', 'id');
    }
    
    public function quotationConfiguration()
    {
        return $this->hasOne(QuotationConfiguration::class, 'order_id', 'id');
    }
    
    /**
     * Get all deliveries for this order.
     */
    public function deliveries()
    {
        return $this->hasMany(Delivery::class, 'order_id');
    }
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->created_at) {
                $model->created_at = Carbon::now('Asia/Kolkata');
            }
            if (!$model->updated_at) {
                $model->updated_at = Carbon::now('Asia/Kolkata');
            }
        });

        static::updating(function ($model) {
            $model->updated_at = Carbon::now('Asia/Kolkata');
        });
    }
}
