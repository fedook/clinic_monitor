<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\QueueController;
use Illuminate\Support\Facades\Route;

// ======================================================
// AUTH
// ======================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ======================================================
// PROTECTED ROUTES
// ======================================================
Route::middleware('auth')->group(function () {

    // Dashboard - ALL roles
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ======================================================
    // ADMIN ONLY
    // ======================================================
    Route::middleware('role:admin')->group(function () {
        // Doctor management - static routes first
        Route::get('/doctors/create', [DoctorController::class, 'create'])->name('doctors.create');
        Route::post('/doctors', [DoctorController::class, 'store'])->name('doctors.store');
        Route::patch('/doctors/{doctor}/toggle-availability', [DoctorController::class, 'toggleAvailability'])
            ->name('doctors.toggle-availability');
    });

    // ======================================================
    // ALL ROLES - view doctors
    // ======================================================
    Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
    Route::get('/doctors/{doctor}', [DoctorController::class, 'show'])->name('doctors.show');

    // ======================================================
    // ADMIN + RECEPTIONIST ONLY
    // ======================================================
    Route::middleware('role:admin,receptionist')->group(function () {

        // Patient management - static routes first
        Route::get('/patients/create', [PatientController::class, 'create'])->name('patients.create');
        Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');
        Route::get('/patients/{patient}/edit', [PatientController::class, 'edit'])->name('patients.edit');
        Route::patch('/patients/{patient}', [PatientController::class, 'update'])->name('patients.update');
        Route::delete('/patients/{patient}', [PatientController::class, 'destroy'])->name('patients.destroy');

        // Appointment management - static routes first
        Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
        Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
        Route::get('/appointments/{appointment}/edit', [AppointmentController::class, 'edit'])->name('appointments.edit');
        Route::patch('/appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');
        Route::patch('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
        Route::post('/appointments/{appointment}/check-in', [AppointmentController::class, 'checkIn'])->name('appointments.check-in');

        // Queue management
        Route::post('/queue/call-next/{doctor}', [QueueController::class, 'callNext'])->name('queue.call-next');
        Route::patch('/queue/{queue}/done', [QueueController::class, 'markDone'])->name('queue.done');
        Route::patch('/queue/{queue}/skip', [QueueController::class, 'skip'])->name('queue.skip');
    });

    // ======================================================
    // ALL ROLES - view patients
    // ======================================================
    Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
    Route::get('/patients/{patient}', [PatientController::class, 'show'])->name('patients.show');

    // ======================================================
    // ALL ROLES - view appointments
    // ======================================================
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');

    // ======================================================
    // ALL ROLES - view queue
    // ======================================================
    Route::get('/queue', [QueueController::class, 'index'])->name('queue.index');

    // ======================================================
    // ADMIN + RECEPTIONIST + DOCTOR - queue actions
    // ======================================================
    Route::middleware('role:admin,receptionist,doctor')->group(function () {
        Route::post('/queue/call-next/{doctor}', [QueueController::class, 'callNext'])->name('queue.call-next');
        Route::patch('/queue/{queue}/done', [QueueController::class, 'markDone'])->name('queue.done');
        Route::patch('/queue/{queue}/skip', [QueueController::class, 'skip'])->name('queue.skip');
    });
});