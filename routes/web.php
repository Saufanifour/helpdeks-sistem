<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DivisionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', fn() => view('auth.login'))->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| CUSTOMER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'check_role:customer'])->group(function () {

    Route::get('/user', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

    Route::post('/report/store', [ReportController::class, 'store'])
        ->name('report.store');

    Route::delete('/report/{id}', [ReportController::class, 'destroy'])
        ->name('report.destroy');
});


/*
|--------------------------------------------------------------------------
| ADMIN & STAFF
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'check_role:admin,staff'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/tickets', [TicketController::class, 'index'])
        ->name('tickets');

    Route::post('/tickets/{id}/take', [TicketController::class, 'take'])
        ->name('tickets.take');

    Route::post('/tickets/{id}/done', [TicketController::class, 'done'])
        ->name('tickets.done');

    Route::get('/tickets/export', [TicketController::class, 'exportPage'])
        ->name('tickets.export.page');

    Route::get('/tickets/export/print', [TicketController::class, 'exportPrint'])
        ->name('tickets.export.print');


    /*
    |--------------------------------------------------------------------------
    | ADMIN ONLY
    |--------------------------------------------------------------------------
    */

    Route::middleware(['check_role:admin'])->group(function () {

        Route::get('/usermanagement', [UserManagementController::class, 'index'])
            ->name('users');

        Route::post('/usermanagement/store', [UserManagementController::class, 'store'])
            ->name('users.store');

        Route::delete('/usermanagement/{id}', [UserManagementController::class, 'destroy'])
            ->name('users.destroy');


        Route::post('/usermanagement/{id}/reset', [UserManagementController::class, 'resetPassword'])
            ->name('users.reset');


        Route::get('/departments', [DepartmentController::class, 'index'])->name('departments');
        Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
        Route::get('/departments/delete/{id}', [DepartmentController::class, 'delete'])->name('departments.delete');

        Route::get('/divisions', [DivisionController::class, 'index'])->name('divisions');
        Route::post('/divisions', [DivisionController::class, 'store'])->name('divisions.store');
        Route::get('/divisions/delete/{id}', [DivisionController::class, 'delete'])->name('divisions.delete');
    });
});
