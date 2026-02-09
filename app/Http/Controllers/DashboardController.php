<?php

namespace App\Http\Controllers;

use App\Models\Sponsor;
use App\Models\Contribution;
use App\Models\Task;
use App\Models\Employee;
use App\Models\Resource;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $stats = [
            'sponsors' => [
                'total' => Sponsor::count(),
                'active' => Sponsor::where('status', 'active')->count(),
            ],
            'contributions' => [
                'total' => Contribution::count(),
                'total_amount' => Contribution::where('status', 'received')->sum('amount'),
                'pending' => Contribution::where('status', 'pending')->count(),
            ],
            'tasks' => [
                'total' => Task::count(),
                'todo' => Task::where('status', 'todo')->count(),
                'in_progress' => Task::where('status', 'in_progress')->count(),
                'completed' => Task::where('status', 'completed')->count(),
                'overdue' => Task::where('status', '!=', 'completed')
                    ->where('status', '!=', 'cancelled')
                    ->whereNotNull('due_date')
                    ->where('due_date', '<', now())
                    ->count(),
            ],
            'employees' => [
                'total' => Employee::count(),
                'active' => Employee::where('status', 'active')->count(),
            ],
            'resources' => [
                'total' => Resource::count(),
                'low_stock' => Resource::whereColumn('quantity', '<=', 'min_quantity')->count(),
            ],
        ];

        $recentTasks = Task::with(['assignee', 'category'])
            ->latest()
            ->take(5)
            ->get();

        $upcomingTasks = Task::with(['assignee', 'category'])
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->whereNotNull('due_date')
            ->where('due_date', '>=', now())
            ->orderBy('due_date')
            ->take(5)
            ->get();

        $recentContributions = Contribution::with(['sponsor', 'contributionType'])
            ->latest()
            ->take(5)
            ->get();

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'recentTasks' => $recentTasks,
            'upcomingTasks' => $upcomingTasks,
            'recentContributions' => $recentContributions,
        ]);
    }
}
