<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\User;
use App\Services\AiTriageService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminDoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::with('user')->latest();

        if ($request->filled('specialty')) {
            $query->where('specialty', $request->specialty);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('qualification', 'like', "%{$search}%");
            });
        }

        $doctors = $query->paginate(10)->withQueryString();
        $specialties = AiTriageService::SPECIALTIES;

        return view('admin.doctors.index', compact('doctors', 'specialties'));
    }

    public function create()
    {
        return view('admin.doctors.create', [
            'specialties' => AiTriageService::SPECIALTIES,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:6'],
            'specialty' => ['required', 'string', Rule::in(AiTriageService::SPECIALTIES)],
            'qualification' => ['required', 'string', 'max:255'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:60'],
            'consultation_fee' => ['required', 'numeric', 'min:0'],
            'phone' => ['required', 'string', 'max:20', 'unique:doctors,phone'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        // Create linked User account for doctor login (auto-hashed by User model cast)
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => 'doctor',
            'password' => $validated['password'] ?? 'password123',
            'email_verified_at' => now(),
        ]);

        Doctor::create([
            'user_id' => $user->id,
            'name' => $validated['name'],
            'specialty' => $validated['specialty'],
            'qualification' => $validated['qualification'],
            'experience_years' => $validated['experience_years'],
            'consultation_fee' => $validated['consultation_fee'],
            'phone' => $validated['phone'],
            'bio' => $validated['bio'] ?? null,
            'is_available' => $request->boolean('is_available', true),
        ]);

        return redirect()
            ->route('admin.doctors.index')
            ->with('success', 'Doctor registered successfully with login credentials.');
    }

    public function edit(Doctor $doctor)
    {
        return view('admin.doctors.edit', [
            'doctor' => $doctor,
            'specialties' => AiTriageService::SPECIALTIES,
        ]);
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'specialty' => ['required', 'string', Rule::in(AiTriageService::SPECIALTIES)],
            'qualification' => ['required', 'string', 'max:255'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:60'],
            'consultation_fee' => ['required', 'numeric', 'min:0'],
            'phone' => ['required', 'string', 'max:20', Rule::unique('doctors', 'phone')->ignore($doctor->id)],
            'bio' => ['nullable', 'string', 'max:2000'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $validated['is_available'] = $request->boolean('is_available');

        $doctor->update($validated);

        if ($doctor->user) {
            $doctor->user->update(['name' => $validated['name']]);
        }

        return redirect()
            ->route('admin.doctors.index')
            ->with('success', 'Doctor profile updated successfully.');
    }

    public function toggle(Doctor $doctor)
    {
        $doctor->update([
            'is_available' => !$doctor->is_available,
        ]);

        return back()->with('success', "Availability for {$doctor->name} updated.");
    }

    public function destroy(Doctor $doctor)
    {
        if ($doctor->user) {
            $doctor->user->delete();
        } else {
            $doctor->delete();
        }

        return redirect()
            ->route('admin.doctors.index')
            ->with('success', 'Doctor removed from the platform.');
    }
}
