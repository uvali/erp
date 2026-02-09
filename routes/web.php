<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SponsorController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\ContributionController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return redirect()->route('login');
    });

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Sponsors
    Route::resource('sponsors', SponsorController::class);
    Route::post('sponsors/{sponsor}/contacts', [SponsorController::class, 'storeContact'])->name('sponsors.contacts.store');
    Route::put('sponsors/{sponsor}/contacts/{contact}', [SponsorController::class, 'updateContact'])->name('sponsors.contacts.update');
    Route::delete('sponsors/{sponsor}/contacts/{contact}', [SponsorController::class, 'destroyContact'])->name('sponsors.contacts.destroy');

    // Contracts
    Route::resource('contracts', ContractController::class);

    // Contributions
    Route::resource('contributions', ContributionController::class);

    // Services
    Route::get('services/subscriptions', [ServiceController::class, 'subscriptions'])->name('services.subscriptions');
    Route::post('services/subscriptions', [ServiceController::class, 'storeSubscription'])->name('services.subscriptions.store');
    Route::get('services/platforms', [ServiceController::class, 'platforms'])->name('services.platforms');
    Route::post('services/platforms', [ServiceController::class, 'storePlatform'])->name('services.platforms.store');
    Route::resource('services', ServiceController::class);

    // Resources
    Route::get('resources/categories', [ResourceController::class, 'categories'])->name('resources.categories');
    Route::post('resources/{resource}/allocate', [ResourceController::class, 'allocate'])->name('resources.allocate');
    Route::resource('resources', ResourceController::class);

    // HR - Employees
    Route::get('hr/leaves', [EmployeeController::class, 'leaves'])->name('hr.leaves');
    Route::post('hr/leaves', [EmployeeController::class, 'storeLeave'])->name('hr.leaves.store');
    Route::post('hr/leaves/{leave}/approve', [EmployeeController::class, 'approveLeave'])->name('hr.leaves.approve');
    Route::post('hr/leaves/{leave}/reject', [EmployeeController::class, 'rejectLeave'])->name('hr.leaves.reject');
    Route::resource('employees', EmployeeController::class);

    // HR - Teams
    Route::post('teams/{team}/members', [TeamController::class, 'addMember'])->name('teams.add-member');
    Route::delete('teams/{team}/members/{employee}', [TeamController::class, 'removeMember'])->name('teams.remove-member');
    Route::resource('teams', TeamController::class);

    // Tasks
    Route::get('tasks/kanban', [TaskController::class, 'kanban'])->name('tasks.kanban');
    Route::get('tasks/categories', [TaskController::class, 'categories'])->name('tasks.categories');
    Route::patch('tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.update-status');
    Route::post('tasks/{task}/comments', [TaskController::class, 'addComment'])->name('tasks.comments.store');
    Route::resource('tasks', TaskController::class);

    // Profile (for all authenticated users)
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // User Management (admin only)
    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });
});
