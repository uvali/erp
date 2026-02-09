<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Str;

class TeamController extends Controller
{
    public function index(Request $request): Response
    {
        $teams = Team::with(['leader', 'parent'])
            ->withCount('activeMembers')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($request->has('active'), function ($query) use ($request) {
                $query->where('is_active', $request->boolean('active'));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('HR/Teams/Index', [
            'teams' => $teams,
            'filters' => $request->only(['search', 'active']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('HR/Teams/Create', [
            'parentTeams' => Team::where('is_active', true)->get(['id', 'name']),
            'employees' => Employee::where('status', 'active')->get(['id', 'first_name', 'last_name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:teams,id',
            'leader_id' => 'nullable|exists:employees,id',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $team = Team::create($validated);

        return redirect()->route('teams.show', $team)
            ->with('success', 'Echipă creată cu succes.');
    }

    public function show(Team $team): Response
    {
        $team->load(['leader', 'parent', 'children', 'activeMembers', 'tasks' => function ($query) {
            $query->whereNotIn('status', ['completed', 'cancelled'])->latest()->take(5);
        }]);

        return Inertia::render('HR/Teams/Show', [
            'team' => $team,
            'availableEmployees' => Employee::where('status', 'active')
                ->whereNotIn('id', $team->members->pluck('id'))
                ->get(['id', 'first_name', 'last_name', 'position']),
        ]);
    }

    public function edit(Team $team): Response
    {
        return Inertia::render('HR/Teams/Edit', [
            'team' => $team,
            'parentTeams' => Team::where('is_active', true)
                ->where('id', '!=', $team->id)
                ->get(['id', 'name']),
            'employees' => Employee::where('status', 'active')->get(['id', 'first_name', 'last_name']),
        ]);
    }

    public function update(Request $request, Team $team): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:teams,id',
            'leader_id' => 'nullable|exists:employees,id',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $team->update($validated);

        return redirect()->route('teams.show', $team)
            ->with('success', 'Echipă actualizată cu succes.');
    }

    public function destroy(Team $team): RedirectResponse
    {
        $team->delete();

        return redirect()->route('teams.index')
            ->with('success', 'Echipă ștearsă cu succes.');
    }

    public function addMember(Request $request, Team $team): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'role' => 'nullable|string|max:100',
        ]);

        $team->members()->attach($validated['employee_id'], [
            'role' => $validated['role'] ?? null,
            'joined_at' => now(),
            'is_active' => true,
        ]);

        return redirect()->route('teams.show', $team)
            ->with('success', 'Membru adăugat cu succes.');
    }

    public function removeMember(Team $team, Employee $employee): RedirectResponse
    {
        $team->members()->updateExistingPivot($employee->id, [
            'is_active' => false,
            'left_at' => now(),
        ]);

        return redirect()->route('teams.show', $team)
            ->with('success', 'Membru eliminat cu succes.');
    }
}
