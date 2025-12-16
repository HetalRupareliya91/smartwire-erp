<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MessageTemplate extends Model
{
    use HasFactory;

     protected $table = 'message_templates';

    protected $fillable = [
        'template_type',
        'title',
        'message_body',
        'is_active',
        'created_by',
        'is_deleted',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'is_deleted' => 'boolean',
    ];

    /**
     * Scope for active templates
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where('is_deleted', false);
    }

    /**
     * Scope for template type (order / quotation / delivery)
     */
    public function scopeType($query, $type)
    {
        return $query->where('template_type', $type);
    }

    /**
     * Creator (Admin / Sub-admin)
     * Adjust model name if needed
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
