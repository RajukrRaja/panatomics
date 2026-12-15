
@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Create New Lead</h2>
            <p class="text-muted mb-0">Add a prospect to your sales pipeline.</p>
        </div>
        <a href="{{ url('/admin/leads') }}" class="btn btn-outline-secondary">
            Back to Leads
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ url('/admin/leads') }}">
        @csrf

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Contact Information</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">First Name <span class="text-danger">*</span></label>
                        <input type="text" name="first_name" class="form-control"
                               value="{{ old('first_name') }}" maxlength="100" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-control"
                               value="{{ old('last_name') }}" maxlength="100">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email') }}" maxlength="191">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ old('phone') }}" maxlength="30">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Alternate Phone</label>
                        <input type="text" name="alternate_phone" class="form-control"
                               value="{{ old('alternate_phone') }}" maxlength="30">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Job Title</label>
                        <input type="text" name="job_title" class="form-control"
                               value="{{ old('job_title') }}" maxlength="150">
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Company Information</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Company Name</label>
                        <input type="text" name="company_name" class="form-control"
                               value="{{ old('company_name') }}" maxlength="191">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Company Website</label>
                        <input type="url" name="company_website" class="form-control"
                               value="{{ old('company_website') }}" maxlength="255"
                               placeholder="https://example.com">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Industry</label>
                        <input type="text" name="industry" class="form-control"
                               value="{{ old('industry') }}" maxlength="100">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Company Size</label>
                        <select name="company_size" class="form-select">
                            <option value="">Select company size</option>
                            @foreach(['1-10', '11-50', '51-200', '201-500', '501-1000', '1000+'] as $size)
                                <option value="{{ $size }}" @selected(old('company_size') === $size)>
                                    {{ $size }} employees
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Address Line 1</label>
                        <input type="text" name="address_line_1" class="form-control"
                               value="{{ old('address_line_1') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Address Line 2</label>
                        <input type="text" name="address_line_2" class="form-control"
                               value="{{ old('address_line_2') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" value="{{ old('city') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">State</label>
                        <input type="text" name="state" class="form-control" value="{{ old('state') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Postal Code</label>
                        <input type="text" name="postal_code" class="form-control"
                               value="{{ old('postal_code') }}" maxlength="20">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Country</label>
                        <input type="text" name="country" class="form-control"
                               value="{{ old('country', 'India') }}" maxlength="100">
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Lead Classification</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status_id" class="form-select">
                            <option value="">Select status</option>
                            @foreach($statuses as $status)
                                <option value="{{ $status->id }}"
                                    @selected((string) old('status_id', $statuses->firstWhere('is_default', true)?->id) === (string) $status->id)>
                                    {{ $status->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Source</label>
                        <select name="source_id" class="form-select">
                            <option value="">Select source</option>
                            @foreach($sources as $source)
                                <option value="{{ $source->id }}"
                                    @selected((string) old('source_id') === (string) $source->id)>
                                    {{ $source->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Pipeline</label>
                        <select name="pipeline_id" id="pipeline_id" class="form-select">
                            <option value="">Select pipeline</option>
                            @foreach($pipelines as $pipeline)
                                <option value="{{ $pipeline->id }}"
                                    @selected((string) old('pipeline_id', $pipelines->firstWhere('is_default', true)?->id) === (string) $pipeline->id)>
                                    {{ $pipeline->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Pipeline Stage</label>
                        <select name="pipeline_stage_id" id="pipeline_stage_id" class="form-select">
                            <option value="">Select stage</option>
                            @foreach($stages as $stage)
                                <option value="{{ $stage->id }}"
                                        data-pipeline="{{ $stage->pipeline_id }}"
                                        @selected((string) old('pipeline_stage_id') === (string) $stage->id)>
                                    {{ $stage->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Priority</label>
                        <select name="priority" class="form-select" required>
                            @foreach(['low', 'medium', 'high', 'urgent'] as $priority)
                                <option value="{{ $priority }}"
                                    @selected(old('priority', 'medium') === $priority)>
                                    {{ ucfirst($priority) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Estimated Value</label>
                        <input type="number" name="estimated_value" class="form-control"
                               value="{{ old('estimated_value') }}" min="0" step="0.01">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Currency</label>
                        <input type="text" name="currency" class="form-control"
                               value="{{ old('currency', 'INR') }}" maxlength="3" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Lead Score (0–255)</label>
                        <input type="number" name="score" class="form-control"
                               value="{{ old('score', 0) }}" min="0" max="255">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Assign To</label>
                        <select name="assigned_to" class="form-select">
                            <option value="">Unassigned</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}"
                                    @selected((string) old('assigned_to') === (string) $user->id)>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Next Follow-up</label>
                        <input type="datetime-local" name="next_follow_up_at" class="form-control"
                               value="{{ old('next_follow_up_at') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Last Contacted At</label>
                        <input type="datetime-local" name="last_contacted_at" class="form-control"
                               value="{{ old('last_contacted_at') }}">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Lost Reason (if applicable)</label>
                        <textarea name="lost_reason" class="form-control" rows="2">{{ old('lost_reason') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Communication Consent</h5>
            </div>
            <div class="card-body">
                <div class="form-check mb-2">
                    <input type="hidden" name="email_consent" value="0">
                    <input type="checkbox" name="email_consent" value="1"
                           class="form-check-input" id="email_consent"
                           @checked(old('email_consent'))>
                    <label class="form-check-label" for="email_consent">
                        Lead has consented to email communication
                    </label>
                </div>

                <div class="form-check">
                    <input type="hidden" name="sms_consent" value="0">
                    <input type="checkbox" name="sms_consent" value="1"
                           class="form-check-input" id="sms_consent"
                           @checked(old('sms_consent'))>
                    <label class="form-check-label" for="sms_consent">
                        Lead has consented to SMS communication
                    </label>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ url('/admin/leads') }}" class="btn btn-light border">Cancel</a>
            <button type="submit" class="btn btn-primary px-4">Create Lead</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const pipeline = document.getElementById('pipeline_id');
    const stage = document.getElementById('pipeline_stage_id');

    function filterStages() {
        const pipelineId = pipeline.value;
        let selectedStillVisible = false;

        Array.from(stage.options).forEach(function (option) {
            if (!option.value) {
                option.hidden = false;
                return;
            }

            const visible = !pipelineId || option.dataset.pipeline === pipelineId;
            option.hidden = !visible;

            if (visible && option.selected) {
                selectedStillVisible = true;
            }
        });

        if (!selectedStillVisible) {
            stage.value = '';
        }
    }

    pipeline.addEventListener('change', filterStages);
    filterStages();
});
</script>
@endsection
