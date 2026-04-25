<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotificationLog;

class NotificationAnalyticsController extends Controller
{
    public function index()
    {
        // TOTALS
        $totalSent = NotificationLog::sum('sent');
        $delivered = NotificationLog::sum('delivered');
        $opened = NotificationLog::sum('opened');
        $clicked = NotificationLog::sum('clicked');

        // RATES
        $deliveryRate = $totalSent ? ($delivered / $totalSent) * 100 : 0;
        $openRate = $delivered ? ($opened / $delivered) * 100 : 0;
        $clickRate = $opened ? ($clicked / $opened) * 100 : 0;

        // PLATFORM DATA
        $platformStats = NotificationLog::select('platform')
            ->selectRaw('SUM(sent) as total')
            ->selectRaw('SUM(delivered) as delivered')
            ->selectRaw('SUM(opened) as opened')
            ->selectRaw('SUM(clicked) as clicked')
            ->groupBy('platform')
            ->get();

        return view('admin.dashboard.notifications.analytics', compact(
            'totalSent',
            'deliveryRate',
            'openRate',
            'clickRate',
            'platformStats'
        ));
    }
}
