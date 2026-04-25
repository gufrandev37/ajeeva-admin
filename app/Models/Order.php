<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_id',
        'order_number',
        'total_amount',
        'order_status',
        'delivery_type',
        'payment_method',
        'payment_status'

    ];

    protected $casts = [
        'total_amount' => 'float',
    
    'created_at' => 'datetime',
    'updated_at' => 'datetime',

    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS (FOR YOUR UI)
    |--------------------------------------------------------------------------
    */

    // Order Badge Color
    public function getOrderStatusBadgeAttribute()
    {
        return match ($this->order_status) {
            'pending'   => 'bg-yellow-100 text-yellow-700',
            'shipped'   => 'bg-blue-100 text-blue-700',
            'delivered' => 'bg-green-100 text-green-700',
            'cancelled' => 'bg-red-100 text-red-700',
            default     => 'bg-gray-100 text-gray-700',
        };
    }

    // Payment Badge
    public function getPaymentStatusBadgeAttribute()
    {
        return match ($this->payment_status) {
            'paid'    => 'bg-green-100 text-green-700',
            'pending' => 'bg-yellow-100 text-yellow-700',
            default   => 'bg-gray-100 text-gray-700',
        };
    }

    // Delivery Label
    public function getDeliveryLabelAttribute()
    {
        return strtoupper($this->delivery_type);
    }
}