<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $doctor = $user->doctor;

        if (!$doctor) {
            abort(403, 'No doctor profile is linked to this user account.');
        }

        $appointmentsQuery = Appointment::where('doctor_id', $doctor->id);

        $todayAppointments = (clone $appointmentsQuery)
            ->whereDate('appointment_date', today())
            ->whereIn('status', ['confirmed', 'pending', 'completed'])
            ->orderBy('appointment_time')
            ->with('user.patient')
            ->get();

        $upcomingAppointments = (clone $appointmentsQuery)
            ->whereDate('appointment_date', '>', today())
            ->whereIn('status', ['confirmed', 'pending'])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->with('user.patient')
            ->take(5)
            ->get();

        $totalCompleted = (clone $appointmentsQuery)
            ->where('status', 'completed')
            ->count();

        $totalAppointments = (clone $appointmentsQuery)->count();

        $estimatedEarnings = $totalCompleted * (float) $doctor->consultation_fee;

        return view('doctor.dashboard', compact(
            'doctor',
            'todayAppointments',
            'upcomingAppointments',
            'totalCompleted',
            'totalAppointments',
            'estimatedEarnings'
        ));
    }

    public function toggleAvailability(Request $request)
    {
        $doctor = Auth::user()->doctor;

        if ($doctor) {
            $doctor->update([
                'is_available' => !$doctor->is_available,
            ]);
        }

        return back()->with('success', 'Your consultation availability status has been updated.');
    }
}
