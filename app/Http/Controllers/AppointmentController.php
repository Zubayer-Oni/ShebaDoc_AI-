<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    /**
     * Available medical specialties.
     */
    private function specialties(): array
    {
        return [
            'General Medicine',
            'Cardiology',
            'Dermatology',
            'Neurology',
            'Pediatrics',
            'Orthopedics',
            'ENT',
            'Mental Health',
            'Gynecology',
        ];
    }

    /**
     * Available appointment time slots.
     */
    private function timeSlots(): array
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
    public function create()
    {
        return view('appointments.create', [
            'specialties' => $this->specialties(),
            'timeSlots' => $this->timeSlots(),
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
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['status'] = 'pending';

        Appointment::create($validated);

        return redirect()
            ->route('appointments.index')
            ->with(
                'success',
                'Appointment request submitted successfully.'
            );
    }

    /**
     * Display the logged-in user's appointments.
     */
    public function index(Request $request)
    {
        $appointments = Appointment::where(
            'user_id',
            $request->user()->id
        )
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
        $appointment = Appointment::where(
            'user_id',
            $request->user()->id
        )
            ->whereKey($appointment)
            ->firstOrFail();

        return view(
            'appointments.show',
            compact('appointment')
        );
    }

    /**
     * Cancel a pending appointment belonging to the logged-in user.
     */
    public function cancel(Request $request, int $appointment)
    {
        $appointment = Appointment::where(
            'user_id',
            $request->user()->id
        )
            ->whereKey($appointment)
            ->firstOrFail();

        if ($appointment->status !== 'pending') {
            return redirect()
                ->route('appointments.index')
                ->with(
                    'error',
                    'Only pending appointments can be cancelled.'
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
}
