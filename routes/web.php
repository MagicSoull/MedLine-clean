<?php

use Illuminate\Support\Facades\Route;

use App\Livewire\AdminAppointments;
use App\Livewire\PatientAppointments;

Route::view('/', 'welcome')->name('home');
Route::get('/dashboard', fn () => redirect()->route(auth()->user()->role === 'admin' ? 'clinic.admin' : 'clinic.patient'))
    ->middleware('auth')->name('dashboard');
Route::livewire('/appointments', PatientAppointments::class)->middleware(['auth', 'clinic-role:patient'])->name('clinic.patient');
Route::livewire('/admin/appointments', AdminAppointments::class)->middleware(['auth', 'clinic-role:admin'])->name('clinic.admin');

require __DIR__.'/settings.php';
