<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorAppointmentController extends Controller
{
    public function index(Request $request)
    {
        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            abort(403, 'No doctor profile found.');
        }

        $query = Appointment::where('doctor_id', $doctor->id)
            ->with('user.patient')
            ->latest('appointment_date')
            ->latest('appointment_time');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $appointments = $query->paginate(12)->withQueryString();

        return view('doctor.appointments.index', compact('doctor', 'appointments'));
    }

    public function show(int $appointmentId)
    {
        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            abort(403, 'No doctor profile found.');
        }

        $appointment = Appointment::where('doctor_id', $doctor->id)
            ->whereKey($appointmentId)
            ->with('user.patient')
            ->firstOrFail();

        return view('doctor.appointments.show', compact('doctor', 'appointment'));
    }

    public function updateStatus(Request $request, int $appointmentId)
    {
        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            abort(403, 'No doctor profile found.');
        }

        $appointment = Appointment::where('doctor_id', $doctor->id)
            ->whereKey($appointmentId)
            ->firstOrFail();

        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,rejected,completed,cancelled'],
            'consultation_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $updateData = [
            'status' => $validated['status'],
        ];

        // Only update consultation notes if the field was passed in the request
        if ($request->has('consultation_notes')) {
            $updateData['consultation_notes'] = $validated['consultation_notes'];
        }

        // When confirmed, ensure telemedicine meeting link is present
        if ($validated['status'] === 'confirmed' && empty($appointment->meeting_link)) {
            $secretKey = config('app.key') ?: 'shebadoc-telemedicine';
            $updateData['meeting_link'] = 'https://meet.jit.si/shebadoc-' . substr(md5($appointment->id . $secretKey), 0, 10);
        }

        $appointment->update($updateData);

        $statusLabels = [
            'confirmed' => 'confirmed successfully. Virtual consultation room is ready',
            'rejected' => 'marked as rejected',
            'completed' => 'concluded and marked as completed',
            'cancelled' => 'marked as cancelled',
            'pending' => 'marked as pending confirmation',
        ];

        $actionNote = $statusLabels[$validated['status']] ?? 'updated';

        return back()->with('success', "Appointment #{$appointment->id} has been {$actionNote}.");
    }
}
