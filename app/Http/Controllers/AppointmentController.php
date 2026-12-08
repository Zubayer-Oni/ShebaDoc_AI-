<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Services\AiTriageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    /**
     * Available medical specialties.
     */
    public function specialties(): array
    {
        return AiTriageService::SPECIALTIES;
    }

    /**
     * Available appointment time slots.
     */
    public function timeSlots(): array
    {
        return [
            '09:00 AM',
            '10:00 AM',
            '11:00 AM',
            '12:00 PM',
            '02:00 PM',
            '03:00 PM',
            '04:00 PM',
            '05:00 PM',
        ];
    }

    /**
     * Show the appointment booking form.
     */
    public function create(Request $request)
    {
        $doctors = Doctor::where('is_available', true)
            ->orderBy('name')
            ->get();

        return view('appointments.create', [
            'specialties' => $this->specialties(),
            'timeSlots' => $this->timeSlots(),
            'doctors' => $doctors,
            'preselectedSpecialty' => $request->query('specialty', ''),
            'preselectedDoctorId' => $request->query('doctor_id', ''),
            'prefilledSymptoms' => $request->query('symptoms', ''),
            'aiTriageNote' => $request->query('reason', ''),
        ]);
    }

    /**
     * Store a new appointment request.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'specialty' => [
                'required',
                'string',
                Rule::in($this->specialties()),
            ],
            'doctor_id' => [
                'nullable',
                'exists:doctors,id',
            ],
            'appointment_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'appointment_time' => [
                'required',
                'string',
                Rule::in($this->timeSlots()),
            ],
            'symptoms' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'ai_triage_note' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['status'] = 'confirmed'; // Confirmed for teleconsultation demonstration

        // If specific doctor is selected, validate availability & prevent double booking
        if (!empty($validated['doctor_id'])) {
            $doctor = Doctor::find($validated['doctor_id']);
            if (!$doctor || !$doctor->is_available) {
                return back()
                    ->withInput()
                    ->withErrors(['doctor_id' => 'The selected physician is currently unavailable for new bookings. Please select another doctor.']);
            }

            // Prevent physicians from booking consultations with themselves
            if ($doctor->user_id && $doctor->user_id === $request->user()->id) {
                return back()
                    ->withInput()
                    ->withErrors(['doctor_id' => 'Physicians cannot book appointments with themselves.']);
            }

            // Prevent slot conflicts / double booking
            $conflict = Appointment::where('doctor_id', $doctor->id)
                ->whereDate('appointment_date', $validated['appointment_date'])
                ->where('appointment_time', $validated['appointment_time'])
                ->whereIn('status', ['confirmed', 'pending'])
                ->exists();

            if ($conflict) {
                return back()
                    ->withInput()
                    ->withErrors(['appointment_time' => 'This doctor already has a scheduled consultation for the selected time slot. Please choose another time or doctor.']);
            }

            $validated['doctor_name'] = $doctor->name;
            $validated['specialty'] = $doctor->specialty;
        } else {
            // Find an available doctor in that specialty without a schedule conflict
            $assignedDoctor = Doctor::where('specialty', $validated['specialty'])
                ->where('is_available', true)
                ->where(function ($q) use ($request) {
                    $q->whereNull('user_id')
                      ->orWhere('user_id', '!=', $request->user()->id);
                })
                ->whereDoesntHave('appointments', function ($query) use ($validated) {
                    $query->whereDate('appointment_date', $validated['appointment_date'])
                          ->where('appointment_time', $validated['appointment_time'])
                          ->whereIn('status', ['confirmed', 'pending']);
                })
                ->first();

            if ($assignedDoctor) {
                $validated['doctor_id'] = $assignedDoctor->id;
                $validated['doctor_name'] = $assignedDoctor->name;
            } else {
                return back()
                    ->withInput()
                    ->withErrors(['appointment_time' => "All {$validated['specialty']} physicians are currently booked or unavailable for this time slot. Please choose another slot."]);
            }
        }

        // Generate instant Jitsi Meet telemedicine consultation room
        $validated['meeting_link'] = 'https://meet.jit.si/shebadoc-' . strtolower(Str::random(10));

        Appointment::create($validated);

        return redirect()
            ->route('appointments.index')
            ->with(
                'success',
                'Appointment booked successfully. Your telemedicine room link is ready.'
            );
    }

    /**
     * Display the logged-in user's appointments.
     */
    public function index(Request $request)
    {
        $appointments = Appointment::with('doctor')
            ->where('user_id', $request->user()->id)
            ->latest('appointment_date')
            ->latest('id')
            ->paginate(10);

        return view(
            'appointments.index',
            compact('appointments')
        );
    }

    /**
     * Display details of the logged-in user's appointment.
     */
    public function show(Request $request, int $appointment)
    {
        $appointment = Appointment::with('doctor')
            ->where('user_id', $request->user()->id)
            ->whereKey($appointment)
            ->firstOrFail();

        return view(
            'appointments.show',
            compact('appointment')
        );
    }

    /**
     * Cancel a pending or confirmed appointment belonging to the logged-in user.
     */
    public function cancel(Request $request, int $appointment)
    {
        $appointment = Appointment::where('user_id', $request->user()->id)
            ->whereKey($appointment)
            ->firstOrFail();

        if (in_array($appointment->status, ['completed', 'cancelled', 'rejected'], true)) {
            return redirect()
                ->route('appointments.index')
                ->with(
                    'error',
                    "This appointment has already been {$appointment->status} and cannot be cancelled."
                );
        }

        $appointment->update([
            'status' => 'cancelled',
        ]);

        return redirect()
            ->route('appointments.index')
            ->with(
                'success',
                'Your appointment has been cancelled successfully.'
            );
    }

    /**
     * Mark an appointment as completed (restricted to attending specialist/admin).
     */
    public function complete(Request $request, int $appointment)
    {
        $appointment = Appointment::where('user_id', $request->user()->id)
            ->whereKey($appointment)
            ->firstOrFail();

        if (!$request->user()->isDoctor() && !$request->user()->isAdmin()) {
            return redirect()
                ->route('appointments.show', $appointment->id)
                ->with('error', 'Only attending medical specialists can mark a consultation as completed.');
        }

        $appointment->update([
            'status' => 'completed',
        ]);

        return redirect()
            ->route('appointments.show', $appointment->id)
            ->with(
                'success',
                'Consultation has been marked as completed.'
            );
    }
}
