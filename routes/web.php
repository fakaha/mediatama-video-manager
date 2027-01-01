<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\CustomerController as DashboardCustomerController;
use App\Http\Controllers\Dashboard\VideoController as DashboardVideoController;
use App\Http\Controllers\Dashboard\AccessRequestController as DashboardAccessRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.auth')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Route Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::get('/dashboard/customer', [DashboardCustomerController::class, 'index'])->name('dashboard.customer');
    Route::get('/dashboard/customer/create', [DashboardCustomerController::class, 'create'])->name('customer.create');
    Route::post('/dashboard/customer', [DashboardCustomerController::class, 'store'])->name('customer.store');
    Route::get('/dashboard/customer/{user}/edit', [DashboardCustomerController::class, 'edit'])->name('customer.edit');
    Route::put('/dashboard/customer/{user}', [DashboardCustomerController::class, 'update'])->name('customer.update');
    Route::delete('/dashboard/customer/{user}', [DashboardCustomerController::class, 'destroy'])->name('customer.destroy');

    Route::get('/dashboard/video', [DashboardVideoController::class, 'index'])->name('dashboard.video');
    Route::get('/dashboard/video/create', [DashboardVideoController::class, 'create'])->name('video.create');
    Route::post('/dashboard/video', [DashboardVideoController::class, 'store'])->name('video.store');
    Route::get('/dashboard/video/{video}/edit', [DashboardVideoController::class, 'edit'])->name('video.edit');
    Route::put('/dashboard/video/{video}', [DashboardVideoController::class, 'update'])->name('video.update');
    Route::delete('/dashboard/video/{video}', [DashboardVideoController::class, 'destroy'])->name('video.destroy');

    Route::get('/dashboard/requests', [DashboardAccessRequestController::class, 'index'])->name('dashboard.requests');
    Route::put('/dashboard/requests/{accessRequest}/approve', [DashboardAccessRequestController::class, 'approve'])->name('requests.approve');
    Route::put('/dashboard/requests/{accessRequest}/reject', [DashboardAccessRequestController::class, 'reject'])->name('requests.reject');
});

// Route Customer
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
    Route::get('/videos/{video}', [VideoController::class, 'show'])->name('videos.show');
    Route::post('/videos/{video}/request', [VideoController::class, 'requestAccess'])->name('videos.request');
    Route::get('/videos/{video}/stream', [VideoController::class, 'stream'])->name('videos.stream');
});