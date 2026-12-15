@php($formPackage = $servicePackage)
<div class="card border-0 shadow-sm mb-4"><div class="card-body p-4">
    <h2 class="h5 mb-3">Package details</h2>
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="name">Package name *</label><input id="name" name="name" required maxlength="180" value="{{ old('name', $formPackage?->name) }}" class="form-control"></div>
        <div class="col-md-6"><label class="form-label" for="slug">Slug *</label><input id="slug" name="slug" required maxlength="200" value="{{ old('slug', $formPackage?->slug) }}" class="form-control"></div>
        <div class="col-12"><label class="form-label" for="tagline">Tagline</label><input id="tagline" name="tagline" maxlength="255" value="{{ old('tagline', $formPackage?->tagline) }}" class="form-control"></div>
        <div class="col-12"><label class="form-label" for="description">Description</label><textarea id="description" name="description" rows="4" class="form-control">{{ old('description', $formPackage?->description) }}</textarea></div>
        <div class="col-md-6"><label class="form-label" for="image">Image URL/path</label><input id="image" name="image" value="{{ old('image', $formPackage?->image) }}" class="form-control"></div>
        <div class="col-md-3"><label class="form-label" for="price">Price *</label><input id="price" name="price" type="number" step="0.01" min="0" required value="{{ old('price', $formPackage?->price ?? 0) }}" class="form-control"></div>
        <div class="col-md-3"><label class="form-label" for="compare_at_price">Compare-at price</label><input id="compare_at_price" name="compare_at_price" type="number" step="0.01" min="0" value="{{ old('compare_at_price', $formPackage?->compare_at_price) }}" class="form-control"></div>
        <div class="col-md-3"><label class="form-label" for="currency">Currency *</label><input id="currency" name="currency" required minlength="3" maxlength="3" value="{{ old('currency', $formPackage?->currency ?? 'INR') }}" class="form-control"></div>
        <div class="col-md-3"><label class="form-label" for="billing_type">Billing type *</label><select id="billing_type" name="billing_type" required class="form-select">@foreach(['one_time'=>'One time','monthly'=>'Monthly','quarterly'=>'Quarterly','yearly'=>'Yearly'] as $value=>$label)<option value="{{ $value }}" @selected(old('billing_type', $formPackage?->billing_type ?? 'one_time') === $value)>{{ $label }}</option>@endforeach</select></div>
        <div class="col-md-3"><label class="form-label" for="delivery_days">Delivery days</label><input id="delivery_days" name="delivery_days" type="number" min="1" value="{{ old('delivery_days', $formPackage?->delivery_days) }}" class="form-control"></div>
        <div class="col-md-3"><label class="form-label" for="sort_order">Sort order</label><input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $formPackage?->sort_order ?? 0) }}" class="form-control"></div>
        <div class="col-md-6"><label class="form-label" for="meta_title">SEO title</label><input id="meta_title" name="meta_title" maxlength="180" value="{{ old('meta_title', $formPackage?->meta_title) }}" class="form-control"></div>
        <div class="col-md-6"><label class="form-label" for="meta_description">SEO description</label><input id="meta_description" name="meta_description" maxlength="320" value="{{ old('meta_description', $formPackage?->meta_description) }}" class="form-control"></div>
        <div class="col-md-6"><label class="form-label" for="features">Package features (one per line)</label><textarea id="features" name="features[]" rows="4" class="form-control">@foreach(old('features', $formPackage ? (array) $formPackage->features : []) as $feature){{ $feature }}{{ !$loop->last ? "\n" : '' }}@endforeach</textarea></div>
        <div class="col-md-3"><div class="form-check form-switch mt-4"><input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" @checked(old('is_featured', $formPackage?->is_featured ?? false))><label class="form-check-label" for="is_featured">Featured</label></div></div>
        <div class="col-md-3"><div class="form-check form-switch mt-4"><input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', $formPackage?->is_active ?? true))><label class="form-check-label" for="is_active">Active</label></div></div>
    </div>
</div></div>

