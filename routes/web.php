<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\NotificationApiController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : view('welcome'))->name('home');
Route::get('/terms', fn () => view('legal.terms'))->name('terms');
Route::get('/privacy-policy', fn () => view('legal.privacy-policy'))->name('privacy-policy');
Route::middleware('guest')->group(function () { Route::get('/login', [AuthController::class, 'showLogin'])->name('login'); Route::post('/login', [AuthController::class, 'login'])->name('login.store'); });
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function () { Route::get('/dashboard', DashboardController::class)->name('dashboard'); Route::resource('transactions', TransactionController::class)->only(['index', 'store', 'destroy']); Route::get('/reports', [ReportController::class, 'index'])->name('reports.index'); Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export'); Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit'); Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update'); Route::get('/settings/google', [SettingsController::class, 'connectGoogle'])->name('settings.google.connect'); Route::get('/settings/google/callback', [SettingsController::class, 'googleCallback'])->name('settings.google.callback'); Route::post('/settings/google/disconnect', [SettingsController::class, 'disconnectGoogle'])->name('settings.google.disconnect'); Route::get('/settings/notificationflow.apk', [SettingsController::class, 'downloadApk'])->name('settings.notificationflow.download'); Route::post('/push-subscriptions', PushSubscriptionController::class)->name('push-subscriptions.store'); });
Route::prefix('api/notification')->group(function () { Route::post('/login', [NotificationApiController::class, 'login']); Route::middleware('throttle:120,1')->group(function () { Route::get('/settings', [NotificationApiController::class, 'settings']); Route::put('/settings', [NotificationApiController::class, 'updateSettings']); Route::post('/transactions', [NotificationApiController::class, 'import']); }); });
