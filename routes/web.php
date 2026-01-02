<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\CustomerBookingController;


Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/service', [HomeController::class, 'service'])->name('service');
Route::get('/fleet', [HomeController::class, 'fleet'])->name('fleet');
Route::get('/offer', [HomeController::class, 'offer'])->name('offer');

// Public API routes
Route::get('/api/offers', [OfferController::class, 'index']);
Route::get('/api/vehicles', [VehicleController::class, 'index']);
Route::get('/api/services', [ServiceController::class, 'index']);

// Debug route
Route::get('/api/debug', function() {
    return response()->json([
        'offers_count' => \App\Models\Offer::count(),
        'services_count' => \App\Models\Service::count(),
        'offers' => \App\Models\Offer::take(2)->get(),
        'services' => \App\Models\Service::take(2)->get(),
    ]);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Customer Booking Routes (Public)
Route::post('bookings', [CustomerBookingController::class, 'store'])->name('bookings.store');
Route::get('dashboard/stats', [CustomerBookingController::class, 'dashboardStats'])->name('dashboard.stats');
Route::get('reports/analytics', [CustomerBookingController::class, 'reportsAnalytics'])->name('reports.analytics');

// Admin Management Routes
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
    Route::post('vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
    Route::get('vehicles/{vehicle}', [VehicleController::class, 'show'])->name('vehicles.show');
    Route::put('vehicles/{vehicle}', [VehicleController::class, 'update'])->name('vehicles.update');
    Route::delete('vehicles/{vehicle}', [VehicleController::class, 'destroy'])->name('vehicles.destroy');

    // Service Management Routes
    Route::get('services', [ServiceController::class, 'index'])->name('services.index');
    Route::post('services', [ServiceController::class, 'store'])->name('services.store');
    Route::get('services/{service}', [ServiceController::class, 'show'])->name('services.show');
    Route::put('services/{service}', [ServiceController::class, 'update'])->name('services.update');
    Route::delete('services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');

    // Offer Management Routes
    Route::get('offers', [OfferController::class, 'index'])->name('offers.index');
    Route::post('offers', [OfferController::class, 'store'])->name('offers.store');
    Route::get('offers/{offer}', [OfferController::class, 'show'])->name('offers.show');
    Route::put('offers/{offer}', [OfferController::class, 'update'])->name('offers.update');
    Route::delete('offers/{offer}', [OfferController::class, 'destroy'])->name('offers.destroy');

    // Booking Management Routes
    Route::get('bookings', [CustomerBookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/{booking}', [CustomerBookingController::class, 'show'])->name('bookings.show');
    Route::put('bookings/{booking}', [CustomerBookingController::class, 'update'])->name('bookings.update');
    Route::delete('bookings/{booking}', [CustomerBookingController::class, 'destroy'])->name('bookings.destroy');
});

require __DIR__.'/auth.php';
