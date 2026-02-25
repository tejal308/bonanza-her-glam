<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class UserHomeController extends Controller
{
    public function home()
    {
        $userId = session('user_id');   // login user id

        // 🔥 Only that user appointments
        $appointmentsCount = Appointment::where('user_id', $userId)->count();

        // Example other counts
        $activeOffersCount = Offer::where('status',1)->count();

        $ordersCount = Order::where('user_id', $userId)->count();

        $notificationsCount = Notification::where('user_id',$userId)
                                    ->where('is_read',0)
                                    ->count();

        return view('user.home', compact(
            'appointmentsCount',
            'activeOffersCount',
            'ordersCount',
            'notificationsCount'
        ));
    }
}
