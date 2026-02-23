<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskCategory;
use App\Models\TaskComment;
use App\Models\TaskTimeEntry;
use App\Models\Team;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class TaskController extends Controller
{
    public function index(Request $request): Response
    {
        $tasks = Task::with(['category', 'assignee', 'creator', 'team'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->priority, function ($query, $priority) {
                $query->where('priority', $priority);
            })
            ->when($request->category, function ($query, $category) {
                $query->where('category_id', $category);
            })
            ->when($request->assignee, function ($query, $assignee) {
                $query->where('assigned_to', $assignee);
            })
            ->when($request->team, function ($query, $team) {
                $query->where('team_id', $team);
            })
            ->whereNull('parent_id')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Tasks/Index', [
            'tasks' => $tasks,
            'categories' => TaskCategory::where('is_active', true)->get(),
            'teams' => Team::where('is_active', true)->get(['id', 'name']),
            'employees' => Employee::where('status', 'active')->get(['id', 'first_name', 'last_name']),
            'filters' => $request->only(['search', 'status', 'priority', 'category', 'assignee', 'team']),
        ]);
    }

    public function kanban(Request $request): Response
    {
        $tasks = Task::with(['category', 'assignee', 'creator'])
            ->when($request->team, function ($query, $team) {
                $query->where('team_id', $team);
            })
            ->whereNull('parent_id')
            ->whereNotIn('status', ['cancelled'])
            ->orderBy('order')
            ->get()
            ->groupBy('status');

        return Inertia::render('Tasks/Kanban', [
            'tasks' => $tasks,
            'teams' => Team::where('is_active', true)->get(['id', 'name']),
            'categories' => TaskCategory::where('is_active', true)->get(),
            'employees' => Employee::where('status', 'active')->get(['id', 'first_name', 'last_name']),
            'filters' => $request->only(['team']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Tasks/Create', [
            'categories' => TaskCategory::where('is_active', true)->get(),
            'teams' => Team::where('is_active', true)->get(['id', 'name']),
            'employees' => Employee::where('status', 'active')->get(['id', 'first_name', 'last_name']),
            'parentTasks' => Task::whereNull('parent_id')
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->get(['id', 'title']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:task_categories,id',
            'assigned_to' => 'nullable|exists:employees,id',
            'team_id' => 'nullable|exists:teams,id',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:todo,in_progress,review,completed,cancelled',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
            'estimated_hours' => 'nullable|integer|min:1',
            'parent_id' => 'nullable|exists:tasks,id',
        ]);

        $validated['created_by'] = auth()->id();

        $task = Task::create($validated);

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Sarcină creată cu succes.');
    }

    public function show(Task $task): Response
    {
        $task->load([
            'category',
            'assignee',
            'creator',
            'team',
            'parent',
            'subtasks.assignee',
            'comments.user',
            'comments.replies.user',
            'attachments.uploader',
            'timeEntries.user',
        ]);

        return Inertia::render('Tasks/Show', [
            'task' => $task,
            'categories' => TaskCategory::where('is_active', true)->get(),
            'employees' => Employee::where('status', 'active')->get(['id', 'first_name', 'last_name']),
        ]);
    }

    public function edit(Task $task): Response
    {
        return Inertia::render('Tasks/Edit', [
            'task' => $task,
            'categories' => TaskCategory::where('is_active', true)->get(),
            'teams' => Team::where('is_active', true)->get(['id', 'name']),
            'employees' => Employee::where('status', 'active')->get(['id', 'first_name', 'last_name']),
            'parentTasks' => Task::whereNull('parent_id')
                ->where('id', '!=', $task->id)
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->get(['id', 'title']),
        ]);
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:task_categories,id',
            'assigned_to' => 'nullable|exists:employees,id',
            'team_id' => 'nullable|exists:teams,id',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:todo,in_progress,review,completed,cancelled',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
            'estimated_hours' => 'nullable|integer|min:1',
            'actual_hours' => 'nullable|integer|min:0',
            'parent_id' => 'nullable|exists:tasks,id',
        ]);

        if ($validated['status'] === 'completed' && $task->status !== 'completed') {
            $validated['completed_at'] = now();
        }

        $task->update($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Sarcină actualizată cu succes.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Sarcină ștearsă cu succes.');
    }

    public function updateStatus(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:todo,in_progress,review,completed,cancelled',
        ]);

        if ($validated['status'] === 'completed' && $task->status !== 'completed') {
            $task->completed_at = now();
        }

        $task->status = $validated['status'];
        $task->save();

        return back()->with('success', 'Status actualizat.');
    }

    public function addComment(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'content' => 'required|string',
            'parent_id' => 'nullable|exists:task_comments,id',
        ]);

        $task->comments()->create([
            'user_id' => auth()->id(),
            'content' => $validated['content'],
            'parent_id' => $validated['parent_id'] ?? null,
        ]);

        return back()->with('success', 'Comentariu adăugat.');
    }

    public function categories(): Response
    {
        $categories = TaskCategory::withCount('tasks')->get();

        return Inertia::render('Tasks/Categories', [
            'categories' => $categories,
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        // Ensure unique slug
        $originalSlug = $validated['slug'];
        $counter = 1;
        while (TaskCategory::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        TaskCategory::create($validated);

        return redirect()->route('tasks.categories')
            ->with('success', 'Categorie creată cu succes.');
    }

    public function updateCategory(Request $request, TaskCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        // Ensure unique slug (excluding current category)
        $originalSlug = $validated['slug'];
        $counter = 1;
        while (TaskCategory::where('slug', $validated['slug'])->where('id', '!=', $category->id)->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        $category->update($validated);

        return redirect()->route('tasks.categories')
            ->with('success', 'Categorie actualizată cu succes.');
    }

    public function destroyCategory(TaskCategory $category): RedirectResponse
    {
        if ($category->tasks()->count() > 0) {
            return redirect()->route('tasks.categories')
                ->with('error', 'Nu se poate șterge o categorie care are sarcini asociate.');
        }

        $category->delete();

        return redirect()->route('tasks.categories')
            ->with('success', 'Categorie ștearsă cu succes.');
    }

    public function storeTimeEntry(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'started_at' => 'required|date',
            'ended_at' => 'required|date|after:started_at',
            'description' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();

        $task->timeEntries()->create($validated);

        return back()->with('success', 'Timp înregistrat cu succes.');
    }

    public function destroyTimeEntry(Task $task, TaskTimeEntry $entry): RedirectResponse
    {
        abort_if($entry->task_id !== $task->id, 404);

        $entry->delete();

        return back()->with('success', 'Înregistrare ștearsă cu succes.');
    }
}
