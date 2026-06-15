<?php

use App\Http\Controllers\ImageUploadController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SiteSettingController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PasswordResetController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\AvailabilityController;
use App\Http\Controllers\Admin\EventTypeController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\SiteImageController as AdminSiteImageController;
use App\Http\Controllers\Admin\SiteSettingController as AdminSiteSettingController;
use App\Http\Controllers\Admin\AdminInvitationController;
use Illuminate\Support\Facades\Route;

// PUBLIC ROUTES
Route::get('/', [SiteController::class, 'index'])->name('site.index');
Route::get('/despre-noi', [SiteController::class, 'about'])->name('site.about');
Route::get('/servicii', [SiteController::class, 'services'])->name('site.services');
Route::get('/evenimente', [SiteController::class, 'events'])->name('site.events');
Route::get('/galerie', [SiteController::class, 'gallery'])->name('site.gallery');
Route::get('/meniu', [SiteController::class, 'menu'])->name('site.menu');
Route::get('/rezervari', [SiteController::class, 'reservations'])->name('site.reservations');
Route::post('/rezervari/store', [ReservationController::class, 'store'])->name('reservations.store');
Route::get('/contact', [SiteController::class, 'contact'])->name('site.contact');
Route::post('/contact', [SiteController::class, 'submitContact'])->name('site.contact.submit');
Route::get('/politica-de-confidentialitate', [SiteController::class, 'privacy'])->name('site.privacy');

// LEGACY ADMIN ROUTES (kept for compatibility)
Route::get('/admin/settings', [SiteSettingController::class, 'index'])->name('site-settings.index');
Route::put('/admin/settings/{siteSetting}', [SiteSettingController::class, 'update'])->name('site-settings.update');

Route::get('/admin/images', [ImageUploadController::class, 'index'])->name('images.index');
Route::post('/admin/images', [ImageUploadController::class, 'store'])->name('images.store');

// ADMIN AUTHENTICATION
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('admin.login.post');
Route::get('/admin/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('admin.password.request');
Route::post('/admin/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])->middleware('throttle:3,1')->name('admin.password.email');
Route::get('/admin/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('admin.password.reset');
Route::post('/admin/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:6,1')->name('admin.password.update');
// Invitation accept (public)
Route::get('/admin/invite/{token}', [App\Http\Controllers\Admin\AdminInvitationController::class, 'accept'])->name('admin.admins.accept');
Route::post('/admin/invite/{token}', [App\Http\Controllers\Admin\AdminInvitationController::class, 'complete'])->name('admin.admins.complete');
Route::get('/admin/logout', function () {
    return redirect()->route('admin.login');
})->name('admin.logout.get');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// ADMIN DASHBOARD & MANAGEMENT (Protected by admin middleware)
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Admin management (invitations)
    Route::get('/admins', [AdminInvitationController::class, 'index'])->name('admins.index');
    Route::get('/admins/create', [AdminInvitationController::class, 'create'])->name('admins.create');
    Route::post('/admins', [AdminInvitationController::class, 'store'])->name('admins.store');
    Route::delete('/admins/{user}', [AdminInvitationController::class, 'destroy'])->name('admins.destroy');
    
    // Gallery
    Route::resource('/gallery', GalleryController::class);
    
    // Menu
    Route::resource('/menu', MenuController::class);
    
    // Reservations
    Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/{reservation}', [AdminReservationController::class, 'show'])->name('reservations.show');
    Route::get('/reservations/{reservation}/edit', [AdminReservationController::class, 'edit'])->name('reservations.edit');
    Route::put('/reservations/{reservation}', [AdminReservationController::class, 'update'])->name('reservations.update');
    Route::delete('/reservations/{reservation}', [AdminReservationController::class, 'destroy'])->name('reservations.destroy');
    Route::post('/reservations/{reservation}/status', [AdminReservationController::class, 'statusUpdate'])->name('reservations.status');
    
    // Availability Calendar
    Route::get('/availability', [AvailabilityController::class, 'index'])->name('availability.index');
    Route::put('/availability/{availability}', [AvailabilityController::class, 'update'])->name('availability.update');
    Route::get('/availability/events', [AvailabilityController::class, 'events'])->name('availability.events');
    // Single date update (upsert)
    Route::post('/availability/update-date', [AvailabilityController::class, 'updateDate'])->name('availability.updateDate');
    // Bulk update for a month or range
    Route::post('/availability/update-month', [AvailabilityController::class, 'updateMonth'])->name('availability.updateMonth');
    // legacy/save alias
    Route::post('/availability/save', [AvailabilityController::class, 'save'])->name('availability.save');
    
    // Services
    Route::resource('/services', ServiceController::class);

    // Events
    Route::resource('/events', EventTypeController::class)->parameters(['events' => 'eventType'])->except(['show']);
    
    // Testimonials
    Route::resource('/testimonials', TestimonialController::class);
    
    // Settings
    Route::get('/settings', [AdminSiteSettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [AdminSiteSettingController::class, 'update'])->name('settings.update');

    // Site images
    Route::get('/site-images', [AdminSiteImageController::class, 'index'])->name('site-images.index');
    Route::put('/site-images', [AdminSiteImageController::class, 'update'])->name('site-images.update');
});

