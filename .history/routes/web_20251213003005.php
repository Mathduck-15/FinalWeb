<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\HTTp\Request;
use App\Http\Controllers\MakeAppointment;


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



Route::get("/dashboard/appointment", function(){
    return view('appointment');
  });



  
  Route::post('/appointment', [AppointmentController::class, 'MakeAppointment'])->name('make.appointment');
  
  Route::post('/dashboard/appointment', function (Request $request) {
      $service = $request->input('service');
      return view('appointment', ['service' => $service]);
  })->name('dashboard.appointment');