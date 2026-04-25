<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NotificationTrigger;

class NotificationTriggerController extends Controller
{
    public function index(Request $request)
    {
        $query = NotificationTrigger::query();

        if ($request->type && $request->type != 'all') {
            $query->where('type', $request->type);
        }

        $triggers = $query->latest()->get();

        return view('admin.dashboard.notifications.trigger', compact('triggers'));
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'type' => 'required'
    ]);

    NotificationTrigger::updateOrCreate(
        ['id' => $request->id],
        [
            'name' => $request->name,
            'type' => $request->type,
            'status' => $request->status ? $request->status : 'disabled', // ✅ FIXED
            'last_used' => now()
        ]
    );

    return back()->with('success', 'Saved successfully');
}

  public function toggle($id)
{
    $trigger = NotificationTrigger::findOrFail($id);

    // Normalize current value (avoid null / int issues)
    $currentStatus = $trigger->status === 'active' ? 'active' : 'disabled';

    // Toggle
    $newStatus = $currentStatus === 'active' ? 'disabled' : 'active';

    $trigger->update([
        'status' => $newStatus
    ]);

    return response()->json([
        'status' => $newStatus
    ]);
}

    public function destroy($id)
    {
        NotificationTrigger::findOrFail($id)->delete();

        return back()->with('success', 'Deleted successfully');
    }
}