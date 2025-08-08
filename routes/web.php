<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\AdminRegisterController;
use App\Http\Controllers\{
    HomeController,
    OrderController,
    PrescriptionController,
    FavoriteController,
    ProfileController,
    NotificationController,
    HealthRecordController,
    AdminController,
    MedicationController,
    DoctorController,
    ReminderController,
    UserActivityController
};

// Redirect root to login
Route::get('/', fn () => redirect('/login'));

// Laravel's default user auth
Auth::routes();

// ------------------- ADMIN AUTH ROUTES ------------------- //
Route::prefix('admin')->name('admin.')->group(function () {
    // Admin guest routes
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminLoginController::class, 'login']);
        Route::get('/register', [AdminRegisterController::class, 'showRegistrationForm'])->name('register');
        Route::post('/register', [AdminRegisterController::class, 'register']);
    });

    // Authenticated admin routes
    Route::middleware(['auth:admin', 'role:admin'])->group(function () {
        Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    });
});

// ------------------- AUTHENTICATED USER ROUTES ------------------- //
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Common features
    Route::get('/search', [HomeController::class, 'search'])->name('search');
    Route::resource('reminders', ReminderController::class)->middleware('auth');
   Route::resource('user-activities', UserActivityController::class)
    ->middleware('auth'); // Add auth middleware if needed
    
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');

    // Profile management
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('index');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::get('/settings', [ProfileController::class, 'settings'])->name('settings');
    });
    
    // Health records
    Route::get('/health-records', [HealthRecordController::class, 'index'])->name('health-records');

    // ------------------- ROLE-BASED ROUTES ------------------- //
    
    // Admin routes
    Route::middleware('role:admin')->group(function () {
        Route::resource('medications', MedicationController::class);
        Route::resource('doctors', DoctorController::class);
    });

    // Prescription routes
    Route::prefix('prescriptions')->name('prescriptions.')->group(function () {
        // Shared admin/pharmacist routes
        Route::middleware('role:admin,pharmacist')->group(function () {
            Route::get('/', [PrescriptionController::class, 'index'])->name('index');
            Route::get('/{prescription}', [PrescriptionController::class, 'show'])->name('show');
            Route::put('/{prescription}', [PrescriptionController::class, 'update'])->name('update');
            Route::get('/{prescription}/review', [PrescriptionController::class, 'review'])->name('review');
            Route::get('/pending', [PrescriptionController::class, 'pending'])->name('pending'); // Added for pending prescriptions
        });

        // Customer routes
        Route::middleware('role:customer')->group(function () {
            Route::get('/create', [PrescriptionController::class, 'create'])->name('create');
            Route::post('/', [PrescriptionController::class, 'store'])->name('store');
            Route::get('/my-prescriptions', [PrescriptionController::class, 'myPrescriptions'])->name('my');
        });
    });

    // Order routes
    Route::prefix('orders')->name('orders.')->group(function () {
        // Pharmacist routes
        Route::middleware('role:pharmacist')->get('/', [OrderController::class, 'index'])->name('index');
        
        // Customer routes
        Route::middleware('role:customer')->group(function () {
            Route::get('/', [OrderController::class, 'index'])->name('index');
            Route::get('/create', [OrderController::class, 'create'])->name('create');
            Route::post('/', [OrderController::class, 'store'])->name('store');
            Route::get('/{order}', [OrderController::class, 'show'])->name('show');
        });
    });

    // Favorites
    Route::prefix('favorites')->name('favorites.')->group(function () {
        Route::get('/', [FavoriteController::class, 'index'])->name('index');
        Route::post('/{medication}', [FavoriteController::class, 'store'])->name('store');
        Route::delete('/{favorite}', [FavoriteController::class, 'destroy'])->name('destroy');
    });
});