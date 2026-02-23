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
use App\Http\Controllers\PerformanceReviewController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PlatformController;
use App\Http\Controllers\SubscriptionController;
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
    Route::resource('services', ServiceController::class);

    // Platforms
    Route::resource('platforms', PlatformController::class);

    // Subscriptions
    Route::resource('subscriptions', SubscriptionController::class);

    // Resources
    Route::get('resources/categories', [ResourceController::class, 'categories'])->name('resources.categories');
    Route::post('resources/categories', [ResourceController::class, 'storeCategory'])->name('resources.categories.store');
    Route::put('resources/categories/{category}', [ResourceController::class, 'updateCategory'])->name('resources.categories.update');
    Route::delete('resources/categories/{category}', [ResourceController::class, 'destroyCategory'])->name('resources.categories.destroy');
    Route::post('resources/{resource}/allocate', [ResourceController::class, 'allocate'])->name('resources.allocate');
    Route::resource('resources', ResourceController::class);

    // HR - Employees
    Route::get('hr/employees', fn () => redirect()->route('employees.index'))->name('hr.employees.redirect');
    Route::post('employees/{employee}/reviews', [PerformanceReviewController::class, 'store'])->name('employees.reviews.store');
    Route::put('employees/{employee}/reviews/{review}', [PerformanceReviewController::class, 'update'])->name('employees.reviews.update');
    Route::delete('employees/{employee}/reviews/{review}', [PerformanceReviewController::class, 'destroy'])->name('employees.reviews.destroy');
    Route::resource('employees', EmployeeController::class);

    // HR - Teams
    Route::post('teams/{team}/members', [TeamController::class, 'addMember'])->name('teams.add-member');
    Route::delete('teams/{team}/members/{employee}', [TeamController::class, 'removeMember'])->name('teams.remove-member');
    Route::resource('teams', TeamController::class);

    // Tasks
    Route::get('tasks/kanban', [TaskController::class, 'kanban'])->name('tasks.kanban');
    Route::get('tasks/categories', [TaskController::class, 'categories'])->name('tasks.categories');
    Route::post('tasks/categories', [TaskController::class, 'storeCategory'])->name('tasks.categories.store');
    Route::put('tasks/categories/{category}', [TaskController::class, 'updateCategory'])->name('tasks.categories.update');
    Route::delete('tasks/categories/{category}', [TaskController::class, 'destroyCategory'])->name('tasks.categories.destroy');
    Route::patch('tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.update-status');
    Route::post('tasks/{task}/comments', [TaskController::class, 'addComment'])->name('tasks.comments.store');
    Route::post('tasks/{task}/time-entries', [TaskController::class, 'storeTimeEntry'])->name('tasks.time-entries.store');
    Route::delete('tasks/{task}/time-entries/{entry}', [TaskController::class, 'destroyTimeEntry'])->name('tasks.time-entries.destroy');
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
