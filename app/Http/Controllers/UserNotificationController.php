<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;

class UserNotificationController extends Controller
{
    // Show notifications in dropdown
    public function index()
    {
        $notifications = Notification::latest()->take(5)->get();
        return view('user.notifications_dropdown', compact('notifications'));
    }

    // Mark as read
    public function markAsRead($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->update(['is_read' => 1]);

        return redirect()->back();
    }
    
}
