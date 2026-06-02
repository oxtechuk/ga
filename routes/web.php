<?php

use Illuminate\Support\Facades\Route;

// =============================================
//  Language Switcher
// =============================================
use App\Http\Controllers\LanguageController;
Route::get('/lang/{lang}', [LanguageController::class, 'switchLang'])->name('lang.switch');

// =============================================
//  STORE (Public Frontend)
// =============================================
use App\Http\Controllers\Store\HomeController;
use App\Http\Controllers\Store\CarController      as StoreCarController;
use App\Http\Controllers\Store\BookingController  as StoreBookingController;
use App\Http\Controllers\Store\BlogController     as StoreBlogController;
use App\Http\Controllers\Store\OfferController    as StoreOfferController;
use App\Http\Controllers\Store\CalculatorController as StoreCalculatorController;

// الصفحة الرئيسية
Route::get('/', [HomeController::class, 'index'])->name('store.home');

// السيارات
Route::get('/cars',             [StoreCarController::class, 'index'])->name('store.cars.index');
Route::get('/cars/{slug}',      [StoreCarController::class, 'show'])->name('store.cars.show');

// الحجز
Route::get('/booking',          [StoreBookingController::class, 'create'])->name('store.booking.create');
Route::post('/booking',         [StoreBookingController::class, 'store'])->name('store.booking.store');
Route::get('/booking/{booking}/success', [StoreBookingController::class, 'success'])->name('store.booking.success');

// المدونة
Route::get('/blog',             [StoreBlogController::class, 'index'])->name('store.blog.index');
Route::get('/blog/{slug}',      [StoreBlogController::class, 'show'])->name('store.blog.show');

// العروض
Route::get('/offers',           [StoreOfferController::class, 'index'])->name('store.offers.index');

// حاسبة التقسيط
Route::get('/calculator', [StoreCalculatorController::class, '__invoke'])->name('store.calculator');
Route::post('/calculator/lead', [StoreCalculatorController::class, 'saveLead'])->name('store.calculator.lead');
Route::post('/calculator/otp/send', [StoreCalculatorController::class, 'sendOtp'])->name('store.calculator.otp.send');
Route::post('/calculator/otp/verify', [StoreCalculatorController::class, 'verifyOtp'])->name('store.calculator.otp.verify');

// مقارنة السيارات
use App\Http\Controllers\Store\CompareController as StoreCompareController;
Route::get('/compare',          [StoreCompareController::class, 'index'])->name('store.compare');
Route::get('/compare/search',   [StoreCompareController::class, 'search'])->name('store.compare.search');

// النشرة الإخبارية
use App\Http\Controllers\Store\NewsletterController as StoreNewsletterController;
Route::post('/newsletter/subscribe', [StoreNewsletterController::class, 'store'])->name('store.newsletter.subscribe');


// من نحن
Route::get('/about', function() { 
    $testimonials = \App\Models\Testimonial::where('is_visible', true)->get();
    $partners = \App\Models\Partner::orderBy('sort_order')->get();
    
    // Fetch 5 cars for the bento gallery (Featured or with Offers)
    $bentoCars = \App\Models\Car::where('is_active', true)
        ->where(function($q) {
            $q->where('is_featured', true)->orWhereHas('offers');
        })
        ->with('brand')
        ->latest()
        ->take(5)
        ->get();

    $settings = \App\Models\Setting::all()->pluck('value', 'key');
    $mainGallery = isset($settings['main_gallery']) ? (is_array($settings['main_gallery']) ? $settings['main_gallery'] : (json_decode($settings['main_gallery'], true) ?: [])) : [];

    return view('store.about', compact('testimonials', 'partners', 'bentoCars', 'mainGallery'));
})->name('store.about');

// تسجيل الدخول
Route::get('/login',            function() { return view('store.auth.login'); })->name('store.auth.login');
Route::post('/login',           function() { return back(); })->name('store.auth.login.post');
Route::get('/register',         function() { return view('store.auth.login'); })->name('store.auth.register');

// =============================================
//  CRM (Admin Dashboard)
// =============================================
use App\Http\Controllers\CRM\DashboardController;
use App\Http\Controllers\CRM\BookingController;
use App\Http\Controllers\CRM\CarController;
use App\Http\Controllers\CRM\BrandController;
use App\Http\Controllers\CRM\EmployeeController;
use App\Http\Controllers\CRM\RoleController;
use App\Http\Controllers\CRM\OfferController;
use App\Http\Controllers\CRM\BlogController;
use App\Http\Controllers\CRM\CalculatorSettingsController;
use App\Http\Controllers\CRM\LeadController;
use App\Http\Controllers\CRM\ContactSourceController;
use App\Http\Controllers\CRM\CarCategoryController;
use App\Http\Controllers\CRM\ReportController;
use App\Http\Controllers\CRM\AuthController;
use App\Http\Controllers\CRM\GeneralSettingController;
use App\Http\Controllers\CRM\TestimonialController;
use App\Http\Controllers\CRM\PartnerController;
use App\Http\Controllers\CRM\ProjectDesignController;
use App\Http\Controllers\CRM\SearchController;
use App\Http\Controllers\CRM\NotificationController;
use App\Http\Controllers\CRM\ProfileController;
use App\Http\Controllers\CRM\TaskController;
use App\Http\Controllers\CRM\TrackingController;
use App\Http\Controllers\CRM\SpecificationController;
use App\Http\Controllers\CRM\FeatureController;
use App\Http\Controllers\CRM\NewsletterSubscriberController;

