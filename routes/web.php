<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Doctor\ExaminationController as DoctorExaminationController;
use App\Http\Controllers\Pharmacist\PrescriptionController as PharmacistPrescriptionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\MedicinePriceController;
use App\Http\Controllers\Doctor\PatientController;
use App\Http\Controllers\LogController;


Route::get('/', fn () => redirect()->route('dashboard'));
Route::get('/dashboard', function () {
    $user = auth()->user();

    if (!$user) {
        return redirect()->route('login');
    }

    // kalau kamu mau dashboard khusus per role:
    if ($user->isDoctor()) {
        // dd('masok');
        return redirect()->route('doctor.dashboard');
    }

    if ($user->isPharmacist()) {
        return redirect()->route('pharmacy.dashboard');
    }

    abort(403);
})->middleware('auth')->name('dashboard');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    Route::get('/examinations', [DoctorExaminationController::class, 'index'])->name('examinations.index');
    Route::get('/examinations/create', [DoctorExaminationController::class, 'create'])->name('examinations.create');
    Route::post('/examinations', [DoctorExaminationController::class, 'store'])->name('examinations.store');
    Route::get('/examinations/{examination}/edit', [DoctorExaminationController::class, 'edit'])->name('examinations.edit');
    Route::put('/examinations/{examination}', [DoctorExaminationController::class, 'update'])->name('examinations.update');
    
    Route::get('/medicines', [MedicineController::class, 'index'])->name('medicines.index');
    Route::post('/examinations/{examination}/release', [DoctorExaminationController::class, 'release'])->name('examinations.release');

    Route::resource('/patients', PatientController::class)->except(['show']);
});

Route::middleware(['auth', 'role:pharmacist'])->prefix('pharmacy')->name('pharmacy.')->group(function () {
    Route::view('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/prescriptions', [PharmacistPrescriptionController::class, 'index'])->name('prescriptions.index');
    Route::post('/prescriptions/{prescription}/pay', [PharmacistPrescriptionController::class, 'pay'])->name('prescriptions.pay');
    Route::get('/prescriptions/{prescription}/receipt', [PharmacistPrescriptionController::class, 'receipt'])->name('prescriptions.receipt');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/medicines', [MedicineController::class, 'index'])->name('medicines.index');
    Route::post('/medicines/sync', [MedicineController::class, 'sync'])->name('medicines.sync');
    Route::get('/medicines/{medicine}', [MedicineController::class, 'show'])->name('medicines.show');
    Route::get('/medicines/{medicine}/unit-price', [MedicinePriceController::class, 'show'])->name('medicines.unit_price');
    Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
});