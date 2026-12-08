<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PatientProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\Doctor\DoctorDashboardController;
use App\Http\Controllers\Doctor\DoctorAppointmentController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDoctorController;
use App\Http\Controllers\Admin\AdminAppointmentController;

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
// Role-Aware Dashboard Entry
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
    // Smart AI Specialty Suggester & Assistant
    // ========================================
    Route::get('/ai-assistant', [AiAssistantController::class, 'index'])
        ->name('ai.index');

    Route::post('/ai/suggest-specialty', [AiAssistantController::class, 'suggestSpecialty'])
        ->middleware('throttle:30,1')
        ->name('ai.suggest');

    Route::post('/ai/visit-prep', [AiAssistantController::class, 'visitPrep'])
        ->middleware('throttle:30,1')
        ->name('ai.prep');


    // ========================================
    // Appointment & Telemedicine Booking
    // ========================================
    Route::get('/appointments/create', [AppointmentController::class, 'create'])
        ->name('appointments.create');

    Route::post('/appointments', [AppointmentController::class, 'store'])
        ->name('appointments.store');

    Route::get('/appointments', [AppointmentController::class, 'index'])
        ->name('appointments.index');

    Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])
        ->whereNumber('appointment')
        ->name('appointments.show');

    Route::patch('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])
        ->whereNumber('appointment')
        ->name('appointments.cancel');

    Route::patch('/appointments/{appointment}/complete', [AppointmentController::class, 'complete'])
        ->whereNumber('appointment')
        ->name('appointments.complete');


    // ========================================
    // Patient Profile
    // ========================================
    Route::get('/patient-profile', [PatientProfileController::class, 'show'])
        ->name('patient-profile.show');

    Route::get('/patient-profile/edit', [PatientProfileController::class, 'edit'])
        ->name('patient-profile.edit');

    Route::put('/patient-profile', [PatientProfileController::class, 'update'])
        ->name('patient-profile.update');

});


// ========================================
// Doctor Portal Routes
// ========================================
Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', [DoctorDashboardController::class, 'index'])->name('dashboard');
    Route::patch('/availability', [DoctorDashboardController::class, 'toggleAvailability'])->name('availability');
    Route::get('/appointments', [DoctorAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{appointment}', [DoctorAppointmentController::class, 'show'])
        ->whereNumber('appointment')
        ->name('appointments.show');
    Route::patch('/appointments/{appointment}/status', [DoctorAppointmentController::class, 'updateStatus'])
        ->whereNumber('appointment')
        ->name('appointments.status');
});


// ========================================
// Admin Portal Routes
// ========================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/doctors', [AdminDoctorController::class, 'index'])->name('doctors.index');
    Route::get('/doctors/create', [AdminDoctorController::class, 'create'])->name('doctors.create');
    Route::post('/doctors', [AdminDoctorController::class, 'store'])->name('doctors.store');
    Route::get('/doctors/{doctor}/edit', [AdminDoctorController::class, 'edit'])
        ->whereNumber('doctor')
        ->name('doctors.edit');
    Route::put('/doctors/{doctor}', [AdminDoctorController::class, 'update'])
        ->whereNumber('doctor')
        ->name('doctors.update');
    Route::patch('/doctors/{doctor}/toggle', [AdminDoctorController::class, 'toggle'])
        ->whereNumber('doctor')
        ->name('doctors.toggle');
    Route::delete('/doctors/{doctor}', [AdminDoctorController::class, 'destroy'])
        ->whereNumber('doctor')
        ->name('doctors.destroy');
    Route::get('/appointments', [AdminAppointmentController::class, 'index'])->name('appointments.index');
});


// ========================================
// Authentication Routes
// ========================================
require __DIR__.'/auth.php';
