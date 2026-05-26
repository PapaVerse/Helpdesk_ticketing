<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\NotificationController;

// --- System Global Real-time Asset Queries ---
Route::get('/notifications/count', [NotificationController::class, 'getCount'])->middleware('auth');

// --- Global Ticket Messaging & Status Updates ---
Route::patch('/tickets/{id}/status', [TicketController::class, 'updateStatus'])->name('tickets.updateStatus')->middleware('auth');
Route::post('/tickets/{ticket}/read', [TicketController::class, 'markAsRead'])->middleware('auth');
Route::get('/tickets/submitted', [TicketController::class, 'showSubmitted'])->middleware('auth');
Route::post('/tickets/store', [TicketController::class, 'store'])->middleware('auth');
Route::post('/tickets/{ticket}/messages', [TicketController::class, 'sendMessage'])->middleware('auth');

// --- Static Legal & Informational View Maps ---
Route::get('/privacy', function () { return view('privacy'); })->name('privacy');
Route::get('/support', function () { return view('support'); })->name('support');

// --- Authentication Gateway Handlers ---
Route::get('/', function () { return view('welcome'); });

Route::get('/login', function () {
    if (Auth::check()) {
        $role = Auth::user()->role ? strtolower(trim(Auth::user()->role)) : 'employee';
        return redirect("/{$role}/dashboard");
    }
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/forgot-password/send-code', [AuthController::class, 'sendResetCode']);
Route::post('/forgot-password/verify-and-update', [AuthController::class, 'verifyAndUpdatePassword']);

// --- Authenticated & Active User Group Layout ---
Route::middleware(['auth', 'active'])->group(function () {
    
    // Technician Control Space
    Route::get('/technician/dashboard', [TicketController::class, 'showDashboard']);

    // Standard Employee Dashboard Fallback Redirect View Wrapper
    Route::get('/employee/dashboard', function () {
        $role = Auth::user()->role ? strtolower(trim(Auth::user()->role)) : 'employee';
        if ($role !== 'employee') return redirect("/{$role}/dashboard");
        return view('dashboard.employee');
    });

    // Profile Management System Actions
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'updateProfile']);
    Route::post('/users', [ProfileController::class, 'store']);
    Route::patch('/users/{user}/status', [ProfileController::class, 'updateStatus']);
    
    // System Activity Audit Logging Trackers
    Route::get('/audit-logs', [ProfileController::class, 'showAuditLogs']);
    Route::get('/audit-logs/export', [ProfileController::class, 'exportAuditLogs']);
});

// --- Dedicated Admin Role Restricted Routes Area ---
Route::middleware(['auth', 'admin'])->group(function () {
    // Dashboard Panel Analytics View
    Route::get('/admin/dashboard', [TicketController::class, 'adminDashboard'])->name('dashboard.admin');
    
    // Support Ticket Core Exports (CRITICAL: Must sit ABOVE resource wildcard IDs to avoid conflict matching)
    Route::get('/admin/tickets/export', [TicketController::class, 'exportTickets'])->name('admin.tickets.export');
    
    // Support Ticket List Index & Deep Tracking Inspection Links
    Route::get('/admin/tickets', [TicketController::class, 'adminIndex'])->name('admin.tickets.index');
    Route::get('/admin/tickets/{id}', [TicketController::class, 'adminShow'])->name('admin.tickets.show');
    
    // Administrative User Access Credential Overrides
    Route::post('/users/override-password', [UserController::class, 'overridePassword']);
});