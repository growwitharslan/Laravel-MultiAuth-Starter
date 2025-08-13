<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AdminLoginController;
use App\Http\Controllers\admin\AdminDashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

Route::get('/', function () {
    return view('welcome');
});
Route::group(['prefix' => 'account'], function () {
    //Guest Middleware
    Route::group(['middleware' => 'guest'], function () {
        Route::get('login', [LoginController::class, 'index'])->name('account.login');
        Route::post('process-register', [LoginController::class, 'processRegister'])->name('account.processRegister');
        Route::get('register', [LoginController::class, 'register'])->name('account.register');
        Route::post('authenticate', [LoginController::class, 'authenticate'])->name('account.authenticate');
    });
    //Auth Middleware 
    Route::group(['middleware' => 'auth'], function () {
        Route::get('logout', [LoginController::class, 'logout'])->name('account.logout');
        Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('account.dashboard');
    });
});

Route::get('admin/register', [AdminLoginController::class, 'register'])->name('admin.register');
Route::post('process-register', [AdminLoginController::class, 'processRegister'])->name('admin.processRegister');
Route::get('admin/login', [AdminLoginController::class, 'index'])->name('admin.login');
Route::get('admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
Route::post('admin/authenticate', [AdminLoginController::class, 'authenticate'])->name('admin.authenticate');
Route::get('admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');
