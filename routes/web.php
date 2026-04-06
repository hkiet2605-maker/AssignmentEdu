<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    if (!auth()->check())
        return redirect()->route('login');

    $role = auth()->user()->role;

    return match ($role) {
        'admin' => redirect()->route('admin.dashboard'),
        'teacher' => redirect()->route('teacher.courses.index'),
        'student' => redirect()->route('student.courses.index'),
        default => abort(403),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard'); });
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    Route::get('/users-list', [AdminController::class, 'showUsers'])->name('users.list');

    Route::resource('users', AdminController::class)->except(['index']);

    Route::get('/courses', [CourseController::class, 'adminIndex'])->name('courses.index');
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
    Route::get('/stats', [AdminController::class, 'stats'])->name('stats');
});

Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::resource('courses', CourseController::class)->except(['index']);
    Route::post('courses/{course}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
    Route::delete('courses/{course}/students/{user}', [CourseController::class, 'removeStudent'])->name('courses.students.destroy');

    Route::controller(AssignmentController::class)->group(function () {
        Route::get('courses/{course}/assignments/create', 'create')->name('assignments.create');
        Route::post('courses/{course}/assignments', 'store')->name('assignments.store');
        Route::get('assignments/{assignment}', 'show')->name('assignments.show');
        Route::get('assignments/{assignment}/edit', 'edit')->name('assignments.edit');
        Route::put('assignments/{assignment}', 'update')->name('assignments.update');
        Route::delete('assignments/{assignment}', 'destroy')->name('assignments.destroy');
        Route::get('assignments/{assignment}/submissions', 'submissions')->name('assignments.submissions');
        Route::get('submissions/{id}/download', 'downloadSubmission')->name('submissions.download');
        Route::post('submissions/{id}/grade', 'grade')->name('submissions.grade');
    });
});

Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::controller(StudentController::class)->group(function () {
        Route::get('/courses', 'index')->name('courses.index');
        Route::get('/courses/{course}', 'showCourse')->name('courses.show');
        Route::get('/assignments', 'allAssignments')->name('assignments.index');
        Route::get('/assignments/{assignment}', 'showAssignment')->name('assignments.show');
        Route::post('/assignments/{assignment}/submit', 'submit')->name('assignments.submit');
        Route::delete('/submissions/{submission}', 'destroySubmission')->name('submissions.destroy');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';