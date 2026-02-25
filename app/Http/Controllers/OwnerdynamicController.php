<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Register;
use App\Models\Appointment;
use App\Models\Product;
use App\Models\Offer;
use App\Models\Service;
use App\Models\Contact;
use App\Models\Notification;

class OwnerdynamicController extends Controller
{
    public function home()
    {
        $totalUsers = Register::count();
        $totalAppointments = Appointment::count();
        $totalProducts = Product::count();
        $totalOffers = Offer::count();

        // NEW
        $totalServices = Service::count();
        $totalReviews = Contact::count();
        $totalNotifications = Notification::count();

        return view('owner.home', compact(
            'totalUsers',
            'totalAppointments',
            'totalProducts',
            'totalOffers',
            'totalServices',
            'totalReviews',
            'totalNotifications'
        ));
    }

}
