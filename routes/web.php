<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ForecastController;
use App\Http\Controllers\Instructor\AssessmentController;
use App\Http\Controllers\Instructor\CategoryController;
use App\Http\Controllers\Instructor\DashboardController as InstructorDashboard;
use App\Http\Controllers\Instructor\GradebookController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Student\DashboardController as StudentDashboard;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ── Authentication ────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'showLanding'])->name('landing');
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ── Admin Routes ──────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:system_admin,admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // User management
    Route::resource('users', UserController::class);
    Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

    // Subject management
    Route::resource('subjects', SubjectController::class);
    Route::post('subjects/{subject}/enroll', [SubjectController::class, 'enrollStudents'])->name('subjects.enroll');

    // Forecasting
    Route::get('/forecasts', [ForecastController::class, 'adminIndex'])->name('forecasts.index');
    Route::post('/forecasts/run-batch', [ForecastController::class, 'runBatch'])->name('forecasts.run-batch');
});

// ── Dean Routes ───────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:dean'])->prefix('dean')->name('dean.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Dean\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/faculty', [\App\Http\Controllers\Dean\AcademicController::class, 'faculty'])->name('faculty');
    Route::get('/subjects', [\App\Http\Controllers\Dean\AcademicController::class, 'subjects'])->name('subjects');
    Route::get('/students', [\App\Http\Controllers\Dean\AcademicController::class, 'students'])->name('students');
    Route::get('/forecasts', [ForecastController::class, 'deanIndex'])->name('forecasts.index');

    // Subject Approval Workflow
    Route::get('/approvals', [\App\Http\Controllers\Dean\AcademicController::class, 'approvals'])->name('approvals');
    Route::post('/subjects/{subject}/approve', [\App\Http\Controllers\Dean\AcademicController::class, 'approveSubject'])->name('subjects.approve');
    Route::post('/subjects/{subject}/return', [\App\Http\Controllers\Dean\AcademicController::class, 'returnSubject'])->name('subjects.return');
    Route::post('/subjects/{subject}/reject', [\App\Http\Controllers\Dean\AcademicController::class, 'rejectSubject'])->name('subjects.reject');
});

// ── Department Head Routes ────────────────────────────────────────────────
Route::middleware(['auth', 'role:department_head'])->prefix('dept-head')->name('dept-head.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DeptHead\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/subjects', [\App\Http\Controllers\DeptHead\SubjectController::class, 'index'])->name('subjects.index');
    Route::post('/subjects', [\App\Http\Controllers\DeptHead\SubjectController::class, 'store'])->name('subjects.store');
    Route::put('/subjects/{subject}', [\App\Http\Controllers\DeptHead\SubjectController::class, 'update'])->name('subjects.update');
    Route::get('/students', [\App\Http\Controllers\DeptHead\DashboardController::class, 'students'])->name('students');
    Route::get('/forecasts', [ForecastController::class, 'deptHeadIndex'])->name('forecasts.index');
});

// ── Instructor Routes ─────────────────────────────────────────────────────
Route::middleware(['auth', 'role:instructor'])->prefix('instructor')->name('instructor.')->group(function () {
    Route::get('/dashboard', [InstructorDashboard::class, 'index'])->name('dashboard');

    // Gradebook
    Route::get('/gradebook/{subject}', [GradebookController::class, 'show'])->name('gradebook.show');
    Route::post('/gradebook/{subject}/grades', [GradebookController::class, 'store'])->name('gradebook.store');
    Route::put('/gradebook/grade/{grade}', [GradebookController::class, 'update'])->name('gradebook.update');
    Route::get('/gradebook/{subject}/export', [GradebookController::class, 'export'])->name('gradebook.export');
    Route::post('/gradebook/{subject}/compute-summaries', [GradebookController::class, 'computeSummaries'])->name('gradebook.compute-summaries');
    Route::get('/gradebook/{subject}/import/template', [GradebookController::class, 'template'])->name('gradebook.import-template');
    Route::post('/gradebook/{subject}/import', [GradebookController::class, 'import'])->name('gradebook.import');

    // Assessments
    Route::resource('subjects.assessments', AssessmentController::class)->shallow();

    // Assessment Categories (AJAX CRUD)
    Route::post('/subjects/{subject}/categories', [CategoryController::class, 'store'])->name('subjects.categories.store');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Forecasting
    Route::get('/forecasts/{subject}', [ForecastController::class, 'instructorIndex'])->name('forecasts.index');
    Route::post('/forecasts/{subject}/run', [ForecastController::class, 'runForSubject'])->name('forecasts.run');

    // Student profile drill-down
    Route::get('/students/{student}/profile', [GradebookController::class, 'studentProfile'])->name('students.profile');
});

// ── Reports (all authenticated roles) ────────────────────────────────────
Route::middleware('auth')->prefix('reports')->name('reports.')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('index');
    Route::get('/export/{type}', [ReportController::class, 'export'])->name('export');
});

// ── Student Routes ────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboard::class, 'index'])->name('dashboard');
    Route::get('/grades/{subject}', [StudentDashboard::class, 'subjectGrades'])->name('grades.subject');
    Route::get('/forecast', [StudentDashboard::class, 'forecast'])->name('forecast');
    Route::get('/profile', [StudentDashboard::class, 'profile'])->name('profile');
});

// ── Shared: Notifications ─────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
});

// ── Role-based redirect after login ──────────────────────────────────────
Route::get('/dashboard', function () {
    $user = auth()->user();

    return match ($user->role) {
        'system_admin', 'admin' => redirect()->route('admin.dashboard'),
        'dean'                  => redirect()->route('dean.dashboard'),
        'department_head'       => redirect()->route('dept-head.dashboard'),
        'instructor'            => redirect()->route('instructor.dashboard'),
        'student'               => redirect()->route('student.dashboard'),
        default                 => redirect()->route('login'),
    };
})->middleware('auth')->name('dashboard');
