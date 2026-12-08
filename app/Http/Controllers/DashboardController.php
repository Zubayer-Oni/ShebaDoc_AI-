<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isDoctor()) {
            return redirect()->route('doctor.dashboard');
        }

        $appointmentsQuery = Appointment::where('user_id', $user->id);

        $totalAppointments = (clone $appointmentsQuery)->count();

        $upcomingAppointments = (clone $appointmentsQuery)
            ->with('doctor')
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('appointment_date', '>=', today())
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();

        $completedAppointments = (clone $appointmentsQuery)
            ->where('status', 'completed')
            ->count();

        return view('dashboard', compact(
            'user',
            'totalAppointments',
            'upcomingAppointments',
            'completedAppointments'
        ));
    }
}
