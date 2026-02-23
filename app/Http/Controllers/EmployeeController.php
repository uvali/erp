<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class EmployeeController extends Controller
{
    public function index(Request $request): Response
    {
        $employees = Employee::with(['primaryTeam', 'user'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('position', 'like', "%{$search}%");
                });
            })
            ->when($request->team, function ($query, $team) {
                $query->where('team_id', $team);
            })
            ->when($request->type, function ($query, $type) {
                $query->where('type', $type);
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('HR/Employees/Index', [
            'employees' => $employees,
            'teams' => Team::where('is_active', true)->get(['id', 'name']),
            'filters' => $request->only(['search', 'team', 'type', 'status']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('HR/Employees/Create', [
            'teams' => Team::where('is_active', true)->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'nullable|string|max:50',
            'type' => 'required|in:employee,volunteer,contractor',
            'position' => 'required|string|max:255',
            'team_id' => 'nullable|exists:teams,id',
            'hire_date' => 'required|date',
            'contract_type' => 'required|in:full_time,part_time,volunteer,project',
            'status' => 'required|in:active,inactive,on_leave',
        ]);

        $employee = Employee::create($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Angajat creat cu succes.');
    }

    public function show(Employee $employee): Response
    {
        $employee->load(['primaryTeam', 'teams', 'performanceReviews.reviewer', 'leadsTeams']);

        return Inertia::render('HR/Employees/Show', [
            'employee' => $employee,
        ]);
    }

    public function edit(Employee $employee): Response
    {
        return Inertia::render('HR/Employees/Edit', [
            'employee' => $employee,
            'teams' => Team::where('is_active', true)->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'phone' => 'nullable|string|max:50',
            'type' => 'required|in:employee,volunteer,contractor',
            'position' => 'required|string|max:255',
            'team_id' => 'nullable|exists:teams,id',
            'hire_date' => 'required|date',
            'contract_type' => 'required|in:full_time,part_time,volunteer,project',
            'status' => 'required|in:active,inactive,on_leave',
        ]);

        $employee->update($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Angajat actualizat cu succes.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Angajat șters cu succes.');
    }
}
