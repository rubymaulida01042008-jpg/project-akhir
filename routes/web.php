<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ViolationCategoryController;
use App\Http\Controllers\ViolationController;
use App\Http\Controllers\ViolationNotificationController;
use App\Http\Controllers\WarningLetterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\OsisReportController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\AppreciationController;
use App\Http\Controllers\WhatsappHistoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\WhatsAppTestController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.attempt');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::get('/dashboard', [DashboardController::class, 'redirectByRole'])
        ->name('dashboard');

    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('admin.dashboard');

    Route::get('/counselor/dashboard', [DashboardController::class, 'counselor'])
        ->middleware('role:counselor')
        ->name('counselor.dashboard');

    Route::get('/staff/dashboard', [DashboardController::class, 'staff'])
        ->middleware('role:staff')
        ->name('staff.dashboard');

    Route::get('/osis/dashboard', [DashboardController::class, 'osis'])
        ->middleware('role:osis')
        ->name('osis.dashboard');

    // DATA PESERTA DIDIK
    Route::get('/students', [StudentController::class, 'index'])
        ->middleware('role:admin,staff,counselor')
        ->name('students.index');

    // DETAIL KELAS
    Route::get('/classrooms/{classroom}', [ClassroomController::class, 'show'])
        ->whereNumber('classroom')
        ->middleware('role:admin,staff,counselor')
        ->name('classrooms.show');

    // PENGELOLAAN KELAS DAN SISWA
    Route::middleware('role:admin,staff')->group(function () {

        Route::resource('classrooms', ClassroomController::class)
            ->except(['show']);

        Route::resource('students', StudentController::class)
            ->except(['index', 'show']);
    });

    // PENGELOLAAN GURU
    Route::middleware('role:admin')->group(function () {
        Route::resource('teachers', TeacherController::class)
            ->except(['show']);
    });

    // FITUR ADMIN DAN GURU BK
    Route::middleware('role:admin,counselor')->group(function () {

        // MONITORING
        Route::get('/monitoring', [MonitoringController::class, 'index'])
            ->name('monitoring.index');

        // APRESIASI
        Route::get('/appreciation', [AppreciationController::class, 'index'])
            ->name('appreciation.index');

        // RIWAYAT WHATSAPP
        Route::get('/whatsapp-history', [WhatsappHistoryController::class, 'index'])
            ->name('whatsapp-history.index');

        // LAPORAN
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        // EXPORT EXCEL
        Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])
            ->name('reports.export.excel');

        // EXPORT PDF
        Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])
            ->name('reports.export.pdf');

        // KATEGORI PELANGGARAN
        Route::resource('violation-categories', ViolationCategoryController::class)
            ->except(['show']);

        // DATA PELANGGARAN
        Route::resource('violations', ViolationController::class)
            ->except(['show']);

        // PRATINJAU NOTIFIKASI WALI SISWA
        Route::get(
            '/violations/{violation}/notification-preview',
            [ViolationNotificationController::class, 'preview']
        )->name('violations.notification-preview');

        // SURAT PERINGATAN
        Route::get('/warning-letters', [WarningLetterController::class, 'index'])
            ->name('warning-letters.index');

        Route::post('/warning-letters', [WarningLetterController::class, 'store'])
            ->name('warning-letters.store');

        Route::get('/warning-letters/{warningLetter}/print', [WarningLetterController::class, 'print'])
            ->name('warning-letters.print');

        // VERIFIKASI LAPORAN OSIS
        Route::get('/osis-reports/review', [OsisReportController::class, 'review'])
            ->name('osis-reports.review');

        Route::post('/osis-reports/{osisReport}/verify', [OsisReportController::class, 'verify'])
            ->name('osis-reports.verify');

        // TES WHATSAPP
        Route::get('/whatsapp-test', [WhatsAppTestController::class, 'index'])
            ->name('whatsapp-test.index');

        Route::post('/whatsapp-test', [WhatsAppTestController::class, 'send'])
            ->middleware('throttle:3,1')
            ->name('whatsapp-test.send');
    });

    // FITUR LAPORAN OSIS
    Route::middleware('role:osis')->group(function () {

        Route::get('/osis-reports', [OsisReportController::class, 'index'])
            ->name('osis-reports.index');

        Route::get('/osis-reports/create', [OsisReportController::class, 'create'])
            ->name('osis-reports.create');

        Route::post('/osis-reports', [OsisReportController::class, 'store'])
            ->name('osis-reports.store');
    });
});