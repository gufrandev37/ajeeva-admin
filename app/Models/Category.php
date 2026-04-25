<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Collection;
use App\Models\Product;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [

        'category_id',
        'collection_id',
        'name',
        'thumbnail',
        'banner',

        'meta_title',
        'meta_keywords',
        'meta_description',

        'display_order',
        'layout',

        'is_visible',
        'is_pinned',

        'status'
    ];

    public function collection()
    {
        return $this->belongsTo(Collection::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}