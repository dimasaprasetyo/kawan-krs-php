<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\Master\CourseController;
use App\Http\Controllers\Master\TuitionRateController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\System\AuditLogController;
use App\Http\Controllers\Transaction\AdvisingNoteController;
use App\Http\Controllers\Transaction\GradeHistoryController;
use App\Http\Controllers\Transaction\StudyPlanController;
use Illuminate\Support\Facades\Route;

// Redirect home to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Autentikasi (Login Email only, Register Mahasiswa only + Rate Limiting)
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:6,1');
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:5,1');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Mahasiswa Portal
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [MahasiswaController::class, 'dashboard'])->name('dashboard');
    Route::post('/nilai', [GradeHistoryController::class, 'store'])->name('nilai.store');
    Route::delete('/nilai/{id}', [GradeHistoryController::class, 'destroy'])->name('nilai.destroy');
    Route::get('/generator', [StudyPlanController::class, 'generator'])->name('generator');
    Route::post('/pilih-paket', [StudyPlanController::class, 'selectPackage'])->name('pilih-paket');
    Route::post('/finalisasi', [StudyPlanController::class, 'finalize'])->name('finalisasi');
});

// Dosen PA Portal
Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/dashboard', [DosenController::class, 'dashboard'])->name('dashboard');
    Route::get('/mahasiswa/{id}', [DosenController::class, 'detailMahasiswa'])->name('mahasiswa.detail');
    Route::post('/mahasiswa/{id}/catatan', [AdvisingNoteController::class, 'store'])->name('catatan.store');
    Route::post('/rencana-studi/{studyPlanId}/approve', [StudyPlanController::class, 'approveByAdvisor'])->name('rencana-studi.approve');
});

// Admin Akademik Portal
Route::middleware(['auth', 'role:admin,superadmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/mata-kuliah', [CourseController::class, 'index'])->name('mata-kuliah');
    Route::post('/mata-kuliah', [CourseController::class, 'store'])->name('mata-kuliah.store');
    Route::put('/mata-kuliah/{id}', [CourseController::class, 'update'])->name('mata-kuliah.update');
    Route::delete('/mata-kuliah/{id}', [CourseController::class, 'destroy'])->name('mata-kuliah.destroy');
    Route::get('/biaya-semester', [TuitionRateController::class, 'index'])->name('biaya-semester');
    Route::post('/biaya-semester', [TuitionRateController::class, 'store'])->name('biaya-semester.store');
    Route::put('/biaya-semester/{id}', [TuitionRateController::class, 'update'])->name('biaya-semester.update');
    Route::delete('/biaya-semester/{id}', [TuitionRateController::class, 'destroy'])->name('biaya-semester.destroy');
    Route::get('/user-management', [AdminController::class, 'userManagement'])->name('user-management');
    Route::post('/user-management', [AdminController::class, 'storeUser'])->name('user-management.store');
    Route::delete('/user-management/{id}', [AdminController::class, 'destroyUser'])->name('user-management.destroy');
});

// Super Administrator Portal
Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/user-management', [SuperAdminController::class, 'userManagement'])->name('user-management');
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs');
});
