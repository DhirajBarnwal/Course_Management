<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordChangeController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Teacher\TeacherDashboardController;
use App\Http\Controllers\Teacher\MaterialController;
use App\Http\Controllers\Teacher\MarkController;
use App\Http\Controllers\Teacher\CourseController as TeacherCourseController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Student\StudentCourseController;
use App\Http\Controllers\Student\StudentMarkController;
use App\Http\Controllers\Student\EnrollmentController;

// ─── Public ──────────────────────────────────────────────
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ─── Force Password Change ────────────────────────────────
Route::middleware(['auth'])->group(function () {
    Route::get('/change-password',  [PasswordChangeController::class, 'show'])->name('password.change');
    Route::post('/change-password', [PasswordChangeController::class, 'update'])->name('password.update');
});

// ─── Admin ────────────────────────────────────────────────
Route::middleware(['auth', 'admin', 'force.password'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Teachers
    Route::get('/teachers',                      [TeacherController::class, 'index'])->name('teachers.index');
    Route::get('/teachers/create',               [TeacherController::class, 'create'])->name('teachers.create');
    Route::post('/teachers',                     [TeacherController::class, 'store'])->name('teachers.store');
    Route::delete('/teachers/{id}',              [TeacherController::class, 'destroy'])->name('teachers.destroy');
    Route::post('/teachers/{id}/reset-password', [TeacherController::class, 'resetPassword'])->name('teachers.resetPassword');

    // Students
    Route::get('/students',                      [StudentController::class, 'index'])->name('students.index');
    Route::get('/students/create',               [StudentController::class, 'create'])->name('students.create');
    Route::post('/students',                     [StudentController::class, 'store'])->name('students.store');
    Route::delete('/students/{id}',              [StudentController::class, 'destroy'])->name('students.destroy');
    Route::post('/students/{id}/reset-password', [StudentController::class, 'resetPassword'])->name('students.resetPassword');

    // Courses
    Route::get('/courses',                       [CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/create',                [CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses',                      [CourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{id}/edit',             [CourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{id}',                  [CourseController::class, 'update'])->name('courses.update');
    Route::delete('/courses/{id}',               [CourseController::class, 'destroy'])->name('courses.destroy');
    Route::post('/courses/{id}/assign-teacher',  [CourseController::class, 'assignTeacher'])->name('courses.assignTeacher');
    Route::post('/courses/{id}/enroll-student',  [CourseController::class, 'enrollStudent'])->name('courses.enrollStudent');
});

// ─── Teacher ──────────────────────────────────────────────
Route::middleware(['auth', 'teacher', 'force.password'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');

    // ── Teacher Course CRUD (NEW) ──────────────────────────
    Route::get('/courses',               [TeacherCourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/create',        [TeacherCourseController::class, 'create'])->name('courses.create');
    Route::post('/courses',              [TeacherCourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{id}/edit',     [TeacherCourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{id}',          [TeacherCourseController::class, 'update'])->name('courses.update');
    Route::delete('/courses/{id}',       [TeacherCourseController::class, 'destroy'])->name('courses.destroy');

    // ── Enrollment Approval (NEW) ──────────────────────────
    Route::get('/courses/{courseId}/enrollments',
        [TeacherCourseController::class, 'enrollmentRequests'])->name('courses.enrollments');
    Route::post('/courses/{courseId}/enrollments/{enrollmentId}/approve',
        [TeacherCourseController::class, 'approveEnrollment'])->name('courses.enrollments.approve');
    Route::post('/courses/{courseId}/enrollments/{enrollmentId}/reject',
        [TeacherCourseController::class, 'rejectEnrollment'])->name('courses.enrollments.reject');

    // ── Materials (existing) ───────────────────────────────
    Route::get('/courses/{courseId}/materials',
        [MaterialController::class, 'index'])->name('materials.index');
    Route::post('/courses/{courseId}/materials',
        [MaterialController::class, 'store'])->name('materials.store');
    Route::get('/courses/{courseId}/materials/{materialId}/edit',
        [MaterialController::class, 'edit'])->name('materials.edit');
    Route::post('/courses/{courseId}/materials/{materialId}/update',
        [MaterialController::class, 'update'])->name('materials.update');
    Route::post('/courses/{courseId}/materials/{materialId}/delete',
        [MaterialController::class, 'destroy'])->name('materials.destroy');

    // ── Marks (existing) ──────────────────────────────────
    Route::get('/courses/{courseId}/marks',  [MarkController::class, 'index'])->name('marks.index');
    Route::post('/courses/{courseId}/marks', [MarkController::class, 'store'])->name('marks.store');
});

// ─── Student ──────────────────────────────────────────────
Route::middleware(['auth', 'student', 'force.password'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');

    // ── Courses (existing) ────────────────────────────────
    Route::get('/courses/available',  [StudentCourseController::class, 'available'])->name('courses.available');
    Route::get('/courses/enrolled',   [StudentCourseController::class, 'enrolled'])->name('courses.enrolled');
    Route::get('/courses/{courseId}/materials',
        [StudentCourseController::class, 'materials'])->name('courses.materials');
    Route::get('/courses/{courseId}/materials/{materialId}/download',
        [StudentCourseController::class, 'downloadMaterial'])->name('courses.materials.download');

    // ── Enrollment (NEW) ──────────────────────────────────
    Route::post('/courses/{courseId}/enroll',
        [EnrollmentController::class, 'request'])->name('courses.enroll');
    Route::get('/enrollments/status',
        [EnrollmentController::class, 'status'])->name('enrollments.status');

    // ── Marks (existing) ──────────────────────────────────
    Route::get('/marks', [StudentMarkController::class, 'index'])->name('marks');
});