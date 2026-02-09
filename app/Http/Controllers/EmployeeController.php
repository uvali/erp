<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Team;
use App\Models\Leave;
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
            'address' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'cnp' => 'nullable|string|size:13',
            'type' => 'required|in:employee,volunteer,contractor',
            'position' => 'required|string|max:255',
            'team_id' => 'nullable|exists:teams,id',
            'hire_date' => 'required|date',
            'salary' => 'nullable|numeric|min:0',
            'currency' => 'required|string|size:3',
            'contract_type' => 'required|in:full_time,part_time,volunteer,project',
            'hours_per_week' => 'nullable|integer|min:1|max:168',
            'status' => 'required|in:active,inactive,on_leave',
            'skills' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $employee = Employee::create($validated);

        return redirect()->route('employees.show', $employee)
            ->with('success', 'Angajat creat cu succes.');
    }

    public function show(Employee $employee): Response
    {
        $employee->load(['primaryTeam', 'teams', 'performanceReviews.reviewer', 'leaves', 'leadsTeams']);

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
            'address' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'cnp' => 'nullable|string|size:13',
            'type' => 'required|in:employee,volunteer,contractor',
            'position' => 'required|string|max:255',
            'team_id' => 'nullable|exists:teams,id',
            'hire_date' => 'required|date',
            'end_date' => 'nullable|date|after:hire_date',
            'salary' => 'nullable|numeric|min:0',
            'currency' => 'required|string|size:3',
            'contract_type' => 'required|in:full_time,part_time,volunteer,project',
            'hours_per_week' => 'nullable|integer|min:1|max:168',
            'status' => 'required|in:active,inactive,on_leave',
            'skills' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $employee->update($validated);

        return redirect()->route('employees.show', $employee)
            ->with('success', 'Angajat actualizat cu succes.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Angajat șters cu succes.');
    }

    public function leaves(): Response
    {
        $leaves = Leave::with(['employee', 'approvedBy'])
            ->latest()
            ->paginate(15);

        $pendingLeaves = Leave::with('employee')
            ->where('status', 'pending')
            ->get();

        return Inertia::render('HR/Leaves/Index', [
            'leaves' => $leaves,
            'pendingLeaves' => $pendingLeaves,
        ]);
    }

    public function storeLeave(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type' => 'required|in:vacation,sick,personal,unpaid,other',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $startDate = \Carbon\Carbon::parse($validated['start_date']);
        $endDate = \Carbon\Carbon::parse($validated['end_date']);
        $validated['days'] = $startDate->diffInDays($endDate) + 1;

        Leave::create($validated);

        return redirect()->route('hr.leaves')
            ->with('success', 'Cerere de concediu înregistrată.');
    }

    public function approveLeave(Leave $leave): RedirectResponse
    {
        $leave->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('hr.leaves')
            ->with('success', 'Concediu aprobat.');
    }

    public function rejectLeave(Leave $leave): RedirectResponse
    {
        $leave->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('hr.leaves')
            ->with('success', 'Concediu respins.');
    }
}
