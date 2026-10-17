<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * Display all available doctors.
     */
    public function index(Request $request)
    {
        $query = Doctor::query()
            ->where('is_available', true);

        if ($request->filled('specialty')) {
            $query->where(
                'specialty',
                $request->input('specialty')
            );
        }

        $doctors = $query
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        $specialties = Doctor::query()
            ->where('is_available', true)
            ->whereNotNull('specialty')
            ->distinct()
            ->orderBy('specialty')
            ->pluck('specialty');

        return view('doctors.index', compact(
            'doctors',
            'specialties'
        ));
    }

    /**
     * Display a single doctor.
     */
    public function show(Doctor $doctor)
    {
        abort_unless($doctor->is_available, 404);

        return view('doctors.show', compact('doctor'));
    }
}
