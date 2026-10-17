
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PatientProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;

// ========================================
// Sheba Doc Homepage
// ========================================
Route::get('/', function () {
    return view('home');
})->name('home');


// ========================================
// Doctor Management (Public Routes)
// ========================================

// Display all available doctors
Route::get('/doctors', [DoctorController::class, 'index'])
    ->name('doctors.index');

// Display a single doctor's details
Route::get('/doctors/{doctor}', [DoctorController::class, 'show'])
    ->whereNumber('doctor')
    ->name('doctors.show');


// ========================================
// Patient Dashboard
// ========================================
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


// ========================================
// Authenticated User Routes
// ========================================
Route::middleware('auth')->group(function () {

    // User Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    // ========================================
    // Appointment Booking
    // ========================================

    // Create appointment
    Route::get('/appointments/create', [AppointmentController::class, 'create'])
        ->name('appointments.create');

    // Store appointment
    Route::post('/appointments', [AppointmentController::class, 'store'])
        ->name('appointments.store');

    // My appointments
    Route::get('/appointments', [AppointmentController::class, 'index'])
        ->name('appointments.index');

    // Appointment details
    Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])
        ->whereNumber('appointment')
        ->name('appointments.show');

    // Cancel pending appointment
    Route::patch('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])
        ->whereNumber('appointment')
        ->name('appointments.cancel');


    // ========================================
    // Patient Profile
    // ========================================

    // View patient profile
    Route::get('/patient-profile', [PatientProfileController::class, 'show'])
        ->name('patient-profile.show');

    // Edit patient profile
    Route::get('/patient-profile/edit', [PatientProfileController::class, 'edit'])
        ->name('patient-profile.edit');

    // Update patient profile
    Route::put('/patient-profile', [PatientProfileController::class, 'update'])
        ->name('patient-profile.update');

});


// ========================================
// Authentication Routes
// Login, Register, Logout, Password Reset
// ========================================
require __DIR__.'/auth.php';
