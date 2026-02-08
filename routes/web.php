<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketCategoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Auth::routes([
    'register' => true, // Set to false if you don't want registration
    'reset' => true,    // Password reset routes
    'verify' => false,  // Email verification routes
]);

// Public Routes
Route::get('/', function () {
    return view('pages.home');
})->name('home');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/dashboard-stats', [DashboardController::class, 'getStats'])->name('api.dashboard-stats');

    // Profile Routes
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
        Route::put('/avatar', [ProfileController::class, 'updateAvatar'])->name('avatar.update');
    });

    // Ticket Routes
    Route::prefix('tickets')->name('tickets.')->group(function () {
        // Standard CRUD routes
        Route::get('/', [TicketController::class, 'index'])->name('index');
        Route::get('/create', [TicketController::class, 'create'])->name('create');
        Route::post('/', [TicketController::class, 'store'])->name('store');
        Route::get('/{ticket}', [TicketController::class, 'show'])->name('show');
        Route::get('/{ticket}/edit', [TicketController::class, 'edit'])->name('edit');
        Route::put('/{ticket}', [TicketController::class, 'update'])->name('update');
        Route::delete('/{ticket}', [TicketController::class, 'destroy'])->name('destroy');

        // Ticket Actions
        Route::post('/{ticket}/assign', [TicketController::class, 'assign'])->name('assign');
        Route::post('/{ticket}/reply', [TicketController::class, 'addReply'])->name('reply');
        Route::post('/{ticket}/status', [TicketController::class, 'updateStatus'])->name('status.update');
        Route::post('/{ticket}/close', [TicketController::class, 'close'])->name('close');
        Route::post('/{ticket}/reopen', [TicketController::class, 'reopen'])->name('reopen');

        // Bulk Actions
        Route::post('/bulk/assign', [TicketController::class, 'bulkAssign'])->name('bulk.assign');
        Route::post('/bulk/status', [TicketController::class, 'bulkStatus'])->name('bulk.status');
        Route::post('/bulk/delete', [TicketController::class, 'bulkDelete'])->name('bulk.delete');

        // Export
        Route::get('/export', [TicketController::class, 'export'])->name('export');
    });

    // Notification Routes
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
        Route::post('/{notification}/mark-read', [NotificationController::class, 'markAsRead'])->name('mark-read');
        Route::delete('/{notification}', [NotificationController::class, 'destroy'])->name('destroy');
        Route::delete('/', [NotificationController::class, 'clearAll'])->name('clear-all');
    });

    // Admin Routes (Requires admin role)
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {

        // Admin Dashboard
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/stats', [AdminController::class, 'stats'])->name('stats');

        // User Management
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [AdminController::class, 'users'])->name('index');
            Route::get('/create', [AdminController::class, 'createUser'])->name('create');
            Route::post('/', [AdminController::class, 'storeUser'])->name('store');
            Route::get('/{user}', [AdminController::class, 'showUser'])->name('show');
            Route::get('/{user}/edit', [AdminController::class, 'editUser'])->name('edit');
            Route::put('/{user}', [AdminController::class, 'updateUser'])->name('update');
            Route::delete('/{user}', [AdminController::class, 'destroyUser'])->name('destroy');
            Route::put('/{user}/toggle-status', [AdminController::class, 'toggleUserStatus'])->name('toggle-status');
            Route::put('/{user}/change-role', [AdminController::class, 'changeUserRole'])->name('change-role');
            Route::get('/export', [AdminController::class, 'exportUsers'])->name('export');
        });

        // Category Management
        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [TicketCategoryController::class, 'index'])->name('index');
            Route::get('/create', [TicketCategoryController::class, 'create'])->name('create');
            Route::post('/', [TicketCategoryController::class, 'store'])->name('store');
            Route::get('/{category}', [TicketCategoryController::class, 'show'])->name('show');
            Route::get('/{category}/edit', [TicketCategoryController::class, 'edit'])->name('edit');
            Route::put('/{category}', [TicketCategoryController::class, 'update'])->name('update');
            Route::delete('/{category}', [TicketCategoryController::class, 'destroy'])->name('destroy');
            Route::put('/{category}/toggle-status', [TicketCategoryController::class, 'toggleStatus'])->name('toggle-status');
        });

        // Report Routes
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/tickets', [ReportController::class, 'ticketReport'])->name('tickets');
            Route::get('/performance', [ReportController::class, 'performanceReport'])->name('performance');
            Route::get('/sla', [ReportController::class, 'slaReport'])->name('sla');
            Route::get('/export/{type}', [ReportController::class, 'export'])->name('export');
            Route::post('/generate', [ReportController::class, 'generate'])->name('generate');
        });

        // System Settings (if needed)
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [AdminController::class, 'settings'])->name('index');
            Route::put('/', [AdminController::class, 'updateSettings'])->name('update');
            Route::get('/sla', [AdminController::class, 'slaSettings'])->name('sla');
            Route::put('/sla', [AdminController::class, 'updateSlaSettings'])->name('sla.update');
        });

        // Audit Logs
        Route::get('/audit-logs', [AdminController::class, 'auditLogs'])->name('audit-logs');

        // Backup Management
        Route::prefix('backups')->name('backups.')->group(function () {
            Route::get('/', [AdminController::class, 'backups'])->name('index');
            Route::post('/create', [AdminController::class, 'createBackup'])->name('create');
            Route::delete('/{backup}', [AdminController::class, 'deleteBackup'])->name('delete');
            Route::post('/{backup}/restore', [AdminController::class, 'restoreBackup'])->name('restore');
            Route::get('/{backup}/download', [AdminController::class, 'downloadBackup'])->name('download');
        });
    });

    // IT Support/Operator Routes (Additional permissions)
    Route::middleware(['role:it_support,it_operator'])->group(function () {
        // Additional routes for support staff
        Route::get('/my-assigned-tickets', [TicketController::class, 'myAssignedTickets'])->name('tickets.my-assigned');
        Route::get('/unassigned-tickets', [TicketController::class, 'unassignedTickets'])->name('tickets.unassigned');
        Route::get('/overdue-tickets', [TicketController::class, 'overdueTickets'])->name('tickets.overdue');
    });

    // API Routes for AJAX requests
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/ticket-stats', [DashboardController::class, 'ticketStats'])->name('ticket-stats');
        Route::get('/user-search', [TicketController::class, 'searchUsers'])->name('user-search');
        Route::get('/category-stats', [TicketCategoryController::class, 'stats'])->name('category-stats');
        Route::get('/notification-count', [NotificationController::class, 'count'])->name('notification-count');
    });
});