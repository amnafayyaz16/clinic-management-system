<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;


/*
|--------------------------------------------------------------------------
| Welcome
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});


/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');


/*
|--------------------------------------------------------------------------
| Patients
|--------------------------------------------------------------------------
*/

Route::resource('patients', PatientController::class);


/*
|--------------------------------------------------------------------------
| Doctors
|--------------------------------------------------------------------------
*/

Route::resource('doctors', DoctorController::class);


/*
|--------------------------------------------------------------------------
| Appointments
|--------------------------------------------------------------------------
*/

Route::resource('appointments', AppointmentController::class);


/*
|--------------------------------------------------------------------------
| Appointment Status Update
|--------------------------------------------------------------------------
*/

Route::patch(
    '/appointments/{appointment}/status',
    [AppointmentController::class, 'updateStatus']
)->name('appointments.updateStatus');