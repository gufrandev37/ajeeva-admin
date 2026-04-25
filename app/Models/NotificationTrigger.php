<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationTrigger extends Model
{
    protected $table = 'notification_triggers';

    protected $fillable = [
        'name',
        'type',
        'status',
        'last_used'
    ];
}