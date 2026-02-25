<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OwnerRegister;
use Illuminate\Support\Facades\Hash;

class OwnerRegisterController extends Controller
{
    // Show Register Page
    public function create()
    {
        return view('owner.register');
    }

    // Store Owner
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:owner_register,email',
            'phone' => 'required|digits:10',
            'password' => 'required|min:6|confirmed',
        ]);

        OwnerRegister::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('owner.login')
            ->with('success', 'Owner Registered Successfully 💖');
    }
}
