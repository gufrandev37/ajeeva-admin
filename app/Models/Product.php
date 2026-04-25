<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', // optional (only if you're using custom ID)
        'name',
        'sku',
        'collection_id',
        'category_id',
        'thumbnail',
        'metal',
        'purity',
        'stones',
        'size',
        'weight',
        'price',
        'stock',   // ✅ REQUIRED for inventory
        'status'
    ];

    /*
    |--------------------------------------------------------------------------
    | Casting (IMPORTANT)
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'weight' => 'float',
        'price'  => 'float',
        'stock'  => 'integer',
        'status' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function collection()
    {
        return $this->belongsTo(Collection::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors (SMART LOGIC)
    |--------------------------------------------------------------------------
    */

    // ✅ Stock Status (auto)
    public function getStockStatusAttribute()
    {
        if ($this->stock == 0) {
            return 'out_stock';
        } elseif ($this->stock <= 2) {
            return 'low_stock';
        } else {
            return 'in_stock';
        }
    }

    // ✅ Stock Badge Class (UI)
    public function getStockBadgeAttribute()
    {
        return match ($this->stock_status) {
            'out_stock' => 'bg-red-100 text-red-700',
            'low_stock' => 'bg-yellow-100 text-yellow-700',
            default     => 'bg-green-100 text-green-700',
        };
    }

    // ✅ Final Price (if weight-based pricing used later)
    public function getFinalPriceAttribute()
    {
        return $this->price * $this->weight;
    }

    // ✅ Thumbnail URL safe fallback
    public function getThumbnailUrlAttribute()
    {
        return $this->thumbnail
            ? asset('storage/' . $this->thumbnail)
            : 'https://via.placeholder.com/100';
    }
}