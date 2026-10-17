<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            [
                'name' => 'Dr. Anisur Rahman',
                'specialty' => 'Cardiology',
                'qualification' => 'MBBS, MD (Cardiology)',
                'experience_years' => 8,
                'consultation_fee' => 500,
                'bio' => 'Anisur Rahman cardiology profile for testing the Sheba Doc platform.',
                'phone' => '01700000001',
                'is_available' => true,
            ],
            [
                'name' => 'Dr. Minhaz Ahmed',
                'specialty' => 'Dermatology',
                'qualification' => 'MBBS, DDV',
                'experience_years' => 6,
                'consultation_fee' => 600,
                'bio' => 'Minhaz dermatology profile for testing the Sheba Doc platform.',
                'phone' => '01700000002',
                'is_available' => true,
            ],
            [
                'name' => 'Dr. Hafiz Karim',
                'specialty' => 'Neurology',
                'qualification' => 'MBBS, MD (Neurology)',
                'experience_years' => 10,
                'consultation_fee' => 1000,
                'bio' => 'Hafiz neurology profile for testing the Sheba Doc platform.',
                'phone' => '01700000003',
                'is_available' => true,
            ],
            [
                'name' => 'Dr. Ahad Islam',
                'specialty' => 'Medicine',
                'qualification' => 'MBBS, FCPS (Medicine)',
                'experience_years' => 5,
                'consultation_fee' => 500,
                'bio' => 'Ahad medicine profile for testing the Sheba Doc platform.',
                'phone' => '01700000004',
                'is_available' => true,
            ],
            [
                'name' => 'Dr. Zubaida Hasan',
                'specialty' => 'Pediatrics',
                'qualification' => 'MBBS, DCH',
                'experience_years' => 7,
                'consultation_fee' => 700,
                'bio' => 'Zubaida pediatric profile for testing the Sheba Doc platform.',
                'phone' => '01700000005',
                'is_available' => true,
            ],
        ];

        foreach ($doctors as $doctorData) {
            Doctor::firstOrCreate(
                ['phone' => $doctorData['phone']],
                $doctorData
            );
        }
    }
}
