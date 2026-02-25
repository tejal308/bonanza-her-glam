<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OwnerRegister;
use App\Models\Register;

class OwnerController extends Controller
{
    
    //profile
    public function profile()
    {
        // Owner id session mathi levu
        $ownerId = session('owner_id');

        if (!$ownerId) {
            return redirect('owner/login');
        }

        // Database mathi owner data levu
        $owner = OwnerRegister::find($ownerId);

        return view('owner.profile', compact('owner'));
    }

    //users_details
    public function users()
    {
        $users = Register::all();
        return view('owner.users', compact('users'));
    }

    public function approve($id)
    {
        $user = Register::find($id);
        $user->status = 'approved';
        $user->save();

        return back()->with('success', 'User Approved Successfully');
    }

    public function reject($id)
    {
        $user = Register::find($id);
        $user->status = 'rejected';
        $user->save();

        return back()->with('success', 'User Rejected');
    }

    public function block($id)
    {
        $user = Register::find($id);
        $user->status = 'blocked';
        $user->save();

        return back()->with('success', 'User Blocked');
    }


}
