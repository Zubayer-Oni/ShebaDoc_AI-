<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PatientProfileController extends Controller
{
    /**
     * Show the patient profile.
     */
    public function show()
    {
        $patient = Auth::user()->patient;

        return view('patient-profile.show', compact('patient'));
    }

    /**
     * Display the patient profile edit form.
     */
    public function edit()
    {
        $patient = Auth::user()->patient;

        return view('patient-profile.edit', compact('patient'));
    }

    /**
     * Save or update the patient profile.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'date_of_birth' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'gender' => [
                'nullable',
                Rule::in(['Male', 'Female', 'Other']),
            ],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['age'] = !empty($validated['date_of_birth'])
            ? \Carbon\Carbon::parse($validated['date_of_birth'])->age
            : null;

        $user->update(['name' => $validated['name']]);

        $user->patient()->updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        return redirect()
            ->route('patient-profile.show')
            ->with('success', 'Patient profile saved successfully.');
    }
}
