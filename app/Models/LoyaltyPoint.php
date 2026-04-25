<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyPoint extends Model
{
    protected $fillable = [
        'customer_id',
        'points',
        'wallet_balance',
        'last_activity_at'
    ];

    protected $casts = [
        'wallet_balance' => 'float',
        'last_activity_at' => 'datetime'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /*
    |--------------------------------------------------------------------------
    | BUSINESS LOGIC (CORE SYSTEM)
    |--------------------------------------------------------------------------
    */

    // 🔥 Add points + wallet
    public function addPoints($amount)
    {
        $points = floor($amount / 100);

        $this->points += $points;
        $this->wallet_balance += ($points * 1); // ₹1 per point
        $this->last_activity_at = now();

        $this->save();
    }

    // 🔥 Deduct wallet (future use)
    public function deductWallet($amount)
    {
        if ($this->wallet_balance >= $amount) {
            $this->wallet_balance -= $amount;
            $this->save();
        }
    }
}