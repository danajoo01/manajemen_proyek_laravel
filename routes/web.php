<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\ReportController;

// Test route
Route::get('/test', function () {
    return view('test');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Super Admin Routes - User Management
    Route::group(['middleware' => 'role:Super Admin'], function () {
        Route::resource('users', UserController::class);
    });

    // Customers - Super Admin only
    Route::group(['middleware' => 'role:Super Admin'], function () {
        Route::resource('customers', CustomerController::class);
    });

    // Projects - Manager, Staff, Finance can access
    Route::group(['middleware' => 'role:Manager|Staff|Finance|Super Admin'], function () {
        Route::resource('projects', ProjectController::class);
    });

    // Tasks - Staff, Manager can manage
    Route::group(['middleware' => 'role:Staff|Manager|Super Admin'], function () {
        Route::resource('tasks', TaskController::class);
    });

    // Orders - Manager and Super Admin
    Route::group(['middleware' => 'role:Manager|Super Admin'], function () {
        Route::resource('orders', OrderController::class);
    });

    // Finance - Finance role only
    Route::group(['middleware' => 'role:Finance|Super Admin'], function () {
        Route::resource('finances', FinanceController::class);
    });

    // Reports - Manager and Finance
    Route::group(['middleware' => 'role:Manager|Finance|Super Admin'], function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/data', [ReportController::class, 'getData'])->name('reports.data');
    });
});

Route::redirect('/', '/dashboard');
