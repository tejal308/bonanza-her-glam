<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Register;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // Show Register Page
    public function create()
    {
        return view('common.register');
    }

    // Store Data
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:register,email',
            'phone' => 'required|digits:10',
            'password' => 'required|min:6|confirmed',
        ]);

        Register::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'status' => 'pending'   
        ]);


        return redirect()->route('login')
            ->with('success', 'Registration Successful! Please Login.');
    }
    public function profile()
    {
        // Login user id session mathi levu
        $userId = session('user_id');

        if (!$userId) {
            return redirect('/login');
        }

        // Database mathi user data levu
        $user = Register::find($userId);

        return view('user.profile', compact('user'));
    }
}