<div class="card border-0 shadow-sm mb-4"><div class="card-body p-4">
    <h2 class="h5 mb-1">Included services</h2>
    <p class="text-muted small">Select services and optionally a pricing plan for each. Leave the pricing plan blank to use a custom package price or no linked plan.</p>
    @php
        $existingItems = old('items');
        if ($existingItems === null) {
            $existingItems = $formPackage ? $formPackage->items->map(fn ($item) => [
                'service_id' => $item->service_id,
                'pricing_plan_id' => $item->pricing_plan_id,
                'quantity' => $item->quantity,
                'custom_price' => $item->custom_price,
                'notes' => $item->notes,
                'sort_order' => $item->sort_order,
            ])->toArray() : [];
        }
        if (count($existingItems) === 0) {
            $existingItems = [['service_id' => '', 'pricing_plan_id' => '', 'quantity' => 1, 'custom_price' => '', 'notes' => '', 'sort_order' => 0]];
        }
    @endphp
    <div id="package-items">
        @foreach($existingItems as $index => $item)
            <div class="package-item border rounded-3 p-3 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3"><strong>Item <span class="item-number">{{ $loop->iteration }}</span></strong><button type="button" class="btn btn-sm btn-outline-danger remove-item">Remove</button></div>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Service *</label><select name="items[{{ $index }}][service_id]" class="form-select service-select" required><option value="">Select service</option>@foreach($services as $service)<option value="{{ $service->id }}" @selected((string) ($item['service_id'] ?? '') === (string) $service->id)>{{ $service->name }}</option>@endforeach</select></div>
                    <div class="col-md-6"><label class="form-label">Pricing plan</label><select name="items[{{ $index }}][pricing_plan_id]" class="form-select plan-select"><option value="">No linked plan</option>@foreach($services as $service)@foreach($service->pricingPlans as $plan)<option value="{{ $plan->id }}" data-service-id="{{ $service->id }}" @selected((string) ($item['pricing_plan_id'] ?? '') === (string) $plan->id)>{{ $service->name }} — {{ $plan->name }} ({{ $plan->currency }} {{ number_format((float) $plan->price, 2) }})</option>@endforeach @endforeach</select></div>
                    <div class="col-md-3"><label class="form-label">Quantity *</label><input name="items[{{ $index }}][quantity]" type="number" min="1" max="65535" required value="{{ $item['quantity'] ?? 1 }}" class="form-control"></div>
                    <div class="col-md-3"><label class="form-label">Custom price</label><input name="items[{{ $index }}][custom_price]" type="number" min="0" step="0.01" value="{{ $item['custom_price'] ?? '' }}" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label">Notes</label><input name="items[{{ $index }}][notes]" maxlength="1000" value="{{ $item['notes'] ?? '' }}" class="form-control"></div>
                    <input type="hidden" name="items[{{ $index }}][sort_order]" value="{{ $item['sort_order'] ?? $index }}" class="sort-order">
                </div>
            </div>
        @endforeach
    </div>
    <button type="button" id="add-package-item" class="btn btn-outline-primary">Add Service</button>
</div></div>
<div class="d-flex gap-2"><button class="btn btn-primary" type="submit">{{ $submitLabel }}</button><a href="{{ route('admin.service-packages.index') }}" class="btn btn-outline-secondary">Cancel</a></div>

<template id="package-item-template">
    <div class="package-item border rounded-3 p-3 mb-3">
        <div class="d-flex justify-content-between align-items-center mb-3"><strong>Item <span class="item-number"></span></strong><button type="button" class="btn btn-sm btn-outline-danger remove-item">Remove</button></div>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Service *</label><select data-field="service_id" class="form-select service-select" required><option value="">Select service</option>@foreach($services as $service)<option value="{{ $service->id }}">{{ $service->name }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label">Pricing plan</label><select data-field="pricing_plan_id" class="form-select plan-select"><option value="">No linked plan</option>@foreach($services as $service)@foreach($service->pricingPlans as $plan)<option value="{{ $plan->id }}" data-service-id="{{ $service->id }}">{{ $service->name }} — {{ $plan->name }} ({{ $plan->currency }} {{ number_format((float) $plan->price, 2) }})</option>@endforeach @endforeach</select></div>
            <div class="col-md-3"><label class="form-label">Quantity *</label><input data-field="quantity" type="number" min="1" max="65535" required value="1" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Custom price</label><input data-field="custom_price" type="number" min="0" step="0.01" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Notes</label><input data-field="notes" maxlength="1000" class="form-control"></div>
            <input data-field="sort_order" type="hidden" class="sort-order">
        </div>
    </div>
</template>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('package-items');
    const template = document.getElementById('package-item-template');
    const addButton = document.getElementById('add-package-item');

    function updateNames() {
        container.querySelectorAll('.package-item').forEach((item, index) => {
            item.querySelector('.item-number').textContent = index + 1;
            item.querySelectorAll('[data-field]').forEach((field) => {
                field.name = `items[${index}][${field.dataset.field}]`;
            });
            const sortOrder = item.querySelector('[data-field="sort_order"]') || item.querySelector('.sort-order');
            if (sortOrder) {
                sortOrder.value = index;
            }
        });
    }

    function filterPlans(item) {
        const serviceSelect = item.querySelector('.service-select');
        const planSelect = item.querySelector('.plan-select');
        const selectedService = serviceSelect.value;
        let selectedPlanStillValid = false;

        Array.from(planSelect.options).forEach((option) => {
            if (!option.value) {
                option.hidden = false;
                return;
            }
            option.hidden = option.dataset.serviceId !== selectedService;
            if (option.value === planSelect.value && !option.hidden) {
                selectedPlanStillValid = true;
            }
        });

        if (!selectedPlanStillValid) {
            planSelect.value = '';
        }
    }

    container.querySelectorAll('.package-item').forEach((item) => {
        item.querySelector('.service-select').addEventListener('change', () => filterPlans(item));
        item.querySelector('.remove-item').addEventListener('click', () => {
            item.remove();
            updateNames();
        });
        filterPlans(item);
    });

    addButton.addEventListener('click', () => {
        const clone = template.content.cloneNode(true);
        const item = clone.querySelector('.package-item');
        container.appendChild(clone);
        const added = container.lastElementChild;
        added.querySelector('.service-select').addEventListener('change', () => filterPlans(added));
        added.querySelector('.remove-item').addEventListener('click', () => {
            added.remove();
            updateNames();
        });
        filterPlans(added);
        updateNames();
    });

    updateNames();
});
</script>
@endpush
