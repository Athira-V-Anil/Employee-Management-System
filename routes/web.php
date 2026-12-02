<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/admin-login', [AdminController::class, 'login'])->name('login');
    Route::post('/admin-login', [AdminController::class, 'authenticate'])->name('login.authenticate');
});

Route::middleware('auth')->group(function () {
    Route::post('/admin-logout', [AdminController::class, 'logout'])->name('logout');
    Route::resource('employees', EmployeeController::class);
    Route::resource('departments', DepartmentController::class);
});

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('employees.index')
        : redirect()->route('login');
});
