<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    // ===============================
    // 1️⃣ Show Services (Book Page)
    // ===============================
    public function servicesPage()
    {
        $services = Service::where('status',1)->get();
        return view('user.book_services', compact('services'));
    }


    // ===============================
    // 2️⃣ Open Appointment Form
    // ===============================
    public function create($id)
    {
        $service = Service::findOrFail($id);
        return view('user.book_form', compact('service'));
    }


    // ===============================
    // 3️⃣ Store Appointment (NO AUTH)
    // ===============================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'appointment_date' => 'required',
            'appointment_time' => 'required',
            'service_id' => 'required'
        ]);

        Appointment::create([
            'user_id' => session('user_id'), // 👈 IMPORTANT
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'service_id' => $request->service_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'status' => 'pending'
        ]);

        return redirect()->route('appointment.my')
                ->with('success','Appointment Booked Successfully!');
    }


    // ===============================
    // 4️⃣ My Appointments (All Show)
    // ===============================
    public function myAppointments()
    {
        $userId = session('user_id');  // login user id

        $appointments = Appointment::where('user_id', $userId)
                            ->latest()
                            ->get();

        return view('user.my_appointments', compact('appointments'));
    }


    // ===============================
    // 5️⃣ Owner Appointment List
    // ===============================
    public function index()
    {
        $appointments = Appointment::latest()->get();
        return view('owner.appointments_index', compact('appointments'));
    }


    // ===============================
    // 6️⃣ Owner Approve / Reject
    // ===============================
    public function updateStatus(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->status = $request->status;
        $appointment->save();

        return back()->with('success','Status Updated Successfully!');
    }
}
