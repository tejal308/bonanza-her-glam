<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Service;

class ProductController extends Controller
{
    // LIST
    public function index()
    {
        $products = Product::with('service')->latest()->get();
        return view('owner.products_index', compact('products'));
    }

    // CREATE PAGE
    public function create()
    {
        $services = Service::where('status',1)->get();
        return view('owner.products_create', compact('services'));
    }

    // STORE
    public function store(Request $request)
    {
        $data = $request->all();

        if($request->hasFile('image')){
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('uploads'), $imageName);
            $data['image'] = $imageName;
        }

        Product::create($data);

        return redirect()->route('products.index')
            ->with('success','Product Added Successfully');
    }

    // EDIT
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $services = Service::where('status',1)->get();

        return view('owner.products_edit', compact('product','services'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $data = $request->all();

        if($request->hasFile('image')){
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('uploads'), $imageName);
            $data['image'] = $imageName;
        }

        $product->update($data);

        return redirect()->route('products.index')
            ->with('success','Product Updated Successfully');
    }

    // DELETE
    public function destroy($id)
    {
        Product::findOrFail($id)->delete();

        return redirect()->route('products.index')
            ->with('success','Product Deleted Successfully');
    }
}
