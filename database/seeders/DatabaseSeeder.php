<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin account
        User::updateOrCreate(
            ['email' => 'admin@shebadoc.com'],
            [
                'name' => 'System Administrator',
                'password' => 'password123',
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // 2. Patient test account
        $patient = User::updateOrCreate(
            ['email' => 'patient@shebadoc.com'],
            [
                'name' => 'Rahim Chowdhury',
                'password' => 'password123',
                'role' => 'patient',
                'email_verified_at' => now(),
            ]
        );

        $patient->patient()->updateOrCreate(
            ['user_id' => $patient->id],
            [
                'name' => 'Rahim Chowdhury',
                'age' => 31,
                'gender' => 'Male',
                'phone' => '01711000111',
                'date_of_birth' => '1995-03-14',
                'address' => 'House 12, Road 4, Dhanmondi, Dhaka',
            ]
        );

        // 3. Seed doctors linked to user accounts
        $this->call(DoctorSeeder::class);

        // 4. Seed demo appointments for realistic portal experience
        $cardioDoctor = Doctor::where('specialty', 'Cardiology')->first();
        $medicineDoctor = Doctor::where('specialty', 'General Medicine')->first();

        if ($cardioDoctor && $patient) {
            Appointment::updateOrCreate(
                [
                    'user_id' => $patient->id,
                    'doctor_id' => $cardioDoctor->id,
                    'appointment_date' => now()->toDateString(),
                    'appointment_time' => '10:00 AM',
                ],
                [
                    'specialty' => $cardioDoctor->specialty,
                    'doctor_name' => $cardioDoctor->name,
                    'symptoms' => 'Mild chest discomfort and palpitations after climbing stairs for 3 days.',
                    'ai_triage_note' => 'AI Triage: Identified cardiovascular symptoms (palpitations, exertional chest tightness). Routed to Cardiology.',
                    'status' => 'confirmed',
                    'meeting_link' => 'https://meet.jit.si/shebadoc-' . substr(md5($patient->id . $cardioDoctor->id), 0, 10),
                ]
            );

            Appointment::updateOrCreate(
                [
                    'user_id' => $patient->id,
                    'doctor_id' => $cardioDoctor->id,
                    'appointment_date' => now()->addDays(2)->toDateString(),
                    'appointment_time' => '03:00 PM',
                ],
                [
                    'specialty' => $cardioDoctor->specialty,
                    'doctor_name' => $cardioDoctor->name,
                    'symptoms' => 'Follow-up consultation for blood pressure review and medication adjustment.',
                    'ai_triage_note' => 'AI Triage: Routine cardiology follow-up.',
                    'status' => 'pending',
                ]
            );
        }

        if ($medicineDoctor && $patient) {
            Appointment::updateOrCreate(
                [
                    'user_id' => $patient->id,
                    'doctor_id' => $medicineDoctor->id,
                    'appointment_date' => now()->subDays(5)->toDateString(),
                    'appointment_time' => '11:00 AM',
                ],
                [
                    'specialty' => $medicineDoctor->specialty,
                    'doctor_name' => $medicineDoctor->name,
                    'symptoms' => 'Seasonal fever, runny nose, and body aches for 2 days.',
                    'ai_triage_note' => 'AI Triage: Classic viral upper respiratory infection symptoms. Routed to General Medicine.',
                    'consultation_notes' => 'Advised Paracetamol 500mg TDS for 3 days, antihistamines, plenty of fluids, and rest. Patient recovered well.',
                    'status' => 'completed',
                ]
            );
        }
    }
}
