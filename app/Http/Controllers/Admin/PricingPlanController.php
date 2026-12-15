<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PricingPlan;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PricingPlanController extends Controller
{
    public function index(Request $request): View
    {
        $plans = PricingPlan::query()
            ->with('service')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();

                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhereHas('service', function ($serviceQuery) use ($search) {
                            $serviceQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('service_id'), function ($query) use ($request) {
                $query->where('service_id', $request->integer('service_id'));
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('is_active', $request->boolean('status'));
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $services = Service::orderBy('name')->get();

        return view('admin.services.pricing-plans.index', compact('plans', 'services'));
    }

    public function create(Request $request): View
    {
        $services = Service::orderBy('name')->get();

        $selectedServiceId = $request->integer('service_id') ?: null;

        if ($selectedServiceId && !$services->contains('id', $selectedServiceId)) {
            $selectedServiceId = null;
        }

        return view(
            'admin.services.pricing-plans.create',
            compact('services', 'selectedServiceId')
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $data['features'] = $data['features'] ?? [];
        $data['currency'] = strtoupper($data['currency']);
        $data['unlimited_revisions'] = $request->boolean('unlimited_revisions');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        PricingPlan::create($data);

        return redirect()
            ->route('admin.pricing-plans.index')
            ->with('success', 'Pricing plan created successfully.');
    }

    public function show(PricingPlan $pricing_plan): View
    {
        $pricing_plan->load(['service', 'packageItems.package']);

        return view('admin.services.pricing-plans.show', [
            'plan' => $pricing_plan,
        ]);
    }

    public function edit(PricingPlan $pricing_plan): View
    {
        $services = Service::orderBy('name')->get();

        return view('admin.services.pricing-plans.edit', [
            'plan' => $pricing_plan,
            'services' => $services,
        ]);
    }

    public function update(Request $request, PricingPlan $pricing_plan): RedirectResponse
    {
        $data = $this->validatedData($request, $pricing_plan);

        $data['features'] = $data['features'] ?? [];
        $data['currency'] = strtoupper($data['currency']);
        $data['unlimited_revisions'] = $request->boolean('unlimited_revisions');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $pricing_plan->update($data);

        return redirect()
            ->route('admin.pricing-plans.index')
            ->with('success', 'Pricing plan updated successfully.');
    }

    public function destroy(PricingPlan $pricing_plan): RedirectResponse
    {
        if ($pricing_plan->packageItems()->exists()) {
            return back()->with(
                'error',
                'Remove this pricing plan from packages before deleting it.'
            );
        }

        $pricing_plan->delete();

        return redirect()
            ->route('admin.pricing-plans.index')
            ->with('success', 'Pricing plan deleted successfully.');
    }

    private function validatedData(
        Request $request,
        ?PricingPlan $plan = null
    ): array {
        $serviceId = $request->input('service_id');

        return $request->validate([
            'service_id' => [
                'required',
                'integer',
                'exists:services,id',
            ],
            'name' => [
                'required',
                'string',
                'max:150',
            ],
            'slug' => [
                'required',
                'string',
                'max:180',
                'alpha_dash',
                Rule::unique('pricing_plans', 'slug')
                    ->where(fn ($query) => $query->where('service_id', $serviceId))
                    ->ignore($plan?->id),
            ],
            'billing_type' => [
                'required',
                Rule::in(['one_time', 'monthly', 'quarterly', 'yearly']),
            ],
            'price' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999.99',
            ],
            'compare_at_price' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999.99',
            ],
            'currency' => [
                'required',
                'string',
                'size:3',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'features' => [
                'nullable',
                'array',
            ],
            'features.*' => [
                'nullable',
                'string',
                'max:500',
            ],
            'delivery_days' => [
                'nullable',
                'integer',
                'min:1',
                'max:65535',
            ],
            'revision_limit' => [
                'nullable',
                'integer',
                'min:0',
                'max:65535',
            ],
            'unlimited_revisions' => [
                'sometimes',
                'boolean',
            ],
            'is_featured' => [
                'sometimes',
                'boolean',
            ],
            'is_active' => [
                'sometimes',
                'boolean',
            ],
            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ]);
    }
}
