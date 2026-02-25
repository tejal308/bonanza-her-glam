<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offer;
use Carbon\Carbon;

class UserOfferController extends Controller
{
    public function index()
    {
        // Fetch only active offers that are currently valid
        $offers = Offer::with('service') // Eager load service
                       ->where('status', 1)
                       ->where('start_date', '<=', Carbon::today())
                       ->where('end_date', '>=', Carbon::today())
                       ->latest()
                       ->get();

        return view('user.offers', compact('offers'));
    }
}
