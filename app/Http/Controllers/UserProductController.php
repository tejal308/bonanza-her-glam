<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class UserProductController extends Controller
{
    public function index()
    {
        // Service sathe products load karo
        $services = Service::with(['products' => function($query){
            $query->where('status',1);
        }])->get();

        return view('user.products', compact('services'));
    }
}
