<?php

namespace App\Http\Controllers;

use App\Models\Sponsor;
use App\Models\SponsorContact;
use App\Models\SupporterType;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SponsorController extends Controller
{
    public function index(Request $request): Response
    {
        $sponsors = Sponsor::with(['supporterType', 'contacts'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('company_name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->type, function ($query, $type) {
                $query->where('supporter_type_id', $type);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Sponsors/Index', [
            'sponsors' => $sponsors,
            'supporterTypes' => SupporterType::where('is_active', true)->get(),
            'filters' => $request->only(['search', 'status', 'type']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Sponsors/Create', [
            'supporterTypes' => SupporterType::where('is_active', true)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'supporter_type_id' => 'required|exists:supporter_types,id',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string',
            'fiscal_code' => 'nullable|string|max:50',
            'registration_number' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'partnership_start' => 'nullable|date',
            'partnership_end' => 'nullable|date|after:partnership_start',
            'status' => 'required|in:active,inactive,pending',
        ]);

        $sponsor = Sponsor::create($validated);

        return redirect()->route('sponsors.show', $sponsor)
            ->with('success', 'Sponsor creat cu succes.');
    }

    public function show(Sponsor $sponsor): Response
    {
        $sponsor->load(['supporterType', 'contacts', 'communications.user', 'contracts', 'contributions.contributionType', 'contributions.contract']);

        return Inertia::render('Sponsors/Show', [
            'sponsor' => $sponsor,
        ]);
    }

    public function edit(Sponsor $sponsor): Response
    {
        return Inertia::render('Sponsors/Edit', [
            'sponsor' => $sponsor,
            'supporterTypes' => SupporterType::where('is_active', true)->get(),
        ]);
    }

    public function update(Request $request, Sponsor $sponsor): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'supporter_type_id' => 'required|exists:supporter_types,id',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string',
            'fiscal_code' => 'nullable|string|max:50',
            'registration_number' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'partnership_start' => 'nullable|date',
            'partnership_end' => 'nullable|date|after:partnership_start',
            'status' => 'required|in:active,inactive,pending',
        ]);

        $sponsor->update($validated);

        return redirect()->route('sponsors.show', $sponsor)
            ->with('success', 'Sponsor actualizat cu succes.');
    }

    public function destroy(Sponsor $sponsor): RedirectResponse
    {
        // Verifică contracte active
        $activeContracts = $sponsor->contracts()
            ->whereIn('status', ['active', 'pending_signature', 'draft'])
            ->count();

        if ($activeContracts > 0) {
            return redirect()->route('sponsors.show', $sponsor)
                ->with('error', "Nu se poate șterge sponsorul \"{$sponsor->name}\" deoarece are {$activeContracts} contract(e) active. Finalizați sau anulați contractele mai întâi.");
        }

        // Verifică contribuții cu status activ (pending/pledged)
        $activeContributions = $sponsor->contributions()
            ->whereIn('status', ['pending', 'pledged'])
            ->count();

        if ($activeContributions > 0) {
            return redirect()->route('sponsors.show', $sponsor)
                ->with('error', "Nu se poate șterge sponsorul \"{$sponsor->name}\" deoarece are {$activeContributions} contribuție(ii) în așteptare. Procesați contribuțiile mai întâi.");
        }

        $sponsor->delete();

        return redirect()->route('sponsors.index')
            ->with('success', 'Sponsor șters cu succes.');
    }

    public function storeContact(Request $request, Sponsor $sponsor): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'is_primary' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        // If this is set as primary, remove primary from others
        if ($validated['is_primary'] ?? false) {
            $sponsor->contacts()->update(['is_primary' => false]);
        }

        $sponsor->contacts()->create($validated);

        return redirect()->route('sponsors.show', $sponsor)
            ->with('success', 'Contact adăugat cu succes.');
    }

    public function updateContact(Request $request, Sponsor $sponsor, SponsorContact $contact): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'is_primary' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        // If this is set as primary, remove primary from others
        if ($validated['is_primary'] ?? false) {
            $sponsor->contacts()->where('id', '!=', $contact->id)->update(['is_primary' => false]);
        }

        $contact->update($validated);

        return redirect()->route('sponsors.show', $sponsor)
            ->with('success', 'Contact actualizat cu succes.');
    }

    public function destroyContact(Sponsor $sponsor, SponsorContact $contact): RedirectResponse
    {
        $contact->delete();

        return redirect()->route('sponsors.show', $sponsor)
            ->with('success', 'Contact șters cu succes.');
    }
}
