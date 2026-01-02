<?php
use App\Http\Controllers\RegistrationController;

Route::get('/', function () { return view('welcome'); });
Route::post('/register-wifi', [RegistrationController::class, 'store'])->name('register.wifi');
