
<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\HTTp\Request;
use App\Http\Controllers\MakeAppointment;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Technician\JobController as TechnicianJobController;
use App\Http\Middleware\IsAdmin;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/appointment', function () {
    return view('appointment');
})->name('appointment');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Legacy appointment endpoint kept (if used in dashboard)
Route::post('/dashboard/appointment', [MakeAppointment::class, 'createAppointment'])->name('dashboard.appointment');

// Public booking
Route::get('/book', [BookingController::class, 'create'])->name('booking.create');
Route::post('/book', [BookingController::class, 'store'])->name('booking.store');
Route::get('/track', [BookingController::class, 'track'])->name('booking.track');

// Admin area
Route::middleware(['auth', IsAdmin::class])->group(function () {

    Route::get('/admin', [\App\Http\Controllers\Admin\AdminController::class, 'dashboard'])->name('admin.home');


    // Appointments
    Route::get('/admin/appointments', [AdminAppointmentController::class, 'index'])->name('admin.appointments.index');
    Route::get('/admin/appointments/create', [AdminAppointmentController::class, 'create'])->name('admin.appointments.create');
    Route::post('/admin/appointments', [AdminAppointmentController::class, 'store'])->name('admin.appointments.store');
    Route::get('/admin/appointments/{id}', [AdminAppointmentController::class, 'show'])->name('admin.appointments.show');
    Route::post('/admin/appointments/{id}/assign', [AdminAppointmentController::class, 'assign'])->name('admin.appointments.assign');
    Route::post('/admin/appointments/{id}/status', [AdminAppointmentController::class, 'updateStatus'])->name('admin.appointments.status');


    // Workers
    Route::get('/admin/workers', [\App\Http\Controllers\Admin\WorkerController::class, 'index'])->name('admin.workers.index');
    Route::get('/admin/workers/create', [\App\Http\Controllers\Admin\WorkerController::class, 'create'])->name('admin.workers.create');
    Route::post('/admin/workers', [\App\Http\Controllers\Admin\WorkerController::class, 'store'])->name('admin.workers.store');
    Route::get('/admin/workers/{id}/edit', [\App\Http\Controllers\Admin\WorkerController::class, 'edit'])->name('admin.workers.edit');
    Route::patch('/admin/workers/{id}', [\App\Http\Controllers\Admin\WorkerController::class, 'update'])->name('admin.workers.update');
    Route::delete('/admin/workers/{id}', [\App\Http\Controllers\Admin\WorkerController::class, 'destroy'])->name('admin.workers.destroy');


    // Reports
    Route::get('/admin/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('admin.reports.index');

    // Analytics
    Route::get('/admin/analytics', [\App\Http\Controllers\Admin\AnalyticsController::class, 'dashboard'])->name('admin.analytics.dashboard');
    Route::get('/admin/analytics/workers', [\App\Http\Controllers\Admin\AnalyticsController::class, 'workers'])->name('admin.analytics.workers');
});

// Worker auth/register & dashboard
Route::get('/worker/login', [\App\Http\Controllers\Worker\AuthController::class, 'showLogin'])->name('worker.login');
Route::get('/worker/register', [\App\Http\Controllers\Worker\AuthController::class, 'showRegister'])->name('worker.register');
Route::post('/worker/register', [\App\Http\Controllers\Worker\AuthController::class, 'register'])->name('worker.register.store');
Route::post('/worker/login', [\App\Http\Controllers\Worker\AuthController::class, 'login'])->name('worker.login.store');
Route::get('/worker/dashboard', [\App\Http\Controllers\Worker\AuthController::class, 'dashboard'])->middleware('auth')->name('worker.dashboard');



// Technician job routes (protected by technician role)
Route::middleware('auth')->group(function () {
    Route::get('/technician/jobs', [\App\Http\Controllers\Technician\JobController::class, 'index'])->name('technician.jobs.index');
    Route::get('/technician/jobs/{id}', [\App\Http\Controllers\Technician\JobController::class, 'show'])->name('technician.jobs.show');
    Route::post('/technician/jobs/{id}/report', [\App\Http\Controllers\Technician\JobController::class, 'storeReport'])->name('technician.jobs.storeReport');
    Route::post('/technician/jobs/{id}/status', [\App\Http\Controllers\Technician\JobController::class, 'updateStatus'])->name('technician.jobs.status');
});

// Search routes
Route::prefix('search')->name('search.')->group(function () {
    Route::post('/admin', [\App\Http\Controllers\SearchController::class, 'adminSearch'])->name('admin');
    Route::post('/worker', [\App\Http\Controllers\SearchController::class, 'workerSearch'])->name('worker');
    Route::post('/client', [\App\Http\Controllers\SearchController::class, 'clientSearch'])->name('client');
    Route::get('/suggestions', [\App\Http\Controllers\SearchController::class, 'suggestions'])->name('suggestions');
});
