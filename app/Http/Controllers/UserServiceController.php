<?php

namespace App\Http\Controllers;

use App\Models\Service;

class UserServiceController extends Controller
{
    public function index()
    {
        $services = Service::where('status',1)->get();
        return view('user.services', compact('services'));
    }
}
