<?php

use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ClinicSettingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ConsultationController;

use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::resource('patients', PatientController::class);
    Route::resource('services', ServiceController::class)
        ->except(['show', 'destroy']);

    Route::patch(
        'services/{service}/toggle',
        [ServiceController::class, 'toggle']
    )->name('services.toggle');

    Route::get(
        'appointments/patient-search',
        [AppointmentController::class, 'patientSearch']
    )->name('appointments.patient-search');

    Route::get(
        'appointments/events',
        [AppointmentController::class, 'events']
    )->name('appointments.events');

    Route::resource(
        'appointments',
        AppointmentController::class
    )->except([
        'show',
        'destroy',
    ]);

    Route::get(
        '/settings/clinic',
        [ClinicSettingController::class, 'edit']
    )->name('clinic-settings.edit');

    Route::put(
        '/settings/clinic',
        [ClinicSettingController::class, 'update']
    )->name('clinic-settings.update');

    Route::resource(
        'users',
        UserController::class
    )->except([
        'show',
        'destroy',
    ]);

    Route::patch(
        'users/{user}/toggle',
        [UserController::class, 'toggle']
    )->name('users.toggle');


    Route::get(
        'appointments/{appointment}/consultation/create',
        [ConsultationController::class, 'create']
    )->name('consultations.create');

    Route::post(
        'appointments/{appointment}/consultation',
        [ConsultationController::class, 'store']
    )->name('consultations.store');

    Route::get(
        'consultations/{consultation}',
        [ConsultationController::class, 'show']
    )->name('consultations.show');

    Route::get(
        'consultations/{consultation}/edit',
        [ConsultationController::class, 'edit']
    )->name('consultations.edit');

    Route::put(
        'consultations/{consultation}',
        [ConsultationController::class, 'update']
    )->name('consultations.update');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');

});

require __DIR__.'/auth.php';
