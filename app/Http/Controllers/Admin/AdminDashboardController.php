<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalDoctors = Doctor::count();
        $availableDoctors = Doctor::where('is_available', true)->count();
        $totalPatients = User::where('role', 'patient')->orWhereNull('role')->count();
        $totalAppointments = Appointment::count();
        $completedAppointments = Appointment::where('status', 'completed')->count();
        $confirmedAppointments = Appointment::where('status', 'confirmed')->count();

        $recentAppointments = Appointment::with(['user', 'doctor'])
            ->latest('created_at')
            ->take(8)
            ->get();

        $specialtyStats = Doctor::select('specialty', DB::raw('count(*) as count'))
            ->groupBy('specialty')
            ->orderByDesc('count')
            ->get();

        return view('admin.dashboard', compact(
            'totalDoctors',
            'availableDoctors',
            'totalPatients',
            'totalAppointments',
            'completedAppointments',
            'confirmedAppointments',
            'recentAppointments',
            'specialtyStats'
        ));
    }
}
