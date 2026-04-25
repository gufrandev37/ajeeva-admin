<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_id',
        'user_id',
        'order_id',
        'subtotal',
        'tax',
        'total_amount',
        'payment_method',
        'status',
        'invoice_date'
    ];

    protected $casts = [
        'invoice_date' => 'datetime',
        'subtotal' => 'float',
        'tax' => 'float',
        'total_amount' => 'float',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    // ₹368.00
    public function getFormattedTotalAttribute()
    {
        return '₹' . number_format($this->total_amount ?? 0, 2);
    }

    // 26 Mar 2026
    public function getFormattedDateAttribute()
    {
        return $this->invoice_date
            ? $this->invoice_date->format('d M Y')
            : '-';
    }

    // STATUS BADGE COLOR (optional but useful)
    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'paid' => 'green',
            'pending' => 'yellow',
            'failed' => 'red',
            'refunded' => 'blue',
            default => 'gray'
        };
    }

    /*
    |--------------------------------------------------------------------------
    | BOOT (AUTO INVOICE ID)
    |--------------------------------------------------------------------------
    */

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($invoice) {
            if (!$invoice->invoice_id) {
                $invoice->invoice_id = self::generateInvoiceId();
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER
    |--------------------------------------------------------------------------
    */

    public static function generateInvoiceId()
    {
        return 'INV-' . date('Ymd') . '-' . rand(1000, 9999);
    }
}