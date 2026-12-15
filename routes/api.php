<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Master\CourseController;
use App\Http\Controllers\Master\TuitionRateController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\System\AuditLogController;
use App\Http\Controllers\Transaction\AdvisingNoteController;
use App\Http\Controllers\Transaction\GradeHistoryController;
use App\Http\Controllers\Transaction\StudyPlanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (Prefix: /api)
|--------------------------------------------------------------------------
| Uses 'web' + 'auth' middleware for seamless session-authenticated
| frontend requests while remaining ready for external SPA/mobile clients.
*/

Route::middleware(['web', 'auth'])->name('api.')->group(function () {
    // Student API
    Route::middleware('role:mahasiswa')->prefix('student')->name('student.')->group(function () {
        Route::get('/study-plans', [StudyPlanController::class, 'apiIndex'])->name('study-plans');
        Route::get('/grade-histories', [GradeHistoryController::class, 'apiIndex'])->name('grade-histories');
        Route::post('/generate-packages', [StudyPlanController::class, 'generatePackagesApi'])->name('generate-packages');
        Route::post('/simulate-gpa', [StudyPlanController::class, 'simulateGpaApi'])->name('simulate-gpa');
    });

    // Academic Advisor API
    Route::middleware('role:dosen')->prefix('advisor')->name('advisor.')->group(function () {
        Route::get('/students/{studentId}/notes', [AdvisingNoteController::class, 'apiIndex'])->name('notes');
    });

    // Academic Admin API
    Route::middleware('role:admin,superadmin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboardApi'])->name('dashboard');
        Route::get('/courses', [CourseController::class, 'apiIndex'])->name('courses');
        Route::get('/tuition-rates', [TuitionRateController::class, 'apiIndex'])->name('tuition-rates');
        Route::get('/users', [AdminController::class, 'apiUsers'])->name('users');
    });

    // Super Administrator API
    Route::middleware('role:superadmin')->prefix('superadmin')->name('superadmin.')->group(function () {
        Route::get('/dashboard', [SuperAdminController::class, 'dashboardApi'])->name('dashboard');
        Route::get('/audit-logs', [AuditLogController::class, 'apiIndex'])->name('audit-logs');
    });
});
