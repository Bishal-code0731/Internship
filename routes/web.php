<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\AdminRegisterController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\HealthRecordController;

Route::get('/', function () {
   return redirect('/login');
});

// Regular User Authentication (default Laravel auth)
Auth::routes();

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Guest Routes (accessible without authentication)
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminLoginController::class, 'login']);
        
        Route::get('/register', [AdminRegisterController::class, 'showRegistrationForm'])->name('register');
        Route::post('/register', [AdminRegisterController::class, 'register']);
    });

    // Authenticated Admin Routes (require admin auth)
    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    });
});

// Regular User Protected Routes
Route::middleware('auth')->group(function () {
    // Home/Dashboard
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    
    // Orders
    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/{order}', [OrderController::class, 'show'])->name('orders.show');
    });
    
    // Prescriptions
    Route::prefix('prescriptions')->group(function () {
        Route::get('/', [PrescriptionController::class, 'index'])->name('prescriptions.index');
    });
    
    // Favorites
    Route::prefix('favorites')->group(function () {
        Route::get('/', [FavoriteController::class, 'index'])->name('favorites.index');
    });
    
    // Profile
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('profile');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/', [ProfileController::class, 'update'])->name('profile.update');
        
    // settings
    Route::get('/settings', [ProfileController::class, 'settings'])->name('settings');
    });
    
    // Notifications
     Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
Route::post('/notifications/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    
    // Health Records
    Route::get('/health-records', [HealthRecordController::class, 'index'])->name('health-records');
   
    
    // Search
    Route::get('/search', [HomeController::class, 'search'])->name('search');
    Route::get('/reminders', [ReminderController::class, 'index'])->name('reminders');
    Route::get('/activity', [UserActivityController::class, 'index'])->name('activity');


 });

