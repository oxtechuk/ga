<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Core\BranchController;
use App\Http\Controllers\Api\Core\CompanyController;
use App\Http\Controllers\Api\Core\ContactController;
use App\Http\Controllers\Api\Core\DeptController;
use App\Http\Controllers\Api\Core\ModuleController;
use App\Http\Controllers\Api\Core\TaskController;
use App\Http\Controllers\Api\ExampleController;
use App\Http\Controllers\Api\Store\AboutController;
use App\Http\Controllers\Api\Store\BlogController;
use App\Http\Controllers\Api\Store\BookingController;
use App\Http\Controllers\Api\Store\CalculatorController;
use App\Http\Controllers\Api\Store\CarController;
use App\Http\Controllers\Api\Store\HomeController;
use App\Http\Controllers\Api\Store\NewsletterController;
use App\Http\Controllers\Api\Store\OfferController;
use Illuminate\Support\Facades\Route;

Route::get('/erp/example', [ExampleController::class, 'index']);
Route::post('/erp/example', [ExampleController::class, 'store']);

Route::post('/erp/login', [LoginController::class, 'login']);
Route::post('/erp/logout', [LoginController::class, 'logout'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->prefix('erp')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/switch-company', [AuthController::class, 'switchCompany']);

    Route::apiResource('companies', CompanyController::class);
    Route::apiResource('branches', BranchController::class);
    Route::apiResource('depts', DeptController::class);
    Route::apiResource('contacts', ContactController::class);
    Route::apiResource('tasks', TaskController::class);

    // إدارة الموديولات
    Route::get('/modules', [ModuleController::class, 'index']);
    Route::post('/modules/{alias}/enable', [ModuleController::class, 'enable']);
    Route::post('/modules/{alias}/disable', [ModuleController::class, 'disable']);
});

// Store Public API — no authentication required
Route::prefix('store')->name('store.api.')->group(function () {
    // Car Catalog (US1)
    Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
    Route::get('/cars/search', [CarController::class, 'search'])->name('cars.search');
    Route::get('/cars/compare', [CarController::class, 'compare'])->name('cars.compare');
    Route::get('/cars/{slug}', [CarController::class, 'show'])->name('cars.show');
    Route::get('/brands', [CarController::class, 'brands'])->name('brands.index');

    // Booking & Calculator (US2)
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::post('/calculator/lead', [CalculatorController::class, 'saveLead'])->name('calculator.lead');
    Route::post('/calculator/otp/send', [CalculatorController::class, 'sendOtp'])->name('calculator.otp.send');
    Route::post('/calculator/otp/verify', [CalculatorController::class, 'verifyOtp'])->name('calculator.otp.verify');

    // Content & Engagement (US3)
    Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
    Route::get('/offers', [OfferController::class, 'index'])->name('offers.index');
    Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');

    // Home & Static (US4)
    Route::get('/home', [HomeController::class, '__invoke'])->name('home');
    Route::get('/about', [AboutController::class, '__invoke'])->name('about');
});
