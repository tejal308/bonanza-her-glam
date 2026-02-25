<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Register;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    // Show Login Page
    public function create()
    {
        return view('common.login');
    }

    // Login Check
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = Register::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'User not found.');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Invalid password.');
        }

        // 🔥 STATUS CHECK LOGIC
        if ($user->status == 'pending') {
            return back()->with('error', 'Your account is waiting for owner approval.');
        }

        if ($user->status == 'rejected') {
            return back()->with('error', 'Your account has been rejected by owner.');
        }

        if ($user->status == 'blocked') {
            return back()->with('error', 'Your account is blocked. Contact owner.');
        }

        if ($user->status == 'approved') {

            Session::put('user_id', $user->id);
            Session::put('user_name', $user->name);

            return redirect('user/home')->with('success', 'Login Successful 💖');
        }

        return back()->with('error', 'Something went wrong.');
    }

    // Logout
    public function logout()
    {
        Session::flush();
        return redirect('/login');
    }
}
