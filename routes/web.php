<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseApplicationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminApplicationController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AdminReviewController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\NewsController;

Route::view('/', 'pages.home');

Route::get('/', [HomeController::class, 'index']);
Route::get('/courses', [CourseController::class, 'index']);
Route::get('/courses/{slug}', [CourseController::class, 'show']);
Route::get('/reviews', [ReviewController::class, 'index']);
Route::get('/news', [NewsController::class, 'index']);
Route::get('/news/{slug}', [NewsController::class, 'show']);
Route::get('/equipment', [EquipmentController::class, 'index']);
//Route::view('/reviews', 'pages.reviews');
Route::view('/faq', 'pages.faq');
//Route::view('/contact', 'pages.contact');
Route::get('/contact', [ContactController::class, 'show']);
Route::post('/contact', [ContactController::class, 'send']);
Route::get('/contact/success', [ContactController::class, 'success'])->name('contact.success');
Route::get('/admin/contacts', [AdminContactController::class, 'index']);

Route::middleware('auth')->group(function () {
    Route::post('/courses/{slug}/apply', [CourseApplicationController::class, 'store']);
    Route::view('/application-success', 'pages.application-success')->name('application.success');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/admin', [AdminApplicationController::class, 'index'])->name('admin.index');
    Route::post('/admin/applications/{id}/status', [AdminApplicationController::class, 'updateStatus'])->name('admin.applications.status');
    Route::post('/reviews', [ReviewController::class, 'store'])->middleware('auth');
    Route::post('/reviews', [ReviewController::class, 'store']);
    Route::get('/admin/reviews', [AdminReviewController::class, 'index']);
    Route::post('/admin/reviews/{id}/approve', [AdminReviewController::class, 'approve']);
    Route::post('/admin/reviews/{id}/reject', [AdminReviewController::class, 'reject']);
    Route::get('/apply', [CourseApplicationController::class, 'create']);
    Route::post('/apply', [CourseApplicationController::class, 'store']);
});

//require __DIR__.'/auth.php';
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
