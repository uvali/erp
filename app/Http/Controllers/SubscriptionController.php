<?php

namespace App\Http\Controllers;

use App\Models\ServiceSubscription;
use App\Models\Service;
use App\Models\Platform;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SubscriptionController extends Controller
{
    public function index(Request $request): Response
    {
        $subscriptions = ServiceSubscription::with(['service', 'platform'])
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('provider', 'like', "%{$search}%");
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->billing_cycle, function ($query, $cycle) {
                $query->where('billing_cycle', $cycle);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $expiringSoon = ServiceSubscription::with(['service', 'platform'])
            ->where('status', 'active')
            ->whereNotNull('end_date')
            ->whereBetween('end_date', [now(), now()->addDays(30)])
            ->get();

        // Calculate monthly costs
        $activeSubscriptions = ServiceSubscription::where('status', 'active')->get();
        $monthlyCost = $activeSubscriptions->sum(function ($sub) {
            return match($sub->billing_cycle) {
                'monthly' => $sub->cost,
                'quarterly' => $sub->cost / 3,
                'yearly' => $sub->cost / 12,
                'one_time' => 0,
                default => 0,
            };
        });

        return Inertia::render('Subscriptions/Index', [
            'subscriptions' => $subscriptions,
            'expiringSoon' => $expiringSoon,
            'filters' => $request->only(['search', 'status', 'billing_cycle']),
            'stats' => [
                'total' => $activeSubscriptions->count(),
                'monthly_cost' => round($monthlyCost, 2),
                'yearly_cost' => round($monthlyCost * 12, 2),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Subscriptions/Create', [
            'services' => Service::where('status', 'active')->get(['id', 'name']),
            'platforms' => Platform::where('status', 'active')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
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
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'next_billing_date' => 'nullable|date',
            'auto_renew' => 'boolean',
            'status' => 'required|in:active,cancelled,expired',
            'notes' => 'nullable|string',
        ]);

        $subscription = ServiceSubscription::create($validated);

        return redirect()->route('subscriptions.show', $subscription)
            ->with('success', 'Abonament creat cu succes.');
    }

    public function show(ServiceSubscription $subscription): Response
    {
        $subscription->load(['service', 'platform']);

        return Inertia::render('Subscriptions/Show', [
            'subscription' => $subscription,
        ]);
    }

    public function edit(ServiceSubscription $subscription): Response
    {
        return Inertia::render('Subscriptions/Edit', [
            'subscription' => $subscription,
            'services' => Service::where('status', 'active')->get(['id', 'name']),
            'platforms' => Platform::where('status', 'active')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, ServiceSubscription $subscription): RedirectResponse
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
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'next_billing_date' => 'nullable|date',
            'auto_renew' => 'boolean',
            'status' => 'required|in:active,cancelled,expired',
            'notes' => 'nullable|string',
        ]);

        $subscription->update($validated);

        return redirect()->route('subscriptions.show', $subscription)
            ->with('success', 'Abonament actualizat cu succes.');
    }

    public function destroy(ServiceSubscription $subscription): RedirectResponse
    {
        $subscription->delete();

        return redirect()->route('subscriptions.index')
            ->with('success', 'Abonament șters cu succes.');
    }
}
