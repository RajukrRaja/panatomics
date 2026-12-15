
@php
    $formService = $service;

    $stringValue = function ($field, $default = '') use ($formService) {
        $value = old($field, data_get($formService, $field, $default));

        if (is_array($value)) {
            return implode(', ', array_map(
                fn ($item) => is_scalar($item) ? (string) $item : '',
                $value
            ));
        }

        return is_scalar($value) ? (string) $value : (string) $default;
    };

    $listValue = function ($field) use ($formService) {
        $value = old($field, data_get($formService, $field, []));

        if (is_string($value)) {
            $decoded = json_decode($value, true);

            $value = is_array($decoded)
                ? $decoded
                : preg_split('/\r\n|\r|\n/', $value);
        }

        if (!is_array($value)) {
            $value = [];
        }

        return implode("\n", array_filter(
            array_map(
                fn ($item) => is_scalar($item) ? trim((string) $item) : '',
                $value
            ),
            fn ($item) => $item !== ''
        ));
    };

    $currentThumbnail = $stringValue('thumbnail');
    $thumbnailUrl = null;

    if ($currentThumbnail !== '') {
        if (filter_var($currentThumbnail, FILTER_VALIDATE_URL)) {
            $thumbnailUrl = $currentThumbnail;
        } else {
            $thumbnailPath = ltrim($currentThumbnail, '/');

            $thumbnailUrl = str_starts_with($thumbnailPath, 'storage/')
                ? asset($thumbnailPath)
                : asset('storage/' . $thumbnailPath);
        }
    }
