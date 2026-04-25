<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $table = 'banners';

    protected $fillable = [
        'type',
        'theme',
        'title',
        'description',
        'web_image',
        'mobile_image',
        'url',
        'status',
        'open_delay',
        'close_delay'
    ];

    // =========================
    // CASTS (IMPORTANT)
    // =========================
    protected $casts = [
        'status' => 'boolean',
        'open_delay' => 'integer',
        'close_delay' => 'integer',
    ];

    // =========================
    // ACCESSORS (AUTO IMAGE URL)
    // =========================
    public function getWebImageUrlAttribute()
    {
        return $this->web_image 
            ? asset('storage/' . $this->web_image) 
            : asset('images/default.png');
    }

    public function getMobileImageUrlAttribute()
    {
        return $this->mobile_image 
            ? asset('storage/' . $this->mobile_image) 
            : asset('images/default.png');
    }

    // =========================
    // SCOPES (CLEAN QUERY)
    // =========================
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }
}