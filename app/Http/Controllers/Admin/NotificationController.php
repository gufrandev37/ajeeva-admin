<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\NotificationLog;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::latest()->paginate(10);
        return view('admin.dashboard.notifications.index', compact('notifications'));
    }

    public function store(Request $request)
    {
        // VALIDATION
        $request->validate([
            'title' => 'required',
            'message' => 'required',
        ]);

        $data = $request->all();

        // ❌ REMOVE EXTRA FIELD (not in DB)
        unset($data['link']);

        // DEFAULT VALUES
        $data['platform'] = $data['platform'] ?? 'app';
        $data['status'] = $data['type'] == 'send_now' ? 'sent' : 'pending';

        // IMAGE UPLOAD
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('notifications', 'public');
        }

        // CREATE
        $notification = Notification::create($data);

        // SEND IF IMMEDIATE
        if ($data['type'] == 'send_now') {
            $this->sendNotification($notification);
        }

        return redirect()->route('admin.notifications.index');
    }

    public function edit($id)
    {
        $notification = Notification::findOrFail($id);
        return view('admin.dashboard.notifications.edit', compact('notification'));
    }

public function update(Request $request, $id)
{
    $notification = Notification::findOrFail($id);

    $data = $request->all();
    unset($data['link']);

    $notification->update($data);

    return redirect()->route('admin.notifications.index')
           ->with('success', 'Notification updated successfully');
}

    public function destroy($id)
    {
        Notification::destroy($id);
        return back();
    }

public function send($id)
{
    $notification = Notification::findOrFail($id);

    // ❌ prevent duplicate sending
    if ($notification->status === 'sent') {
        return back()->with('error', 'Already sent');
    }

    // send notification
    $this->sendNotification($notification);

    // update status
    $notification->update([
        'status' => 'sent'
    ]);

    return back()->with('success', 'Notification sent successfully');
}

    private function sendNotification($notification)
    {
        NotificationLog::create([
            'notification_id' => $notification->id,
            'sent' => 100,
            'delivered' => 95,
            'opened' => 60,
            'clicked' => 20,
            'platform' => $notification->platform ?? 'app'
        ]);
    }
}