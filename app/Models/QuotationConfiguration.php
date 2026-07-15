<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuotationConfiguration extends Model
{
    use HasFactory;

    protected $table = 'quotation_configurations';

    protected $fillable = [
        'order_id',
        'switches_6a',
        'switches_16a',
        'switch_2way',
        'switches_heavy',
        'switches_curtain',
        'switch_dimmer_2',
        'socket_6a',
        'socket_16a',
        'fan_reg',
        'door_bell',
        'scene_ctrl',
        'panel_color',
        'frame_color',
        'door_lock',
        'room',
        'location_in_room',
        'custom_icon',
        'technology',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
