<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Platform;
use App\Models\ServiceSubscription;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index(Request $request): Response
    {
        $services = Service::when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->type, function ($query, $type) {
                $query->where('type', $type);
            })
            ->withCount('subscriptions')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $platforms = Platform::when($request->platform_search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->withCount('subscriptions')
            ->get();

        return Inertia::render('Services/Index', [
            'services' => $services,
            'platforms' => $platforms,
            'filters' => $request->only(['search', 'status', 'type']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Services/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:internal,external,both',
            'status' => 'required|in:active,inactive,planned',
            'cost' => 'nullable|numeric|min:0',
            'currency' => 'required|string|size:3',
            'notes' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $service = Service::create($validated);

        return redirect()->route('services.show', $service)
            ->with('success', 'Serviciu creat cu succes.');
    }

    public function show(Service $service): Response
    {
        $service->load('subscriptions');

        return Inertia::render('Services/Show', [
            'service' => $service,
        ]);
    }

    public function edit(Service $service): Response
    {
        return Inertia::render('Services/Edit', [
            'service' => $service,
        ]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:internal,external,both',
            'status' => 'required|in:active,inactive,planned',
            'cost' => 'nullable|numeric|min:0',
            'currency' => 'required|string|size:3',
            'notes' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $service->update($validated);

        return redirect()->route('services.show', $service)
            ->with('success', 'Serviciu actualizat cu succes.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('services.index')
            ->with('success', 'Serviciu șters cu succes.');
    }

    // Platform methods
    public function platforms(): Response
    {
        $platforms = Platform::withCount('subscriptions')->get();

        return Inertia::render('Services/Platforms', [
            'platforms' => $platforms,
        ]);
    }

    public function storePlatform(Request $request): RedirectResponse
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

        Platform::create($validated);

        return redirect()->route('services.platforms')
            ->with('success', 'Platformă creată cu succes.');
    }

    // Subscriptions
    public function subscriptions(): Response
    {
        $subscriptions = ServiceSubscription::with(['service', 'platform'])
            ->orderBy('next_billing_date')
            ->paginate(15);

        $expiringSoon = ServiceSubscription::with(['service', 'platform'])
            ->where('status', 'active')
            ->whereNotNull('end_date')
            ->whereBetween('end_date', [now(), now()->addDays(30)])
            ->get();

        return Inertia::render('Services/Subscriptions', [
            'subscriptions' => $subscriptions,
            'expiringSoon' => $expiringSoon,
            'services' => Service::where('status', 'active')->get(['id', 'name']),
            'platforms' => Platform::where('status', 'active')->get(['id', 'name']),
        ]);
    }

    public function storeSubscription(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'service_id' => 'nullable|exists:services,id',
            'platform_id' => 'nullable|exists:platforms,id',
            'name' => 'required|string|max:255',
            'provider' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cost' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'billing_cycle' => 'required|in:monthly,quarterly,yearly,one_time',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'next_billing_date' => 'nullable|date',
            'auto_renew' => 'boolean',
            'status' => 'required|in:active,cancelled,expired',
            'notes' => 'nullable|string',
        ]);

        ServiceSubscription::create($validated);

        return redirect()->route('services.subscriptions')
            ->with('success', 'Abonament creat cu succes.');
    }
}