// Unique Secure Login
Route::get('/gr-manager-login', [AuthController::class, 'showLoginForm'])->name('crm.login');
Route::post('/gr-manager-login', [AuthController::class, 'login'])->name('crm.login.post');

Route::prefix('crm')->name('crm.')->middleware('auth:employee')->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // المهام
    Route::get('tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::patch('tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
    Route::delete('tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    // تتبع الحالات (Kanban)
    Route::get('tracking', [TrackingController::class, 'index'])->name('tracking.index');

    // لوحة التحكم (تم تحويلها لـ Vue SPA الجديد)
    Route::get('/dashboard',  [DashboardController::class, 'index'])->name('dashboard');

    // السيارات
    Route::resource('cars', CarController::class);
    Route::get('cars/images/{image}/delete', [CarController::class, 'deleteImage'])->name('cars.delete-image');

    // المواصفات والمميزات
    Route::resource('specifications', SpecificationController::class);
    Route::resource('features', FeatureController::class);

    // الماركات
    Route::get('brands',            [BrandController::class, 'index'])->name('brands.index');
    Route::post('brands',           [BrandController::class, 'store'])->name('brands.store');
    Route::put('brands/{brand}',    [BrandController::class, 'update'])->name('brands.update');
    Route::delete('brands/{brand}', [BrandController::class, 'destroy'])->name('brands.destroy');

    // تصنيفات السيارات
    Route::get('car-categories', [CarCategoryController::class, 'index'])->name('car-categories.index');
    Route::post('car-categories', [CarCategoryController::class, 'store'])->name('car-categories.store');
    Route::put('car-categories/{carCategory}', [CarCategoryController::class, 'update'])->name('car-categories.update');
    Route::delete('car-categories/{carCategory}', [CarCategoryController::class, 'destroy'])->name('car-categories.destroy');

    // العملاء المحتملون + مصادر التواصل
    Route::resource('leads', LeadController::class);
    Route::get('contact-sources', [ContactSourceController::class, 'index'])->name('contact-sources.index');
    Route::post('contact-sources', [ContactSourceController::class, 'store'])->name('contact-sources.store');
    Route::put('contact-sources/{contactSource}', [ContactSourceController::class, 'update'])->name('contact-sources.update');
    Route::delete('contact-sources/{contactSource}', [ContactSourceController::class, 'destroy'])->name('contact-sources.destroy');

    // تقارير منصة الحجز
    Route::get('reports/bookings', [ReportController::class, 'bookings'])->name('reports.bookings');
    Route::get('reports/sources', [ReportController::class, 'sources'])->name('reports.sources');
    Route::get('reports/monthly', [ReportController::class, 'monthly'])->name('reports.monthly');

    // حاسبة التقسيط (إعدادات)
    Route::get('calculator', [CalculatorSettingsController::class, 'index'])->name('calculator.index');
    Route::get('calculator-leads', [\App\Http\Controllers\CRM\CalculatorLeadController::class, 'index'])->name('calculator-leads.index');
    Route::delete('calculator-leads/{calculatorLead}', [\App\Http\Controllers\CRM\CalculatorLeadController::class, 'destroy'])->name('calculator-leads.destroy');
    Route::post('calculator/banks', [CalculatorSettingsController::class, 'storeBank'])->name('calculator.banks.store');
    Route::put('calculator/banks/{calculatorBank}', [CalculatorSettingsController::class, 'updateBank'])->name('calculator.banks.update');
    Route::delete('calculator/banks/{calculatorBank}', [CalculatorSettingsController::class, 'destroyBank'])->name('calculator.banks.destroy');
    Route::post('calculator/factors', [CalculatorSettingsController::class, 'storeFactor'])->name('calculator.factors.store');
    Route::put('calculator/factors/{calculatorFactor}', [CalculatorSettingsController::class, 'updateFactor'])->name('calculator.factors.update');
    Route::delete('calculator/factors/{calculatorFactor}', [CalculatorSettingsController::class, 'destroyFactor'])->name('calculator.factors.destroy');

    // الطلبات (Leads)
    Route::get('bookings',                     [BookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/new',                 [BookingController::class, 'index'])->name('bookings.new')->defaults('status', 'new');
    Route::get('bookings/inprogress',          [BookingController::class, 'index'])->name('bookings.inprogress');
    Route::get('bookings/completed',           [BookingController::class, 'index'])->name('bookings.completed');
    Route::post('bookings',                    [BookingController::class, 'store'])->name('bookings.store');
    Route::get('bookings/{booking}',           [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('bookings/{booking}/status',  [BookingController::class, 'updateStatus'])->name('bookings.status');
    Route::patch('bookings/{booking}/assign',  [BookingController::class, 'assign'])->name('bookings.assign');
    Route::post('bookings/{booking}/note',     [BookingController::class, 'addNote'])->name('bookings.note');
    Route::post('bookings/{booking}/documents', [BookingController::class, 'uploadDocument'])->name('bookings.documents.store');
    Route::delete('booking-documents/{document}', [BookingController::class, 'deleteDocument'])->name('bookings.documents.destroy');
    Route::delete('bookings/{booking}',        [BookingController::class, 'destroy'])->name('bookings.destroy');

    // الموظفين
    Route::get('employees',               [EmployeeController::class, 'index'])->name('employees.index');
    Route::post('employees',              [EmployeeController::class, 'store'])->name('employees.store');
    Route::put('employees/{employee}',    [EmployeeController::class, 'update'])->name('employees.update');
    Route::delete('employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');

    // الصلاحيات والأدوار
    Route::resource('roles', RoleController::class);

    // العروض
    Route::get('offers',              [OfferController::class, 'index'])->name('offers.index');
    Route::post('offers',             [OfferController::class, 'store'])->name('offers.store');
    Route::put('offers/{offer}',      [OfferController::class, 'update'])->name('offers.update');
    Route::delete('offers/{offer}',   [OfferController::class, 'destroy'])->name('offers.destroy');

    // المدونة
    Route::get('blog',               [BlogController::class, 'index'])->name('blog.index');
    Route::get('blog/create',        [BlogController::class, 'create'])->name('blog.create');
    Route::post('blog',              [BlogController::class, 'store'])->name('blog.store');
    Route::get('blog/{blog}/edit',   [BlogController::class, 'edit'])->name('blog.edit');
    Route::put('blog/{blog}',        [BlogController::class, 'update'])->name('blog.update');
    Route::delete('blog/{blog}',     [BlogController::class, 'destroy'])->name('blog.destroy');
    Route::post('blog/{blog}/toggle-featured', [BlogController::class, 'toggleFeatured'])->name('blog.toggle-featured');

    // إدارة الترجمة
    Route::get('translations', [\App\Http\Controllers\CRM\TranslationController::class, 'index'])->name('translations.index');
    Route::post('translations', [\App\Http\Controllers\CRM\TranslationController::class, 'update'])->name('translations.update');

    // الإعدادات
    Route::prefix('settings')->name('settings.')->group(function () {
        // العامة و SEO والربط
        Route::get('general', [GeneralSettingController::class, 'index'])->name('general');
        Route::get('seo', [GeneralSettingController::class, 'seo'])->name('seo');
        Route::get('integrations', [GeneralSettingController::class, 'integrations'])->name('integrations');
        Route::post('update', [GeneralSettingController::class, 'update'])->name('update');

        // التوصيات
        Route::resource('testimonials', TestimonialController::class);

        // الشركاء
        Route::resource('partners', PartnerController::class);

        // التصميمات
        Route::resource('designs', ProjectDesignController::class);
        Route::post('designs/{projectDesign}/toggle-featured', [ProjectDesignController::class, 'toggleFeatured'])->name('designs.toggle-featured');
    });

    // Global Search
    Route::get('/global-search', [SearchController::class, 'globalSearch'])->name('global-search');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // المشتركون في النشرة الإخبارية
    Route::get('newsletter-subscribers', [NewsletterSubscriberController::class, 'index'])->name('newsletter.index');
    Route::delete('newsletter-subscribers/{subscriber}', [NewsletterSubscriberController::class, 'destroy'])->name('newsletter.destroy');
    Route::patch('newsletter-subscribers/{subscriber}/toggle', [NewsletterSubscriberController::class, 'toggle'])->name('newsletter.toggle');
    Route::get('newsletter-subscribers/export', [NewsletterSubscriberController::class, 'export'])->name('newsletter.export');
});

// =============================================
//  Redirects & Fallback
// =============================================
// إعادة توجيه /erp إلى /crm لأي روابط قديمة
Route::get('/erp/{any?}', function () {
    return redirect('/gr-manager-login', 301);
})->where('any', '.*');

// Fallback 404
Route::fallback(function () {
    abort(404);
});
