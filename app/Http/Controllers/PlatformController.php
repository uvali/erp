<?php

namespace App\Http\Controllers;

use App\Models\Platform;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class PlatformController extends Controller
{
    public function index(Request $request): Response
    {
        $platforms = Platform::query()
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('url', 'like', "%{$search}%");
            })
            ->when($request->type, function ($query, $type) {
                $query->where('type', $type);
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->withCount('subscriptions')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Platforms/Index', [
            'platforms' => $platforms,
            'filters' => $request->only(['search', 'type', 'status']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Platforms/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:website,social_media,application,other',
            'url' => 'nullable|url|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive,maintenance',
            'notes' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $platform = Platform::create($validated);

        return redirect()->route('platforms.show', $platform)
            ->with('success', 'Platformă creată cu succes.');
    }

    public function show(Platform $platform): Response
    {
        $platform->load(['subscriptions.service']);

        return Inertia::render('Platforms/Show', [
            'platform' => $platform,
        ]);
    }

    public function edit(Platform $platform): Response
    {
        return Inertia::render('Platforms/Edit', [
            'platform' => $platform,
        ]);
    }

    public function update(Request $request, Platform $platform): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:website,social_media,application,other',
            'url' => 'nullable|url|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive,maintenance',
            'notes' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $platform->update($validated);

        return redirect()->route('platforms.show', $platform)
            ->with('success', 'Platformă actualizată cu succes.');
    }

    public function destroy(Platform $platform): RedirectResponse
    {
        $platform->delete();

        return redirect()->route('platforms.index')
            ->with('success', 'Platformă ștearsă cu succes.');
    }
}
