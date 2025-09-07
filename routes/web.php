<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ImportExportController;
use App\Http\Controllers\DepartmentController; 
use App\Http\Controllers\AdminDashboardController;

// Public landing
Route::get('/', fn () => view('welcome'));

// Dashboard (Breeze)
Route::get('/dashboard', fn () => view('dashboard'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| USER SIDE (Authenticated, Read-only browsing)
| - Employees listing (search/sort/paginate)
| - Employee details (optional)
| NOTE: No create/update/delete here.
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Profile (Breeze default)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // User read-only employee browse
    // Uses EmployeeController@index and ->show but WITHOUT admin actions.
    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');
});

/*
|--------------------------------------------------------------------------
| ADMIN SIDE (Authenticated + prefixed)
| - Full CRUD for departments & employees
| - Import / Export
| If you have roles/permissions, add ->middleware('can:manage-employees') or 'role:admin'
|--------------------------------------------------------------------------
*/
Route::middleware(['auth' /*, 'can:manage-employees' */])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        // Department CRUD
        Route::resource('departments', DepartmentController::class); // names: admin.departments.*

        // Employee CRUD
        Route::resource('employees', EmployeeController::class);     // names: admin.employees.*

        // Import / Export scoped to admin
        Route::post('import', [ImportExportController::class, 'import'])->name('import');
        Route::get('export',  [ImportExportController::class, 'export'])->name('export');
    });

require __DIR__ . '/auth.php';
