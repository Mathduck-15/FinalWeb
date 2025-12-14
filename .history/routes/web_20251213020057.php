<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\HTTp\Request;
use App\Http\Controllers\MakeAppointment;
use App\Http\Middleware\IsAdmin;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';





  
Route::post('/dashboard/appointment', [MakeAppointment::class, 'createAppointment'])
->name('dashboard.appointment');


Route::get('/admin', function () {
    return view('admin.dashboard'); // your admin view
})->middleware(['auth', IsAdmin::class]);
  