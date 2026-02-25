<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offer;
use App\Models\Service;
use Carbon\Carbon;

class OfferController extends Controller
{
    // LIST
    public function index()
    {
        // AUTO EXPIRE
        Offer::where('end_date','<',Carbon::today())
              ->update(['status'=>0]);

        $offers = Offer::with('service')->latest()->get();

        return view('owner.offers_index', compact('offers'));
    }

    // CREATE PAGE
    public function create()
    {
        $services = Service::all();
        return view('owner.offers_create', compact('services'));
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'title' => 'required',
            'discount_percentage' => 'required|numeric|min:1|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date'
        ]);

        Offer::create([
            'service_id' => $request->service_id,
            'title' => $request->title,
            'discount_percentage' => $request->discount_percentage,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 1
        ]);

        return redirect()->route('offers.index')
            ->with('success','Offer Added Successfully');
    }
    // EDIT PAGE
    public function edit($id)
    {
        $offer = Offer::findOrFail($id);
        $services = Service::all();

        return view('owner.offers_edit',
               compact('offer','services'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $offer = Offer::findOrFail($id);
        $offer->update($request->all());

        return redirect()->route('offers.index')
               ->with('success','Offer Updated Successfully');
    }

    // DELETE
    public function destroy($id)
    {
        Offer::findOrFail($id)->delete();

        return redirect()->route('offers.index')
               ->with('success','Offer Deleted Successfully');
    }
}
