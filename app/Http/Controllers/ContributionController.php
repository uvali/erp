<?php

namespace App\Http\Controllers;

use App\Models\Contribution;
use App\Models\Contract;
use App\Models\ContributionType;
use App\Models\PaymentMethod;
use App\Models\Sponsor;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ContributionController extends Controller
{
    public function index(Request $request): Response
    {
        $contributions = Contribution::with(['sponsor', 'contributionType', 'paymentMethod'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('reference_number', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('sponsor', function ($sq) use ($search) {
                          $sq->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->type, function ($query, $type) {
                $query->where('contribution_type_id', $type);
            })
            ->when($request->sponsor, function ($query, $sponsor) {
                $query->where('sponsor_id', $sponsor);
            })
            ->latest('contribution_date')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Contributions/Index', [
            'contributions' => $contributions,
            'contributionTypes' => ContributionType::where('is_active', true)->get(),
            'sponsors' => Sponsor::where('status', 'active')->get(['id', 'name']),
            'filters' => $request->only(['search', 'status', 'type', 'sponsor']),
            'totals' => [
                'received' => Contribution::where('status', 'received')->sum('amount'),
                'pending' => Contribution::where('status', 'pending')->sum('amount'),
            ],
        ]);
    }

    public function create(Request $request): Response
    {
        $selectedContract = $request->contract ? Contract::with('sponsor')->find($request->contract) : null;
        $selectedSponsor = $request->sponsor ? Sponsor::find($request->sponsor) : $selectedContract?->sponsor;

        // Get active contracts, but also include the selected contract if it exists
        $contracts = Contract::where('status', 'active')
            ->when($selectedContract, function ($query) use ($selectedContract) {
                $query->orWhere('id', $selectedContract->id);
            })
            ->with('sponsor')
            ->get(['id', 'contract_number', 'title', 'sponsor_id', 'total_value', 'currency']);

        // Map contract type to contribution type
        $selectedContributionType = null;
        if ($selectedContract) {
            $typeSlug = $selectedContract->type === 'sponsorship' ? 'sponsorizare' : 'donatie';
            $selectedContributionType = ContributionType::where('slug', $typeSlug)->first();
        }

        return Inertia::render('Contributions/Create', [
            'contributionTypes' => ContributionType::where('is_active', true)->get(),
            'paymentMethods' => PaymentMethod::where('is_active', true)->get(),
            'sponsors' => Sponsor::where('status', 'active')->get(['id', 'name', 'company_name']),
            'contracts' => $contracts,
            'selectedContract' => $selectedContract,
            'selectedSponsor' => $selectedSponsor,
            'selectedContributionType' => $selectedContributionType,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Determine if this is a financial contribution type to require amount
        $amountRule = 'nullable|numeric|min:0';
        if ($request->contribution_type_id) {
            $contributionType = ContributionType::find($request->contribution_type_id);
            if ($contributionType && $contributionType->category === 'financial') {
                $amountRule = 'required|numeric|min:0.01';
            }
        }

        $validated = $request->validate([
            'sponsor_id' => 'nullable|exists:sponsors,id',
            'contract_id' => 'nullable|exists:contracts,id',
            'contribution_type_id' => 'required|exists:contribution_types,id',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'amount' => $amountRule,
            'currency' => 'required|string|size:3',
            'description' => 'nullable|string',
            'contribution_date' => 'required|date',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,received,cancelled',
            'receipt_number' => 'nullable|string|max:100',
            'invoice_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        // Check if sponsorship requires contract
        $contributionType = ContributionType::find($validated['contribution_type_id']);
        if ($contributionType && $contributionType->slug === 'sponsorizare' && empty($validated['contract_id'])) {
            return back()->withErrors([
                'contract_id' => 'Sponsorizările necesită obligatoriu un contract asociat (Legea 32/1994).'
            ])->withInput();
        }

        $validated['created_by'] = auth()->id();

        $contribution = Contribution::create($validated);

        return redirect()->route('contributions.show', $contribution)
            ->with('success', 'Contribuție înregistrată cu succes.');
    }

    public function show(Contribution $contribution): Response
    {
        $contribution->load(['sponsor', 'contract', 'contributionType', 'paymentMethod', 'items', 'createdBy']);

        return Inertia::render('Contributions/Show', [
            'contribution' => $contribution,
        ]);
    }

    public function edit(Contribution $contribution): Response
    {
        $contribution->load('contract');

        return Inertia::render('Contributions/Edit', [
            'contribution' => $contribution,
            'contributionTypes' => ContributionType::where('is_active', true)->get(),
            'paymentMethods' => PaymentMethod::where('is_active', true)->get(),
            'sponsors' => Sponsor::where('status', 'active')->get(['id', 'name', 'company_name']),
            'contracts' => Contract::whereIn('status', ['active', 'completed'])->with('sponsor')->get(['id', 'contract_number', 'title', 'sponsor_id']),
        ]);
    }

    public function update(Request $request, Contribution $contribution): RedirectResponse
    {
        // Determine if this is a financial contribution type to require amount
        $amountRule = 'nullable|numeric|min:0';
        if ($request->contribution_type_id) {
            $contributionType = ContributionType::find($request->contribution_type_id);
            if ($contributionType && $contributionType->category === 'financial') {
                $amountRule = 'required|numeric|min:0.01';
            }
        }

        $validated = $request->validate([
            'sponsor_id' => 'nullable|exists:sponsors,id',
            'contract_id' => 'nullable|exists:contracts,id',
            'contribution_type_id' => 'required|exists:contribution_types,id',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'amount' => $amountRule,
            'currency' => 'required|string|size:3',
            'description' => 'nullable|string',
            'contribution_date' => 'required|date',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,received,cancelled',
            'receipt_number' => 'nullable|string|max:100',
            'invoice_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $contribution->update($validated);

        return redirect()->route('contributions.show', $contribution)
            ->with('success', 'Contribuție actualizată cu succes.');
    }

    public function destroy(Contribution $contribution): RedirectResponse
    {
        $contribution->delete();

        return redirect()->route('contributions.index')
            ->with('success', 'Contribuție ștearsă cu succes.');
    }
}
