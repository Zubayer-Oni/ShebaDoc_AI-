<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Services\AiTriageService;
use Illuminate\Http\Request;

class AdminAppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['user.patient', 'doctor'])
            ->latest('appointment_date')
            ->latest('id');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('specialty')) {
            $query->where('specialty', $request->specialty);
        }

        $appointments = $query->paginate(15)->withQueryString();
        $specialties = AiTriageService::SPECIALTIES;

        return view('admin.appointments.index', compact('appointments', 'specialties'));
    }
}
