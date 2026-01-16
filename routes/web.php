<?php

use App\Http\Controllers\Auth\StudentSessionController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\SchoolProfileController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ExtracurricularController;
use App\Http\Controllers\StudentExtracurricularController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ReportCardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $user = auth()->user();
    if ($user?->role === 'student') {
        return redirect()->route('student.dashboard');
    }

    if ($user) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login/student', [StudentSessionController::class, 'create'])->name('student.login');
    Route::post('/login/student', [StudentSessionController::class, 'store'])->name('student.login.store');
});

Route::middleware(['auth', 'role:admin,guru'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/scan', [ScanController::class, 'show']);
    Route::post('/scan', [ScanController::class, 'store']);
    Route::post('/attendance/manual', [ScanController::class, 'manualStore']);

    Route::get('/students', [StudentController::class, 'index']);
    Route::post('/students', [StudentController::class, 'store']);
    Route::post('/students/generate-accounts', [StudentController::class, 'generateAccounts']);
    Route::get('/students/{student}/edit', [StudentController::class, 'edit']);
    Route::put('/students/{student}', [StudentController::class, 'update']);
    Route::delete('/students/{student}', [StudentController::class, 'destroy']);
    Route::get('/students/{student}/card', [StudentController::class, 'card']);

    Route::get('/classes', [ClassController::class, 'index']);
    Route::post('/classes', [ClassController::class, 'store']);
    Route::get('/classes/{classRoom}/edit', [ClassController::class, 'edit']);
    Route::put('/classes/{classRoom}', [ClassController::class, 'update']);
    Route::delete('/classes/{classRoom}', [ClassController::class, 'destroy']);

    Route::get('/teachers', [TeacherController::class, 'index']);
    Route::post('/teachers', [TeacherController::class, 'store']);
    Route::get('/teachers/{teacher}/edit', [TeacherController::class, 'edit']);
    Route::put('/teachers/{teacher}', [TeacherController::class, 'update']);
    Route::delete('/teachers/{teacher}', [TeacherController::class, 'destroy']);

    Route::get('/reports', [ReportController::class, 'index']);
    Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf']);
    Route::get('/reports/export/excel', [ReportController::class, 'exportExcel']);

    Route::get('/subjects', [SubjectController::class, 'index']);
    Route::post('/subjects', [SubjectController::class, 'store']);
    Route::get('/subjects/{subject}/edit', [SubjectController::class, 'edit']);
    Route::put('/subjects/{subject}', [SubjectController::class, 'update']);
    Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy']);

    Route::get('/grades', [GradeController::class, 'index']);
    Route::post('/grades', [GradeController::class, 'store']);

    Route::get('/report-cards', [ReportCardController::class, 'index']);
    Route::get('/report-cards/student/{student}', [ReportCardController::class, 'student']);
    Route::get('/report-cards/student/{student}/print', [ReportCardController::class, 'print']);
    Route::get('/report-cards/class/{classRoom}', [ReportCardController::class, 'classRecap']);

    Route::get('/school-profile', [SchoolProfileController::class, 'edit']);
    Route::put('/school-profile', [SchoolProfileController::class, 'update']);

    Route::get('/extracurriculars', [ExtracurricularController::class, 'index']);
    Route::post('/extracurriculars', [ExtracurricularController::class, 'store']);
    Route::get('/extracurriculars/{extracurricular}/edit', [ExtracurricularController::class, 'edit']);
    Route::put('/extracurriculars/{extracurricular}', [ExtracurricularController::class, 'update']);
    Route::delete('/extracurriculars/{extracurricular}', [ExtracurricularController::class, 'destroy']);

    Route::get('/student-extracurriculars', [StudentExtracurricularController::class, 'index']);
    Route::post('/student-extracurriculars', [StudentExtracurricularController::class, 'store']);
});

Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');
    Route::post('/student/logout', [StudentSessionController::class, 'destroy'])->name('student.logout');
});

require __DIR__.'/auth.php';
