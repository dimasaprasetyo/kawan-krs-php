<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdvisorController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Master\CourseController;
use App\Http\Controllers\Master\TuitionRateController;
use App\Http\Controllers\StudentController;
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

// Authentication (Email Login, Student-Only Registration + Rate Limiting)
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:6,1');
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:5,1');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Student Portal
Route::middleware(['auth', 'role:mahasiswa'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::post('/grades', [GradeHistoryController::class, 'store'])->name('grades.store');
    Route::delete('/grades/{id}', [GradeHistoryController::class, 'destroy'])->name('grades.destroy');
    Route::get('/generator', [StudyPlanController::class, 'generator'])->name('generator');
    Route::post('/select-package', [StudyPlanController::class, 'selectPackage'])->name('select-package');
    Route::post('/finalize', [StudyPlanController::class, 'finalize'])->name('finalize');
});

// Academic Advisor Portal
Route::middleware(['auth', 'role:dosen'])->prefix('advisor')->name('advisor.')->group(function () {
    Route::get('/dashboard', [AdvisorController::class, 'dashboard'])->name('dashboard');
    Route::get('/students/{id}', [AdvisorController::class, 'studentDetail'])->name('students.detail');
    Route::post('/students/{id}/notes', [AdvisingNoteController::class, 'store'])->name('notes.store');
    Route::post('/study-plans/{studyPlanId}/approve', [StudyPlanController::class, 'approveByAdvisor'])->name('study-plans.approve');
});

// Academic Admin Portal
Route::middleware(['auth', 'role:admin,superadmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/courses', [CourseController::class, 'index'])->name('courses');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::put('/courses/{id}', [CourseController::class, 'update'])->name('courses.update');
    Route::delete('/courses/{id}', [CourseController::class, 'destroy'])->name('courses.destroy');
    Route::get('/tuition-rates', [TuitionRateController::class, 'index'])->name('tuition-rates');
    Route::post('/tuition-rates', [TuitionRateController::class, 'store'])->name('tuition-rates.store');
    Route::put('/tuition-rates/{id}', [TuitionRateController::class, 'update'])->name('tuition-rates.update');
    Route::delete('/tuition-rates/{id}', [TuitionRateController::class, 'destroy'])->name('tuition-rates.destroy');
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
