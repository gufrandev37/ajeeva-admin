<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Coupon extends Model
{
    protected $fillable = [
        'title',
        'code',
        'description',
        'discount_type',
        'discount_value',
        'max_discount',
        'min_order_value',
        'applicable_on',
        'total_usage_limit',
        'usage_per_user',
        'visibility',
        'first_purchase_only',
        'platform',
        'start_date',
        'expiry_date',
        'is_active'
    ];

    protected $casts = [
        'first_purchase_only' => 'boolean',
        'is_active' => 'boolean',
        'start_date' => 'datetime',
        'expiry_date' => 'datetime'
    ];

    // ✅ STATUS CHECK
    public function isValid()
    {
        return $this->is_active &&
            now()->between($this->start_date, $this->expiry_date);
    }

    // ✅ FORMAT DATE
    public function getStartDateFormattedAttribute()
    {
        return $this->start_date->format('d M Y, h:i A');
    }

    public function getExpiryDateFormattedAttribute()
    {
        return $this->expiry_date->format('d M Y, h:i A');
    }
}