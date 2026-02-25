<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    // LIST
    public function index()
    {
        $notifications = Notification::latest()->get();
        return view('owner.notifications_index', compact('notifications'));
    }

    // CREATE PAGE
    public function create()
    {
        return view('owner.notifications_create');
    }

    // STORE
    public function store(Request $request)
    {
        Notification::create($request->all());

        return redirect()->route('notifications.index')
            ->with('success', 'Notification Added Successfully');
    }

    // EDIT
    public function edit($id)
    {
        $notification = Notification::findOrFail($id);
        return view('owner.notifications_edit', compact('notification'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $notification = Notification::findOrFail($id);
        $notification->update($request->all());

        return redirect()->route('notifications.index')
            ->with('success', 'Notification Updated Successfully');
    }

    // DELETE
    public function destroy($id)
    {
        Notification::findOrFail($id)->delete();

        return redirect()->route('notifications.index')
            ->with('success', 'Notification Deleted Successfully');
    }
}
