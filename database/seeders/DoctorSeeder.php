<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            [
                'user_email' => 'ahad@shebadoc.com',
                'name' => 'Dr. Ahad Islam',
                'specialty' => 'General Medicine',
                'qualification' => 'MBBS, FCPS (Medicine)',
                'experience_years' => 9,
                'consultation_fee' => 500,
                'bio' => 'Senior general physician specializing in acute illnesses, chronic lifestyle disorders, and routine medical management.',
                'phone' => '01700000001',
                'is_available' => true,
            ],
            [
                'user_email' => 'doctor@shebadoc.com', // Primary demo doctor login
                'name' => 'Dr. Anisur Rahman',
                'specialty' => 'Cardiology',
                'qualification' => 'MBBS, MD (Cardiology), FCPS',
                'experience_years' => 12,
                'consultation_fee' => 800,
                'bio' => 'Consultant cardiologist focused on hypertension, ischemic heart disease, preventive cardiology, and ECG evaluations.',
                'phone' => '01700000002',
                'is_available' => true,
            ],
            [
                'user_email' => 'minhaz@shebadoc.com',
                'name' => 'Dr. Minhaz Ahmed',
                'specialty' => 'Dermatology',
                'qualification' => 'MBBS, DDV, FCPS (Dermatology)',
                'experience_years' => 7,
                'consultation_fee' => 600,
                'bio' => 'Skin, allergy, and venereology specialist experienced in clinical dermatology, eczema, acne, and cutaneous infections.',
                'phone' => '01700000003',
                'is_available' => true,
            ],
            [
                'user_email' => 'hafiz@shebadoc.com',
                'name' => 'Dr. Hafiz Karim',
                'specialty' => 'Neurology',
                'qualification' => 'MBBS, MD (Neurology)',
                'experience_years' => 11,
                'consultation_fee' => 1000,
                'bio' => 'Specialist neurologist handling chronic headaches, migraines, neuropathies, stroke management, and sleep disorders.',
                'phone' => '01700000004',
                'is_available' => true,
            ],
            [
                'user_email' => 'zubaida@shebadoc.com',
                'name' => 'Dr. Zubaida Hasan',
                'specialty' => 'Pediatrics',
                'qualification' => 'MBBS, DCH, FCPS (Pediatrics)',
                'experience_years' => 8,
                'consultation_fee' => 700,
                'bio' => 'Experienced pediatrician offering child healthcare, growth monitoring, childhood allergies, and pediatric infectious care.',
                'phone' => '01700000005',
                'is_available' => true,
            ],
            [
                'user_email' => 'tariqul@shebadoc.com',
                'name' => 'Dr. Tariqul Alam',
                'specialty' => 'Orthopedics',
                'qualification' => 'MBBS, MS (Orthopedics)',
                'experience_years' => 10,
                'consultation_fee' => 800,
                'bio' => 'Orthopedic surgeon with extensive clinical focus on joint pain, arthritis, spinal care, and sports trauma rehabilitation.',
                'phone' => '01700000006',
                'is_available' => true,
            ],
            [
                'user_email' => 'nasreen@shebadoc.com',
                'name' => 'Dr. Nasreen Sultana',
                'specialty' => 'ENT',
                'qualification' => 'MBBS, DLO, FCPS (ENT)',
                'experience_years' => 9,
                'consultation_fee' => 650,
                'bio' => 'Ear, Nose & Throat specialist diagnosing hearing conditions, sinusitis, allergic rhinitis, tonsillitis, and voice issues.',
                'phone' => '01700000007',
                'is_available' => true,
            ],
            [
                'user_email' => 'farhana@shebadoc.com',
                'name' => 'Dr. Farhana Yasmin',
                'specialty' => 'Mental Health',
                'qualification' => 'MBBS, MD (Psychiatry)',
                'experience_years' => 6,
                'consultation_fee' => 750,
                'bio' => 'Compassionate psychiatrist providing support for anxiety, depression, stress management, and psychological wellness.',
                'phone' => '01700000008',
                'is_available' => true,
            ],
            [
                'user_email' => 'shireen@shebadoc.com',
                'name' => 'Dr. Shireen Parveen',
                'specialty' => 'Gynecology',
                'qualification' => 'MBBS, FCPS (OBGYN), MS',
                'experience_years' => 13,
                'consultation_fee' => 900,
                'bio' => 'Senior consultant gynecologist & obstetrician advising on maternal health, hormonal disorders, and women healthcare.',
                'phone' => '01700000009',
                'is_available' => true,
            ],
        ];

        foreach ($doctors as $doctorData) {
            $userEmail = $doctorData['user_email'];
            unset($doctorData['user_email']);

            // Create or update doctor user account
            $user = User::updateOrCreate(
                ['email' => $userEmail],
                [
                    'name' => $doctorData['name'],
                    'password' => bcrypt('password123'),
                    'role' => 'doctor',
                    'email_verified_at' => now(),
                ]
            );

            $doctorData['user_id'] = $user->id;

            Doctor::updateOrCreate(
                ['phone' => $doctorData['phone']],
                $doctorData
            );
        }
    }
}


