<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NotificationTemplate;
use Illuminate\Support\Facades\Storage;

class NotificationTemplateController extends Controller
{
    // =========================
    // INDEX (MAIN PAGE)
    // =========================
    public function index()
    {
        $templates = NotificationTemplate::latest()->get();

        return view('admin.dashboard.notifications.template', compact('templates'));
    }

    // =========================
    // STORE (CREATE FROM MODAL)
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'trigger'  => 'required|string|max:255',
            'platform' => 'required|in:web,app,both',
            'status'   => 'required|in:active,disabled',
            'message'  => 'required|string',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $data = $request->only([
            'name',
            'trigger',
            'platform',
            'status',
            'message'
        ]);

        // Image Upload
        // if ($request->hasFile('image')) {
        //     $data['image'] = $request->file('image')
        //         ->store('notifications', 'public');
        // }

        NotificationTemplate::create($data);

        return redirect()->back()->with('success', 'Template Created Successfully');
    }

    // =========================
    // UPDATE (EDIT FROM MODAL)
    // =========================
    public function update(Request $request, $id)
    {
        $template = NotificationTemplate::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'trigger'  => 'required|string|max:255',
            'platform' => 'required|in:web,app,both',
            'status'   => 'required|in:active,disabled',
            'message'  => 'required|string',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $data = $request->only([
            'name',
            'trigger',
            'platform',
            'status',
            'message'
        ]);

        // Image Update
        if ($request->hasFile('image')) {

            // Delete old image
            if ($template->image && Storage::disk('public')->exists($template->image)) {
                Storage::disk('public')->delete($template->image);
            }

            $data['image'] = $request->file('image')
                ->store('notifications', 'public');
        }

        $template->update($data);

        return redirect()->back()->with('success', 'Template Updated Successfully');
    }

    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        $template = NotificationTemplate::findOrFail($id);

        // Delete image
        if ($template->image && Storage::disk('public')->exists($template->image)) {
            Storage::disk('public')->delete($template->image);
        }

        $template->delete();

        return redirect()->back()->with('success', 'Template Deleted Successfully');
    }

    // =========================
    // OPTIONAL (VIEW DETAILS)
    // =========================
    public function show($id)
    {
        $template = NotificationTemplate::findOrFail($id);

        return response()->json($template); // useful if you want modal preview later
    }
}