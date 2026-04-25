<?php

use App\Http\Controllers\TelegramController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Telegram webhook
Route::post('/telegram/webhook', [TelegramController::class, 'handle']);
Route::get('/telegram/webhook', [TelegramController::class, 'handle']);

// Admin auth
Route::get('/admin/login', [AdminController::class, 'loginPage'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Admin panel
Route::prefix('admin')->middleware('admin.auth')->group(function () {
    Route::get('/',                    [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/users',               [AdminController::class, 'users'])->name('admin.users');
    Route::get('/messages',            [AdminController::class, 'messages'])->name('admin.messages');
    Route::get('/courses',             [AdminController::class, 'courses'])->name('admin.courses');
    Route::post('/courses',            [AdminController::class, 'storeCourse'])->name('admin.courses.store');
    Route::delete('/courses/{id}',     [AdminController::class, 'deleteCourse'])->name('admin.courses.delete');
    Route::get('/schedules',           [AdminController::class, 'schedules'])->name('admin.schedules');
    Route::post('/schedules',          [AdminController::class, 'storeSchedule'])->name('admin.schedules.store');
    Route::delete('/schedules/{id}',   [AdminController::class, 'deleteSchedule'])->name('admin.schedules.delete');
    Route::get('/registrations',       [AdminController::class, 'registrations'])->name('admin.registrations');
    Route::post('/registrations/{id}', [AdminController::class, 'updateRegistration'])->name('admin.registrations.update');
    Route::post('/broadcast',          [AdminController::class, 'broadcast'])->name('admin.broadcast');
});
