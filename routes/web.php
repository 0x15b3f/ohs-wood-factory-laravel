<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
 * مسارات المشروع تطابق أسماء صفحات الحزمة الأصلية (بدون امتداد .html)
 * حتى يبقى تنقل المشروع نفسه كما هو.
 */
Route::get('/', [PageController::class, 'index'])->name('index');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

$pages = [
    'worker-login-portal',
    'worker-register-portal',
    'worker-home',
    'worker-incident-form',
    'worker-records-guidelines',
    'safety-admin-dashboard',
    'safety-home',
    'incident-register',
    'incident-report',
    'risk-assessment',
    'safety-operations',
    'field-safety-dashboard',
    'admin-dashboard-overview',
    'admin-dashboard-alerts',
    'users-permissions',
];

/*
 * الصفحات مفتوحة بدون حماية دور بقرار من صاحب المشروع (نسخة ديمو).
 * تسجيل الدخول حقيقي، لكن الوصول للصفحات لا يتطلب جلسة ولا يتحقق من الدور.
 * لإضافة الحماية لاحقاً: Route::middleware(['auth'])->group(...) أو middleware للدور.
 */
foreach ($pages as $page) {
    Route::get('/'.$page, fn () => view('pages.'.$page))->name($page);
}