@endphp

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="name">Service name *</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    required
                    maxlength="180"
                    value="{{ $stringValue('name') }}"
                    class="form-control @error('name') is-invalid @enderror"
                >
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label" for="slug">Slug *</label>
                <input
                    id="slug"
                    name="slug"
                    type="text"
                    required
                    maxlength="200"
                    value="{{ $stringValue('slug') }}"
                    class="form-control @error('slug') is-invalid @enderror"
                >
                @error('slug')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label" for="category_id">Category</label>
                <select
                    id="category_id"
                    name="category_id"
                    class="form-select @error('category_id') is-invalid @enderror"
                >
                    <option value="">Uncategorized</option>
                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected((string) $stringValue('category_id', '') === (string) $category->id)
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label" for="tagline">Tagline</label>
                <input
                    id="tagline"
                    name="tagline"
                    type="text"
                    maxlength="255"
                    value="{{ $stringValue('tagline') }}"
                    class="form-control @error('tagline') is-invalid @enderror"
                >
                @error('tagline')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label" for="icon">Icon class/name</label>
                <input
                    id="icon"
                    name="icon"
                    type="text"
                    value="{{ $stringValue('icon') }}"
                    class="form-control @error('icon') is-invalid @enderror"
                >
                @error('icon')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-8">
                <label class="form-label fw-semibold" for="thumbnail">Service Thumbnail</label>

                <div class="mb-3">
                    <img
                        id="thumbnail-preview"
                        @if ($thumbnailUrl) src="{{ $thumbnailUrl }}" @endif
                        alt="Service thumbnail preview"
                        @if (!$thumbnailUrl) hidden @endif
                        style="width:180px;height:120px;object-fit:cover;border-radius:12px;border:1px solid var(--bs-border-color, #dee2e6);"
                        onerror="this.hidden=true"
                    >
                </div>

                <input
                    id="thumbnail"
                    name="thumbnail"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp,.gif,image/jpeg,image/png,image/webp,image/gif"
                    class="form-control @error('thumbnail') is-invalid @enderror"
                >

                <div class="form-text">
                    Upload JPG, PNG, WEBP or GIF. Maximum size: 2 MB.
                    Leave empty to keep the existing thumbnail.
                </div>

                @error('thumbnail')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label" for="description">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    class="form-control @error('description') is-invalid @enderror"
                >{{ $stringValue('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label" for="starting_price">Starting price</label>
                <input
                    id="starting_price"
                    type="number"
                    step="0.01"
                    min="0"
                    name="starting_price"
                    value="{{ $stringValue('starting_price') }}"
                    class="form-control @error('starting_price') is-invalid @enderror"
                >
                @error('starting_price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label" for="currency">Currency *</label>
                <input
                    id="currency"
                    name="currency"
                    type="text"
                    required
                    minlength="3"
                    maxlength="3"
                    value="{{ $stringValue('currency', 'INR') }}"
                    class="form-control @error('currency') is-invalid @enderror"
                >
                @error('currency')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label" for="estimated_days">Estimated days</label>
                <input
                    id="estimated_days"
                    type="number"
                    min="1"
                    max="65535"
                    name="estimated_days"
                    value="{{ $stringValue('estimated_days') }}"
                    class="form-control @error('estimated_days') is-invalid @enderror"
                >
                @error('estimated_days')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label" for="sort_order">Sort order</label>
                <input
                    id="sort_order"
                    type="number"
                    min="0"
                    name="sort_order"
                    value="{{ $stringValue('sort_order', '0') }}"
                    class="form-control @error('sort_order') is-invalid @enderror"
                >
                @error('sort_order')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label" for="meta_title">SEO title</label>
                <input
                    id="meta_title"
                    name="meta_title"
                    type="text"
                    maxlength="180"
                    value="{{ $stringValue('meta_title') }}"
                    class="form-control @error('meta_title') is-invalid @enderror"
                >
                @error('meta_title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label" for="meta_description">SEO description</label>
                <input
                    id="meta_description"
                    name="meta_description"
                    type="text"
                    maxlength="320"
                    value="{{ $stringValue('meta_description') }}"
                    class="form-control @error('meta_description') is-invalid @enderror"
                >
                @error('meta_description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label" for="highlights">Highlights</label>
                <textarea
                    id="highlights"
                    name="highlights[]"
                    rows="4"
                    class="form-control @error('highlights') is-invalid @enderror @error('highlights.*') is-invalid @enderror"
                    placeholder="Enter one item per line"
                >{{ $listValue('highlights') }}</textarea>
                @error('highlights')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
                @error('highlights.*')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
                <div class="form-text">Enter one highlight per line.</div>
            </div>

            <div class="col-md-4">
                <label class="form-label" for="deliverables">Deliverables</label>
                <textarea
                    id="deliverables"
                    name="deliverables[]"
                    rows="4"
                    class="form-control @error('deliverables') is-invalid @enderror @error('deliverables.*') is-invalid @enderror"
                    placeholder="Enter one item per line"
                >{{ $listValue('deliverables') }}</textarea>
                @error('deliverables')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
                @error('deliverables.*')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
                <div class="form-text">Enter one deliverable per line.</div>
            </div>

            <div class="col-md-4">
                <label class="form-label" for="technologies">Technologies</label>
                <textarea
                    id="technologies"
                    name="technologies[]"
                    rows="4"
                    class="form-control @error('technologies') is-invalid @enderror @error('technologies.*') is-invalid @enderror"
                    placeholder="Enter one item per line"
                >{{ $listValue('technologies') }}</textarea>
                @error('technologies')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
                @error('technologies.*')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
                <div class="form-text">Enter one technology per line.</div>
            </div>

            <div class="col-md-6">
                <div class="form-check form-switch">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="is_featured"
                        id="is_featured"
                        value="1"
                        @checked((bool) $stringValue('is_featured', $formService?->is_featured ?? false))
                    >
                    <label class="form-check-label" for="is_featured">
                        Featured service
                    </label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-check form-switch">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="is_active"
                        id="is_active"
                        value="1"
                        @checked((bool) $stringValue('is_active', $formService?->is_active ?? true))
                    >
                    <label class="form-check-label" for="is_active">
                        Active
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex flex-wrap gap-2">
    <button type="submit" class="btn btn-primary">
        {{ $submitLabel }}
    </button>

    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">
        Cancel
    </a>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('thumbnail');
    const preview = document.getElementById('thumbnail-preview');

    if (!input || !preview) {
        return;
    }

    input.addEventListener('change', function () {
        const file = this.files && this.files[0];

        if (!file) {
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif'
        ];

        if (!allowedTypes.includes(file.type)) {
            this.value = '';
            alert('Please select a JPG, PNG, WEBP or GIF image.');
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            this.value = '';
            alert('Thumbnail image must be 2 MB or less.');
            return;
        }

        preview.src = URL.createObjectURL(file);
        preview.hidden = false;
    });
});
</script>
