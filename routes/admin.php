<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ServiceWorkerController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ServiceRequestController;

Route::get('/login', [AuthController::class, 'show'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.perform');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::redirect('/', '/login');


Route::get('/admin/service-workers', [ServiceWorkerController::class, 'index'])
     ->name('admin.workers.index');


Route::fallback(function () {
    return redirect()->route('login');
});

Route::get('/admin_dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::get('/admin_notifications', function () {
    return view('admin.notifications');
});

Route::get('/admin_edit-profile', function () {
    return view('admin.edit_profile');
});

Route::get('/admin_dashboardV2', function () {
    return view('admin.dashboardV2');
});

Route::get('/announcements',            [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/announcements/create',     [AnnouncementController::class, 'create'])->name('announcements.create');
Route::post('/announcements',           [AnnouncementController::class, 'store'])->name('announcements.store');

Route::get('/announcements/{announcement}',          [AnnouncementController::class, 'show'])->name('announcements.show');
Route::get('/announcements/{announcement}/edit',     [AnnouncementController::class, 'edit'])->name('announcements.edit');
Route::put('/announcements/{announcement}',          [AnnouncementController::class, 'update'])->name('announcements.update');
Route::delete('/announcements/{announcement}',       [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

Route::get('/admin_manage-accounts', function () {
    return view('admin.manage_accounts');
});

// routes/web.php

Route::get('/admin/accounts',                [AccountController::class, 'index'])->name('admin.accounts.index');
Route::get('/admin/accounts/create',         [AccountController::class, 'create'])->name('admin.accounts.create');
Route::post('/admin/accounts',               [AccountController::class, 'store'])->name('admin.accounts.store');

// If you DID NOT add getRouteKeyName(), use {user:public_id}:
Route::get('/admin/accounts/{user}/edit',    [AccountController::class, 'edit'])->name('admin.accounts.edit');
Route::put('/admin/accounts/{user}',         [AccountController::class, 'update'])->name('admin.accounts.update');

Route::patch('/admin/accounts/{user}/status',[AccountController::class, 'toggleStatus'])->name('admin.accounts.status');
Route::delete('/admin/accounts/{user}',      [AccountController::class, 'destroy'])->name('admin.accounts.destroy');

Route::get('/service-requests',               [ServiceRequestController::class, 'index'])->name('service_requests.index');
Route::get('/service-requests/create',        [ServiceRequestController::class, 'create'])->name('service_requests.create');
Route::post('/service-requests',              [ServiceRequestController::class, 'store'])->name('service_requests.store');
Route::get('/service-requests/{serviceRequest}',       [ServiceRequestController::class, 'show'])->name('service_requests.show');
Route::get('/service-requests/{serviceRequest}/edit', [ServiceRequestController::class, 'edit'])->name('service_requests.edit');
Route::put('/service-requests/{serviceRequest}',      [ServiceRequestController::class, 'update'])->name('service_requests.update');
Route::delete('/service-requests/{serviceRequest}',   [ServiceRequestController::class, 'destroy'])->name('service_requests.destroy');

Route::get('/admin_feedback', function () {
    return view('admin.feedback');
});