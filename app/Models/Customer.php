<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'state',
        'city',
        'pincode',
        'tier',
        'status',
        'last_order_at'
    ];

    protected $casts = [
        'status' => 'boolean',
        'last_order_at' => 'datetime'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function loyalty()
    {
        return $this->hasOne(LoyaltyPoint::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS (FOR UI CLEAN CODE)
    |--------------------------------------------------------------------------
    */

    // ✅ Formatted Customer ID (CUST-0001)
    public function getCustomerCodeAttribute()
    {
        return 'CUST-' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }

    // ✅ Status Badge
    public function getStatusBadgeAttribute()
    {
        return $this->status
            ? 'bg-green-100 text-green-700'
            : 'bg-red-100 text-red-700';
    }

    // ✅ Tier Badge
    public function getTierBadgeAttribute()
    {
        return match ($this->tier) {
            'Platinum' => 'bg-purple-100 text-purple-700',
            'Gold'     => 'bg-yellow-100 text-yellow-700',
            default    => 'bg-gray-100 text-gray-700',
        };
    }

    // ✅ Initial Letter Avatar (for your UI circle)
    public function getInitialAttribute()
    {
        return strtoupper(substr($this->name, 0, 1));
    }

    /*
    |--------------------------------------------------------------------------
    | BUSINESS LOGIC
    |--------------------------------------------------------------------------
    */

    // 🔥 Auto Tier Upgrade
    public function updateTier()
    {
        $totalSpent = $this->orders()->sum('total_amount');

        if ($totalSpent >= 200000) {
            $this->tier = 'Platinum';
        } elseif ($totalSpent >= 50000) {
            $this->tier = 'Gold';
        } else {
            $this->tier = 'Silver';
        }

        $this->save();
    }

    // 🔥 Update Last Activity
    public function updateLastActivity()
    {
        $this->last_order_at = now();
        $this->save();
    }
}