<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OwnerRegister;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class OwnerLoginController extends Controller
{
    // 🔹 Show Login Page
    public function create()
    {
        return view('owner.login');
    }

    // 🔹 Login Logic (Manual Session)
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Check owner in database
        $owner = OwnerRegister::where('email', $request->email)->first();

        if ($owner && Hash::check($request->password, $owner->password)) {

            // ✅ Create Session
            session([
                'owner_id' => $owner->id,
                'owner_name' => $owner->name,
                'owner_email' => $owner->email
            ]);

            return redirect()->route('owner.home')
                ->with('success', 'Login Successful');
        }

        return back()->with('error', 'Invalid Email or Password');
    }

    // 🔹 Owner Dashboard
    public function home()
    {
        // Check session
        if (!session()->has('owner_id')) {
            return redirect()->route('owner.login');
        }

        return view('owner.home');
    }

    // 🔹 Logout
    public function logout(Request $request)
    {
        $request->session()->flush(); // destroy all session
        return redirect()->route('owner.login')
            ->with('success', 'Logged Out Successfully');
    }
}
