<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'title','message','platform','type','scheduled_at',
        'jewellery_type','purity','weight_range','price_change',
        'collection_id','customers','status'
    ];

    public function logs()
    {
        return $this->hasMany(NotificationLog::class);
    }
}