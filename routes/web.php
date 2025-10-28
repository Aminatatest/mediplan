<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PatientAppointmentController;
use App\Http\Controllers\DoctorProfileController;
use App\Http\Controllers\DoctorPlanningController;
use App\Http\Controllers\DoctorAvailabilityController;
use App\Http\Controllers\Admin\DoctorAdminController;
use App\Http\Controllers\Admin\SpecialtyController;

// Page d'accueil -> catalogue
Route::get('/', fn () => redirect()->route('doctors.index'));

// Catalogue public
Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
Route::get('/doctors/{doctor}', [DoctorController::class, 'show'])->name('doctors.show');

// Réservation (patients/admin uniquement)
Route::middleware(['auth','role:patient,admin'])->group(function () {
    Route::post('/doctors/{doctor}/appointments', [AppointmentController::class, 'store'])
        ->name('appointments.store');
});

// Espace médecin
Route::middleware(['auth','role:doctor,admin'])->prefix('doctor')->name('doctor.')->group(function () {
    // Profil
    Route::get('/profile', [DoctorProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [DoctorProfileController::class, 'update'])->name('profile.update');

    // Disponibilités CRUD
    Route::get('/availabilities', [DoctorAvailabilityController::class,'index'])->name('availabilities.index');
    Route::get('/availabilities/create', [DoctorAvailabilityController::class,'create'])->name('availabilities.create');
    Route::post('/availabilities', [DoctorAvailabilityController::class,'store'])->name('availabilities.store');
    Route::get('/availabilities/{availability}/edit', [DoctorAvailabilityController::class,'edit'])->name('availabilities.edit');
    Route::put('/availabilities/{availability}', [DoctorAvailabilityController::class,'update'])->name('availabilities.update');
    Route::delete('/availabilities/{availability}', [DoctorAvailabilityController::class,'destroy'])->name('availabilities.destroy');

    // Planning en lot
    Route::get('/planning/bulk', [DoctorPlanningController::class, 'create'])->name('planning.bulk.create');
    Route::post('/planning/bulk', [DoctorPlanningController::class, 'store'])->name('planning.bulk.store');
});

// Espace patient
Route::middleware(['auth','role:patient,admin'])->prefix('patient')->name('patient.')->group(function () {
    Route::get('/appointments', [PatientAppointmentController::class,'index'])->name('appointments.index');
    Route::post('/appointments/{appointment}/cancel', [PatientAppointmentController::class,'cancel'])->name('appointments.cancel');
    Route::post('/appointments/{appointment}/reschedule', [PatientAppointmentController::class,'reschedule'])->name('appointments.reschedule');
});

// Admin
Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/doctors', [DoctorAdminController::class,'index'])->name('doctors.index');
    Route::patch('/doctors/{doctor}/toggle', [DoctorAdminController::class,'toggle'])->name('doctors.toggle');

    Route::resource('specialties', SpecialtyController::class)->except('show');
});

// Hub de redirection par rôle après login
Route::get('/redirect', function () {
    $u = auth()->user();
    if (!$u) return redirect()->route('login');

    return match ($u->role) {
        'doctor'  => redirect()->route('doctor.availabilities.index'),
        'patient' => redirect()->route('patient.appointments.index'),
        'admin'   => redirect()->route('admin.doctors.index'),
        default   => redirect()->route('doctors.index'),
    };
})->middleware('auth')->name('role.redirect');

// Corrige /home pour éviter 404
Route::get('/home', fn () => redirect()->route('role.redirect'))->middleware('auth');

// Auth routes (laravel/ui ou breeze/jetstream selon ton scaffolding)
Auth::routes();