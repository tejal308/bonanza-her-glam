<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::latest()->get();
        return view('owner.services_index', compact('services'));
    }

    public function create()
    {
        return view('owner.services_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp'
        ]);

        $data = $request->all();

        if($request->hasFile('image')){
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('uploads/services'), $imageName);
            $data['image'] = 'uploads/services/'.$imageName;
        }

        Service::create($data);

        return redirect()->route('services.index')->with('success','Service Added Successfully');
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('owner.services_edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $data = $request->all();

        if($request->hasFile('image')){
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('uploads/services'), $imageName);
            $data['image'] = 'uploads/services/'.$imageName;
        }

        $service->update($data);

        return redirect()->route('services.index')->with('success','Service Updated');
    }

    public function destroy($id)
    {
        Service::destroy($id);
        return redirect()->route('services.index')->with('success','Service Deleted');
    }
}
