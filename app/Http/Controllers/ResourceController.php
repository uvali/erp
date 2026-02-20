<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\ResourceAllocation;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ResourceController extends Controller
{
    public function index(Request $request): Response
    {
        $resources = Resource::with('category')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%")
                      ->orWhere('serial_number', 'like', "%{$search}%");
                });
            })
            ->when($request->category, function ($query, $category) {
                $query->where('category_id', $category);
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->low_stock, function ($query) {
                $query->whereColumn('quantity', '<=', 'min_quantity');
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Resources/Index', [
            'resources' => $resources,
            'categories' => ResourceCategory::where('is_active', true)->get(),
            'filters' => $request->only(['search', 'category', 'status', 'low_stock']),
            'stats' => [
                'total' => Resource::count(),
                'low_stock' => Resource::whereColumn('quantity', '<=', 'min_quantity')->count(),
                'in_use' => Resource::where('status', 'in_use')->count(),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Resources/Create', [
            'categories' => ResourceCategory::where('is_active', true)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:resources,code',
            'category_id' => 'nullable|exists:resource_categories,id',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'unit' => 'required|string|max:20',
            'location' => 'nullable|string|max:255',
            'unit_price' => 'nullable|numeric|min:0',
            'currency' => 'required|string|size:3',
            'condition' => 'required|in:new,good,fair,poor',
            'status' => 'required|in:available,in_use,maintenance,retired',
            'purchase_date' => 'nullable|date',
            'warranty_until' => 'nullable|date',
            'serial_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $resource = Resource::create($validated);

        return redirect()->route('resources.show', $resource)
            ->with('success', 'Resursă creată cu succes.');
    }

    public function show(Resource $resource): Response
    {
        $resource->load(['category', 'allocations.allocatable', 'allocations.allocatedBy']);

        return Inertia::render('Resources/Show', [
            'resource' => $resource,
        ]);
    }

    public function edit(Resource $resource): Response
    {
        return Inertia::render('Resources/Edit', [
            'resource' => $resource,
            'categories' => ResourceCategory::where('is_active', true)->get(),
        ]);
    }

    public function update(Request $request, Resource $resource): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:resources,code,' . $resource->id,
            'category_id' => 'nullable|exists:resource_categories,id',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'unit' => 'required|string|max:20',
            'location' => 'nullable|string|max:255',
            'unit_price' => 'nullable|numeric|min:0',
            'currency' => 'required|string|size:3',
            'condition' => 'required|in:new,good,fair,poor',
            'status' => 'required|in:available,in_use,maintenance,retired',
            'purchase_date' => 'nullable|date',
            'warranty_until' => 'nullable|date',
            'serial_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $resource->update($validated);

        return redirect()->route('resources.show', $resource)
            ->with('success', 'Resursă actualizată cu succes.');
    }

    public function destroy(Resource $resource): RedirectResponse
    {
        $resource->delete();

        return redirect()->route('resources.index')
            ->with('success', 'Resursă ștearsă cu succes.');
    }

    public function allocate(Request $request, Resource $resource): RedirectResponse
    {
        $validated = $request->validate([
            'allocatable_type' => 'required|string',
            'allocatable_id' => 'required|integer',
            'quantity' => 'required|integer|min:1|max:' . $resource->available_quantity,
            'allocated_from' => 'required|date',
            'allocated_until' => 'nullable|date|after:allocated_from',
            'purpose' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $validated['resource_id'] = $resource->id;
        $validated['allocated_by'] = auth()->id();

        ResourceAllocation::create($validated);

        return redirect()->route('resources.show', $resource)
            ->with('success', 'Resursă alocată cu succes.');
    }

    public function categories(): Response
    {
        $categories = ResourceCategory::withCount('resources')
            ->with('parent')
            ->get();

        return Inertia::render('Resources/Categories', [
            'categories' => $categories,
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:resource_categories,id',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        // Ensure unique slug
        $originalSlug = $validated['slug'];
        $counter = 1;
        while (ResourceCategory::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        ResourceCategory::create($validated);

        return redirect()->route('resources.categories')
            ->with('success', 'Categorie creată cu succes.');
    }

    public function updateCategory(Request $request, ResourceCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:resource_categories,id',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        // Ensure unique slug (excluding current category)
        $originalSlug = $validated['slug'];
        $counter = 1;
        while (ResourceCategory::where('slug', $validated['slug'])->where('id', '!=', $category->id)->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        $category->update($validated);

        return redirect()->route('resources.categories')
            ->with('success', 'Categorie actualizată cu succes.');
    }

    public function destroyCategory(ResourceCategory $category): RedirectResponse
    {
        if ($category->resources()->count() > 0) {
            return redirect()->route('resources.categories')
                ->with('error', 'Nu se poate șterge o categorie care are resurse asociate.');
        }

        $category->delete();

        return redirect()->route('resources.categories')
            ->with('success', 'Categorie ștearsă cu succes.');
    }
}
