<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PowerConnector extends Model
{
    protected $fillable = [
        'power_connector_name',
        'created_by',
        'isDeleted'
    ];
}
