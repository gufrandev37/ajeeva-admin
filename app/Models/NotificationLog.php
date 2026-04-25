<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    protected $fillable = [
        'notification_id',
        'sent',
        'delivered',
        'opened',
        'clicked',
        'platform'
    ];
}