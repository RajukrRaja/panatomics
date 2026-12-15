<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = ServiceCategory::query()
            ->with('parent')
            ->withCount('services')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->boolean('status')))
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.services.categories.index', compact('categories'));
    }

    public function create(): View
    {
        $categories = ServiceCategory::orderBy('name')->get();

        return view('admin.services.categories.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] ??= 0;

        ServiceCategory::create($data);

        return redirect()->route('admin.service-categories.index')
            ->with('success', 'Service category created successfully.');
    }

    public function show(ServiceCategory $serviceCategory): View
    {
        $serviceCategory->load(['parent', 'children', 'services']);

        return view('admin.services.categories.show', compact('serviceCategory'));
    }

    public function edit(ServiceCategory $serviceCategory): View
    {
        $categories = ServiceCategory::whereKeyNot($serviceCategory->id)
            ->orderBy('name')
            ->get();

        return view('admin.services.categories.edit', compact('serviceCategory', 'categories'));
    }

    public function update(Request $request, ServiceCategory $serviceCategory): RedirectResponse
    {
        $data = $this->validatedData($request, $serviceCategory);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] ??= 0;

        $this->ensureNoParentCycle($serviceCategory, $data['parent_id'] ?? null);
        $serviceCategory->update($data);

        return redirect()->route('admin.service-categories.index')
            ->with('success', 'Service category updated successfully.');
    }

    public function destroy(ServiceCategory $serviceCategory): RedirectResponse
    {
        if ($serviceCategory->children()->exists()) {
            return back()->with('error', 'Move or delete child categories before deleting this category.');
        }

        if ($serviceCategory->services()->exists()) {
            return back()->with('error', 'Move or delete linked services before deleting this category.');
        }

        $serviceCategory->delete();

        return redirect()->route('admin.service-categories.index')
            ->with('success', 'Service category deleted successfully.');
    }

    private function ensureNoParentCycle(ServiceCategory $category, ?int $parentId): void
    {
        $currentParentId = $parentId;

        while ($currentParentId !== null) {
            if ($currentParentId === (int) $category->id) {
                abort(422, 'A category cannot be its own parent or descendant parent.');
            }

            $currentParentId = ServiceCategory::whereKey($currentParentId)->value('parent_id');

            if ($currentParentId !== null) {
                $currentParentId = (int) $currentParentId;
            }
        }
    }

    private function validatedData(Request $request, ?ServiceCategory $category = null): array
    {
        return $request->validate([
            'parent_id' => [
                'nullable',
                'integer',
                'exists:service_categories,id',
                Rule::notIn($category ? [$category->id] : []),
            ],
            'name' => ['required', 'string', 'max:150'],
            'slug' => [
                'required',
                'string',
                'max:180',
                'alpha_dash',
                Rule::unique('service_categories', 'slug')->ignore($category?->id),
            ],
            'icon' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }
}
