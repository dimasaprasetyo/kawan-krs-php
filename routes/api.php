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
| Menggunakan middleware 'web' + 'auth' agar dapat diakses langsung oleh
| Blade frontend (session auth) maupun disiapkan untuk SPA/mobile client.
*/

Route::middleware(['web', 'auth'])->name('api.')->group(function () {
    // Mahasiswa API
    Route::middleware('role:mahasiswa')->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/study-plans', [StudyPlanController::class, 'apiIndex'])->name('study-plans');
        Route::get('/grade-histories', [GradeHistoryController::class, 'apiIndex'])->name('grade-histories');
        Route::post('/generate-paket', [StudyPlanController::class, 'generatePaketApi'])->name('generate-paket');
        Route::post('/simulasi-ipk', [StudyPlanController::class, 'simulasiIpkApi'])->name('simulasi-ipk');
    });

    // Dosen PA API
    Route::middleware('role:dosen')->prefix('dosen')->name('dosen.')->group(function () {
        Route::get('/mahasiswa/{studentId}/catatan', [AdvisingNoteController::class, 'apiIndex'])->name('catatan');
    });

    // Admin Akademik API
    Route::middleware('role:admin,superadmin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboardApi'])->name('dashboard');
        Route::get('/mata-kuliah', [CourseController::class, 'apiIndex'])->name('mata-kuliah');
        Route::get('/biaya-semester', [TuitionRateController::class, 'apiIndex'])->name('biaya-semester');
        Route::get('/users', [AdminController::class, 'apiUsers'])->name('users');
    });

    // Super Administrator API
    Route::middleware('role:superadmin')->prefix('superadmin')->name('superadmin.')->group(function () {
        Route::get('/dashboard', [SuperAdminController::class, 'dashboardApi'])->name('dashboard');
        Route::get('/audit-logs', [AuditLogController::class, 'apiIndex'])->name('audit-logs');
    });
});
