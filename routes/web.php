<?php

use App\Http\Controllers\Admin\Category\CategoryController;
use App\Http\Controllers\Admin\Dashboard\DashboardController;
use App\Http\Controllers\Admin\Inquiry\InquiryController;
use App\Http\Controllers\Admin\Profile\ProfileController;
use App\Http\Controllers\Admin\Property\PropertyController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Public\HomeController;
use Illuminate\Support\Facades\Route;

// Public Home
Route::get('/', [HomeController::class, 'index'])->name('public.home');
Route::get('/property/{slug}', [HomeController::class, 'propertyDetail'])->name('property.show');
Route::post('/inquiries', [HomeController::class, 'inquiry'])->name('inquiries.store');

// Admin Auth Routes (Using 'login' name consistently)
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin Protected Routes
Route::middleware(['auth:admin', 'prevent-back-history'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Category Routes
    Route::get('/admin/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('/admin/categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('/admin/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/admin/categories/{category}/edit', [CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('/admin/categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/admin/categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');
    Route::post('/categories/bulk-delete', [CategoryController::class, 'bulkDelete'])->name('admin.categories.bulk-delete');

    // Properties CRUD Routes
    Route::get('/admin/properties', [PropertyController::class, 'index'])->name('admin.properties.index');
    Route::get('/admin/properties/create', [PropertyController::class, 'create'])->name('admin.properties.create');
    Route::post('/admin/properties', [PropertyController::class, 'store'])->name('admin.properties.store');
    Route::get('/admin/properties/{property}/edit', [PropertyController::class, 'edit'])->name('admin.properties.edit');
    Route::get('/admin/properties/{property}', [PropertyController::class, 'show'])->name('admin.properties.show');
    Route::put('/admin/properties/{property}', [PropertyController::class, 'update'])->name('admin.properties.update');
    Route::delete('/admin/properties/{property}', [PropertyController::class, 'destroy'])->name('admin.properties.destroy');
    Route::post('/properties/bulk-delete', [PropertyController::class, 'bulkDelete'])->name('admin.properties.bulk-delete');

    // Inquiries Routes
    Route::get('/admin/inquiries', [InquiryController::class, 'index'])->name('admin.inquiries.index');
    Route::put('/admin/inquiries/{inquiry}/status', [InquiryController::class, 'updateStatus'])->name('admin.inquiries.updateStatus');
    Route::delete('/admin/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('admin.inquiries.destroy');
    Route::post('/inquiries/bulk-delete', [InquiryController::class, 'bulkDelete'])->name('admin.inquiries.bulk-delete');

    Route::get('/settings', [ProfileController::class, 'edit'])->name('admin.settings.edit');
    Route::put('/settings/update', [ProfileController::class, 'update'])->name('admin.settings.update');
    Route::put('/settings/password', [ProfileController::class, 'updatePassword'])->name('admin.settings.password');
});
