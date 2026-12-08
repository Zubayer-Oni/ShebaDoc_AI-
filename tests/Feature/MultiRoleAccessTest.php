<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultiRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_all_dashboards(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/doctor/dashboard')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_patient_can_access_patient_dashboard_and_features(): void
    {
        $patient = User::factory()->create([
            'role' => 'patient',
        ]);

        $this->actingAs($patient)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('YOUR PERSONAL HEALTH SPACE');

        $this->actingAs($patient)
            ->get('/appointments')
            ->assertOk();

        $this->actingAs($patient)
            ->get('/ai-assistant')
            ->assertOk();
    }

    public function test_patient_cannot_access_doctor_or_admin_portal(): void
    {
        $patient = User::factory()->create([
            'role' => 'patient',
        ]);

        $this->actingAs($patient)
            ->get('/doctor/dashboard')
            ->assertForbidden();

        $this->actingAs($patient)
            ->get('/admin/dashboard')
            ->assertForbidden();

        $this->actingAs($patient)
            ->get('/admin/doctors')
            ->assertForbidden();
    }

    public function test_doctor_can_access_doctor_portal_and_manage_schedule(): void
    {
        $doctorUser = User::factory()->create([
            'name' => 'Dr. Test Cardiologist',
            'role' => 'doctor',
        ]);

        $doctorProfile = Doctor::create([
            'user_id' => $doctorUser->id,
            'name' => 'Dr. Test Cardiologist',
            'specialty' => 'Cardiology',
            'qualification' => 'MBBS, FCPS',
            'experience_years' => 10,
            'consultation_fee' => 800,
            'phone' => '01712345678',
            'is_available' => true,
        ]);

        // Accessing base /dashboard redirects doctor to /doctor/dashboard
        $this->actingAs($doctorUser)
            ->get('/dashboard')
            ->assertRedirect(route('doctor.dashboard'));

        // Accessing doctor dashboard
        $response = $this->actingAs($doctorUser)->get('/doctor/dashboard');
        $response->assertOk()
            ->assertSee('PHYSICIAN PORTAL')
            ->assertSee('Dr. Test Cardiologist');

        // Accessing doctor appointments
        $this->actingAs($doctorUser)
            ->get('/doctor/appointments')
            ->assertOk()
            ->assertSee('Patient Consultation Queue');

        // Toggle doctor availability
        $this->actingAs($doctorUser)
            ->patch(route('doctor.availability'))
            ->assertRedirect();

        $this->assertFalse($doctorProfile->fresh()->is_available);
    }

    public function test_doctor_cannot_access_admin_portal(): void
    {
        $doctorUser = User::factory()->create([
            'role' => 'doctor',
        ]);

        $this->actingAs($doctorUser)
            ->get('/admin/dashboard')
            ->assertForbidden();

        $this->actingAs($doctorUser)
            ->get('/admin/doctors')
            ->assertForbidden();
    }

    public function test_admin_can_access_admin_portal_and_manage_doctors(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        // Base dashboard redirect for admin
        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertRedirect(route('admin.dashboard'));

        // Admin dashboard
        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('System Operations Center');

        // Doctors list
        $this->actingAs($admin)
            ->get('/admin/doctors')
            ->assertOk()
            ->assertSee('Physician Management');

        // Admin can create a new doctor with linked user
        $doctorPayload = [
            'name' => 'Dr. New Specialist',
            'email' => 'new.specialist@shebadoc.com',
            'password' => 'password123',
            'specialty' => 'Neurology',
            'qualification' => 'MBBS, MD',
            'experience_years' => 8,
            'consultation_fee' => 950,
            'phone' => '01799998888',
            'bio' => 'Experienced specialist in brain and nervous system disorders.',
            'is_available' => '1',
        ];

        $createResponse = $this->actingAs($admin)
            ->post(route('admin.doctors.store'), $doctorPayload);

        $createResponse->assertRedirect(route('admin.doctors.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'new.specialist@shebadoc.com',
            'role' => 'doctor',
        ]);

        $this->assertDatabaseHas('doctors', [
            'phone' => '01799998888',
            'specialty' => 'Neurology',
        ]);

        // Admin can view all appointments
        $this->actingAs($admin)
            ->get('/admin/appointments')
            ->assertOk()
            ->assertSee('Platform Telemedicine Appointments');
    }

    public function test_doctor_can_change_appointment_status_to_confirmed_rejected_and_completed(): void
    {
        $doctorUser = User::factory()->create([
            'role' => 'doctor',
        ]);

        $doctor = Doctor::create([
            'user_id' => $doctorUser->id,
            'name' => 'Dr. Cardiologist',
            'specialty' => 'Cardiology',
            'qualification' => 'MBBS',
            'experience_years' => 5,
            'consultation_fee' => 700,
            'phone' => '01711223344',
            'is_available' => true,
        ]);

        $patient = User::factory()->create(['role' => 'patient']);

        $appointment = Appointment::create([
            'user_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'specialty' => 'Cardiology',
            'doctor_name' => $doctor->name,
            'appointment_date' => now()->toDateString(),
            'appointment_time' => '10:00 AM',
            'symptoms' => 'Mild heart flutter',
            'status' => 'pending',
        ]);

        // 1. Doctor confirms appointment
        $this->actingAs($doctorUser)
            ->patch(route('doctor.appointments.status', $appointment->id), [
                'status' => 'confirmed',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $appointment->refresh();
        $this->assertEquals('confirmed', $appointment->status);
        $this->assertNotNull($appointment->meeting_link);
        $this->assertStringContainsString('https://meet.jit.si/shebadoc-', $appointment->meeting_link);

        // 2. Doctor can reject appointment
        $this->actingAs($doctorUser)
            ->patch(route('doctor.appointments.status', $appointment->id), [
                'status' => 'rejected',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $appointment->refresh();
        $this->assertEquals('rejected', $appointment->status);

        // 3. Doctor can complete appointment with consultation notes
        $this->actingAs($doctorUser)
            ->patch(route('doctor.appointments.status', $appointment->id), [
                'status' => 'completed',
                'consultation_notes' => 'Advised ECG and lifestyle changes. Patient stable.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $appointment->refresh();
        $this->assertEquals('completed', $appointment->status);
        $this->assertEquals('Advised ECG and lifestyle changes. Patient stable.', $appointment->consultation_notes);

        // 4. Another doctor cannot modify this doctor's appointment
        $otherDoctorUser = User::factory()->create(['role' => 'doctor']);
        Doctor::create([
            'user_id' => $otherDoctorUser->id,
            'name' => 'Dr. Other Specialist',
            'specialty' => 'Dermatology',
            'qualification' => 'MBBS',
            'experience_years' => 4,
            'consultation_fee' => 500,
            'phone' => '01799887766',
            'is_available' => true,
        ]);

        $this->actingAs($otherDoctorUser)
            ->patch(route('doctor.appointments.status', $appointment->id), [
                'status' => 'confirmed',
            ])
            ->assertNotFound();
    }
}
