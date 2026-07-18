<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeePanelController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// Redirect root to login
Route::get('/', fn () => redirect()->route('login'));

// ─── Auth ────────────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Admin routes (must be logged in AND admin) ──────────
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Projects
    Route::resource('projects', ProjectController::class);

    // Employees
    Route::resource('employees', EmployeeController::class);

    // Assignments
    Route::get('/assignments', [AssignmentController::class, 'index'])->name('assignments.index');
    Route::get('/assignments/create', [AssignmentController::class, 'create'])->name('assignments.create');
    Route::post('/assignments', [AssignmentController::class, 'store'])->name('assignments.store');
    Route::get('/assignments/{project}/edit', [AssignmentController::class, 'edit'])->name('assignments.edit');
    Route::put('/assignments/{project}', [AssignmentController::class, 'update'])->name('assignments.update');
    Route::delete('/assignments/{project}', [AssignmentController::class, 'destroy'])->name('assignments.destroy');
});

// ─── Employee routes (must be logged in) ─────────────────
Route::middleware('auth')->group(function () {
    Route::get('/panel', [EmployeePanelController::class, 'panel'])->name('employee.panel');

    // Chat (accessible by both admin and assigned employees)
    Route::get('/projects/{project}/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/projects/{project}/chat', [ChatController::class, 'store'])->name('chat.store');
});
