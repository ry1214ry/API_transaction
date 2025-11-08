<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\IncommingController;
use App\Http\Controllers\OutgoingController;
use App\Http\Controllers\ProfileController;

// Redirect '/' to login page
Route::get('/', function () {
    return redirect()->route('login.form');
});

// ================== Authentication Routes ==================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================== Dashboard Routes ==================
Route::middleware('auth')->group(function () {

    // Dashboard home
    Route::get('/home', [DashboardController::class, 'home'])->name('dashboard');

    // Incoming data routes
    Route::get('/incomming', [IncommingController::class, 'showForm'])->name('incomming');
    Route::post('/incomming', [IncommingController::class, 'generate'])->name('incomming.generate');

    Route::get('/outgoing', [OutgoingController::class, 'showForm'])->name('outgoing');
    Route::post('/outgoing', [OutgoingController::class, 'send'])->name('outgoing.send');

    Route::get('/incommingReport', [IncommingController::class, 'FormReport'])->name('incommingReport');
    Route::get('/incomming/export-excel', [IncommingController::class, 'exportExcel'])->name('incomming.export.excel');
    Route::get('/incomming/export-pdf', [IncommingController::class, 'exportPDF'])->name('incomming.export.pdf');

    // Example user-related routes
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update')->middleware('auth');

    Route::get('/settings', [UserController::class, 'settings'])->name('settings');
    Route::get('/notifications', [UserController::class, 'notifications'])->name('notifications');
});

// ================== Public Website Routes ==================
// Route::get('/test', [WebController::class, 'test']);
