<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalDoctors = Doctor::count();
        $availableDoctors = Doctor::where('is_available', true)->count();
        $totalPatients = User::where('role', 'patient')->count();
        $totalAppointments = Appointment::count();
        $completedAppointments = Appointment::where('status', 'completed')->count();
        $confirmedAppointments = Appointment::where('status', 'confirmed')->count();

        $recentAppointments = Appointment::with(['user', 'doctor'])
            ->latest()
            ->take(8)
            ->get();

        $specialtyCounts = Doctor::selectRaw('specialty, count(*) as count')
            ->groupBy('specialty')
            ->get();

        return view('admin.dashboard', compact(
            'totalDoctors',
            'availableDoctors',
            'totalPatients',
            'totalAppointments',
            'completedAppointments',
            'confirmedAppointments',
            'recentAppointments',
            'specialtyCounts'
        ));
    }
}
