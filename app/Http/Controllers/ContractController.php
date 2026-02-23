<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Sponsor;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ContractController extends Controller
{
    public function index(Request $request): Response
    {
        $contracts = Contract::with(['sponsor', 'contributions'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('contract_number', 'like', "%{$search}%")
                      ->orWhere('title', 'like', "%{$search}%")
                      ->orWhereHas('sponsor', function ($sq) use ($search) {
                          $sq->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->type, function ($query, $type) {
                $query->where('type', $type);
            })
            ->when($request->sponsor_id, function ($query, $sponsorId) {
                $query->where('sponsor_id', $sponsorId);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Contracts/Index', [
            'contracts' => $contracts,
            'sponsors' => Sponsor::where('status', 'active')->get(['id', 'name']),
            'filters' => $request->only(['search', 'status', 'type', 'sponsor_id']),
        ]);
    }

    public function create(Request $request): Response
    {
        return Inertia::render('Contracts/Create', [
            'sponsors' => Sponsor::where('status', 'active')->get(['id', 'name', 'company_name']),
            'contractNumber' => Contract::generateContractNumber(),
            'selectedSponsor' => $request->sponsor ? Sponsor::find($request->sponsor) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sponsor_id' => 'required|exists:sponsors,id',
            'contract_number' => 'required|string|unique:contracts,contract_number',
            'title' => 'required|string|max:255',
            'type' => 'required|in:sponsorship,donation',
            'total_value' => 'nullable|numeric|min:0',
            'currency' => 'required|string|size:3',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'payment_schedule' => 'required|in:one_time,monthly,quarterly,yearly,custom',
            'installments' => 'nullable|integer|min:1',
            'status' => 'required|in:draft,pending_signature,active,completed,cancelled,expired',
            'description' => 'nullable|string',
            'terms' => 'nullable|string',
            'association_obligations' => 'nullable|string',
            'sponsor_obligations' => 'nullable|string',
            'signed_date' => 'nullable|date',
            'signed_by' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'document' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        if ($request->hasFile('document')) {
            $validated['document_path'] = $request->file('document')->store('contracts', 'public');
        }

        $validated['created_by'] = auth()->id();

        $contract = Contract::create($validated);

        return redirect()->route('contracts.show', $contract)
            ->with('success', 'Contract creat cu succes.');
    }

    public function show(Contract $contract): Response
    {
        $contract->load(['sponsor', 'contributions' => function ($query) {
            $query->with('contributionType')->latest('contribution_date');
        }, 'createdBy']);

        return Inertia::render('Contracts/Show', [
            'contract' => $contract,
        ]);
    }

    public function edit(Contract $contract): Response
    {
        $sponsors = Sponsor::where('status', 'active')
            ->orWhere('id', $contract->sponsor_id)
            ->get(['id', 'name', 'company_name']);

        return Inertia::render('Contracts/Edit', [
            'contract' => $contract,
            'sponsors' => $sponsors,
        ]);
    }

    public function update(Request $request, Contract $contract): RedirectResponse
    {
        $validated = $request->validate([
            'sponsor_id' => 'required|exists:sponsors,id',
            'contract_number' => 'required|string|unique:contracts,contract_number,' . $contract->id,
            'title' => 'required|string|max:255',
            'type' => 'required|in:sponsorship,donation',
            'total_value' => 'nullable|numeric|min:0',
            'currency' => 'required|string|size:3',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'payment_schedule' => 'required|in:one_time,monthly,quarterly,yearly,custom',
            'installments' => 'nullable|integer|min:1',
            'status' => 'required|in:draft,pending_signature,active,completed,cancelled,expired',
            'description' => 'nullable|string',
            'terms' => 'nullable|string',
            'association_obligations' => 'nullable|string',
            'sponsor_obligations' => 'nullable|string',
            'signed_date' => 'nullable|date',
            'signed_by' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'document' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        if ($request->hasFile('document')) {
            // Delete old document
            if ($contract->document_path) {
                Storage::disk('public')->delete($contract->document_path);
            }
            $validated['document_path'] = $request->file('document')->store('contracts', 'public');
        }

        $contract->update($validated);

        return redirect()->route('contracts.index')
            ->with('success', 'Contract actualizat cu succes.');
    }

    public function destroy(Contract $contract): RedirectResponse
    {
        if ($contract->document_path) {
            Storage::disk('public')->delete($contract->document_path);
        }

        $contract->delete();

        return redirect()->route('contracts.index')
            ->with('success', 'Contract șters cu succes.');
    }
}
