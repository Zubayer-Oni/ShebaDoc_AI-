<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AiTriageAndTelemedicineTest extends TestCase
{
    use RefreshDatabase;

    public function test_ai_triage_suggests_specialty_for_cardiology_symptoms(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('ai.suggest'), [
            'symptoms' => 'I have severe chest pain and heart palpitations after running',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('specialty', 'Cardiology');
    }

    public function test_ai_triage_suggests_specialty_for_dermatology_symptoms(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('ai.suggest'), [
            'symptoms' => 'Red itchy skin rash with peeling on my arms and neck',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('specialty', 'Dermatology');
    }

    public function test_ai_assistant_page_renders_for_authenticated_users(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('ai.index'));

        $response->assertOk()
            ->assertSee('AI Health Assistant');
    }

    public function test_appointment_booking_generates_telemedicine_meeting_link(): void
    {
        $user = User::factory()->create();
        $doctor = Doctor::create([
            'name' => 'Dr. Test Cardiologist',
            'specialty' => 'Cardiology',
            'qualification' => 'MBBS, MD',
            'experience_years' => 10,
            'consultation_fee' => 800,
            'phone' => '01711111111',
            'is_available' => true,
        ]);

        $response = $this->actingAs($user)->post(route('appointments.store'), [
            'specialty' => 'Cardiology',
            'doctor_id' => $doctor->id,
            'appointment_date' => now()->addDays(2)->toDateString(),
            'appointment_time' => '10:00 AM',
            'symptoms' => 'Occasional chest tightness',
            'ai_triage_note' => 'Cardiology: Symptoms indicate potential cardiac evaluation.',
        ]);

        $response->assertRedirect(route('appointments.index'));

        $this->assertDatabaseHas('appointments', [
            'user_id' => $user->id,
            'doctor_id' => $doctor->id,
            'specialty' => 'Cardiology',
            'status' => 'confirmed',
        ]);

        $appointment = $user->appointments()->first();
        $this->assertNotNull($appointment->meeting_link);
        $this->assertStringContainsString('https://meet.jit.si/shebadoc-', $appointment->meeting_link);
    }

    public function test_appointment_booking_prevents_duplicate_slot_conflicts(): void
    {
        $patient1 = User::factory()->create(['role' => 'patient']);
        $patient2 = User::factory()->create(['role' => 'patient']);

        $doctor = Doctor::create([
            'name' => 'Dr. Schedule Conflict Test',
            'specialty' => 'Cardiology',
            'qualification' => 'MBBS',
            'experience_years' => 10,
            'consultation_fee' => 800,
            'phone' => '01722334455',
            'is_available' => true,
        ]);

        $bookingDate = now()->addDays(3)->toDateString();

        $this->actingAs($patient1)->post(route('appointments.store'), [
            'specialty' => 'Cardiology',
            'doctor_id' => $doctor->id,
            'appointment_date' => $bookingDate,
            'appointment_time' => '11:00 AM',
            'symptoms' => 'Routine checkup',
        ])->assertRedirect(route('appointments.index'));

        $conflictResponse = $this->actingAs($patient2)->post(route('appointments.store'), [
            'specialty' => 'Cardiology',
            'doctor_id' => $doctor->id,
            'appointment_date' => $bookingDate,
            'appointment_time' => '11:00 AM',
            'symptoms' => 'Heart fluttering',
        ]);

        $conflictResponse->assertSessionHasErrors('appointment_time');
    }

    public function test_appointment_booking_rejects_unavailable_doctor(): void
    {
        $patient = User::factory()->create(['role' => 'patient']);

        $unavailableDoctor = Doctor::create([
            'name' => 'Dr. Unavailable Specialist',
            'specialty' => 'Dermatology',
            'qualification' => 'MBBS',
            'experience_years' => 7,
            'consultation_fee' => 600,
            'phone' => '01733445566',
            'is_available' => false,
        ]);

        $response = $this->actingAs($patient)->post(route('appointments.store'), [
            'specialty' => 'Dermatology',
            'doctor_id' => $unavailableDoctor->id,
            'appointment_date' => now()->addDays(2)->toDateString(),
            'appointment_time' => '02:00 PM',
            'symptoms' => 'Skin rash',
        ]);

        $response->assertSessionHasErrors('doctor_id');
    }

    public function test_patient_cannot_mark_consultation_as_completed(): void
    {
        $patient = User::factory()->create(['role' => 'patient']);
        $doctor = Doctor::create([
            'name' => 'Dr. Specialist',
            'specialty' => 'ENT',
            'qualification' => 'MBBS',
            'experience_years' => 5,
            'consultation_fee' => 600,
            'phone' => '01744556677',
            'is_available' => true,
        ]);

        $appointment = $patient->appointments()->create([
            'doctor_id' => $doctor->id,
            'specialty' => 'ENT',
            'doctor_name' => $doctor->name,
            'appointment_date' => now()->toDateString(),
            'appointment_time' => '10:00 AM',
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($patient)->patch(route('appointments.complete', $appointment->id));

        $response->assertRedirect(route('appointments.show', $appointment->id))
            ->assertSessionHas('error');

        $this->assertEquals('confirmed', $appointment->fresh()->status);
    }

    public function test_patient_profile_update_synchronizes_user_name(): void
    {
        $patient = User::factory()->create([
            'name' => 'Original Name',
            'role' => 'patient',
        ]);

        $this->actingAs($patient)->put(route('patient-profile.update'), [
            'name' => 'Updated Rahim Chowdhury',
            'phone' => '01711223344',
            'date_of_birth' => '1995-05-15',
            'gender' => 'Male',
            'address' => 'Dhanmondi, Dhaka',
        ])->assertRedirect(route('patient-profile.show'));

        $this->assertEquals('Updated Rahim Chowdhury', $patient->fresh()->name);
        $this->assertEquals('Updated Rahim Chowdhury', $patient->fresh()->patient->name);
    }
}
