@php
    $donor = $donor ?? null;

    $field = fn ($name, $default = '') => old($name, $donor ? ($donor->{$name} ?? $default) : $default);

    $donorTypes = [
        'individual' => 'Individual',
        'foundation' => 'Foundation',
        'corporate' => 'Corporate',
        'institutional' => 'Institutional',
        'government' => 'Government',
        'faith_based' => 'Faith Based',
        'local_organised_groups' => 'Local Organised Groups',
        'company' => 'Company',
        'hotels' => 'Hotels',
        'ngo' => 'NGO',
        'other' => 'Other',
    ];

    $statuses = [
        'prospect' => 'Prospect',
        'contacted' => 'Contacted',
        'qualified' => 'Qualified',
        'cultivation' => 'Cultivation',
        'active' => 'Active Donor',
        'inactive' => 'Inactive',
    ];

    $priorities = [
        'low' => 'Low',
        'medium' => 'Medium',
        'high' => 'High',
        'urgent' => 'Urgent',
    ];
@endphp

{{-- BASIC INFORMATION --}}
<div class="requisition-section">
    <div class="requisition-section-header">
        <div class="requisition-section-heading">
            <div class="requisition-section-icon">
                <i class="fa fa-user"></i>
            </div>
            <div>
                <h5>Basic Information</h5>
                <p>Enter the donor or prospective funding partner's details.</p>
            </div>
        </div>
    </div>

    <div class="requisition-details-body">
        <div class="row g-2">

            @if($donor)
                <div class="col-md-3">
                    <div class="requisition-form-group">
                        <label class="requisition-field-label">Donor Number</label>
                        <input type="text" class="requisition-input form-control-sm"
                               value="{{ $donor->donor_number }}" readonly>
                    </div>
                </div>
            @endif

            <div class="{{ $donor ? 'col-md-6' : 'col-md-6' }}">
                <div class="requisition-form-group">
                    <label for="name" class="requisition-field-label">
                        Donor / Organization Name <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="name" id="name"
                           class="requisition-input form-control-sm"
                           value="{{ $field('name') }}" maxlength="255" required>
                    @error('name') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-3">
                <div class="requisition-form-group">
                    <label for="donor_type" class="requisition-field-label">Donor Type</label>
                    <select name="donor_type" id="donor_type" class="requisition-input form-select-sm">
                        <option value="">Select type</option>
                        @foreach($donorTypes as $value => $label)
                            <option value="{{ $value }}" @selected($field('donor_type') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('donor_type') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-4">
                <div class="requisition-form-group">
                    <label for="organization" class="requisition-field-label">Organization</label>
                    <input type="text" name="organization" id="organization"
                           class="requisition-input form-control-sm"
                           value="{{ $field('organization') }}" maxlength="255">
                    @error('organization') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-4">
                <div class="requisition-form-group">
                    <label for="mapping_status" class="requisition-field-label">
                        Mapping Status <span class="text-danger">*</span>
                    </label>
                    <select name="mapping_status" id="mapping_status"
                            class="requisition-input form-select-sm" required>
                        @foreach($statuses as $value => $label)
                            <option value="{{ $value }}" @selected($field('mapping_status', 'prospect') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('mapping_status') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-4">
                <div class="requisition-form-group">
                    <label for="mapping_priority" class="requisition-field-label">
                        Mapping Priority <span class="text-danger">*</span>
                    </label>
                    <select name="mapping_priority" id="mapping_priority"
                            class="requisition-input form-select-sm" required>
                        @foreach($priorities as $value => $label)
                            <option value="{{ $value }}" @selected($field('mapping_priority', 'medium') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('mapping_priority') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

        </div>
    </div>
</div>

{{-- CONTACT INFORMATION --}}
<div class="requisition-section">
    <div class="requisition-section-header">
        <div class="requisition-section-heading">
            <div class="requisition-section-icon">
                <i class="fa fa-address-card"></i>
            </div>
            <div>
                <h5>Contact Information</h5>
                <p>Capture the main contact details and organization representative.</p>
            </div>
        </div>
    </div>

    <div class="requisition-details-body">
        <div class="row g-2">

            @foreach([
                'phone' => ['Main Phone', 'text'],
                'email' => ['Main Email', 'email'],
                'contact_person' => ['Contact Person', 'text'],
                'contact_designation' => ['Designation', 'text'],
                'contact_email' => ['Contact Email', 'email'],
                'contact_phone' => ['Contact Phone', 'text'],
                'country' => ['Country', 'text'],
                'city' => ['City / Town', 'text'],
                'website' => ['Website', 'url'],
            ] as $name => [$label, $type])

                <div class="col-md-4">
                    <div class="requisition-form-group">
                        <label for="{{ $name }}" class="requisition-field-label">{{ $label }}</label>
                        <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}"
                               class="requisition-input form-control-sm"
                               value="{{ $field($name, $name === 'country' ? 'Kenya' : '') }}"
                               maxlength="255">
                        @error($name) <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

            @endforeach

            <div class="col-md-12">
                <div class="requisition-form-group">
                    <label for="address" class="requisition-field-label">Physical / Postal Address</label>
                    <textarea name="address" id="address"
                              class="requisition-input form-control-sm"
                              rows="2" maxlength="1000">{{ $field('address') }}</textarea>
                    @error('address') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

        </div>
    </div>
</div>

{{-- FUNDING PROFILE --}}
<div class="requisition-section">
    <div class="requisition-section-header">
        <div class="requisition-section-heading">
            <div class="requisition-section-icon">
                <i class="fa fa-hand-holding-usd"></i>
            </div>
            <div>
                <h5>Funding Profile</h5>
                <p>Record funding interests, geographical focus and funding requirements.</p>
            </div>
        </div>
    </div>

    <div class="requisition-details-body">
        <div class="row g-2">

            <div class="col-md-6">
                <div class="requisition-form-group">
                    <label for="funding_interests" class="requisition-field-label">Funding Interests</label>
                    <textarea name="funding_interests" id="funding_interests"
                              class="requisition-input form-control-sm" rows="2"
                              maxlength="5000"
                              placeholder="Education, child protection, healthcare, nutrition...">{{ $field('funding_interests') }}</textarea>
                    @error('funding_interests') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="requisition-form-group">
                    <label for="geographical_focus" class="requisition-field-label">Geographical Focus</label>
                    <textarea name="geographical_focus" id="geographical_focus"
                              class="requisition-input form-control-sm" rows="2"
                              maxlength="5000">{{ $field('geographical_focus') }}</textarea>
                    @error('geographical_focus') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-4">
                <div class="requisition-form-group">
                    <label for="funding_minimum" class="requisition-field-label">Minimum Funding Amount</label>
                    <input type="number" step="0.01" min="0" name="funding_minimum"
                           id="funding_minimum" class="requisition-input form-control-sm"
                           value="{{ $field('funding_minimum') }}">
                    @error('funding_minimum') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-4">
                <div class="requisition-form-group">
                    <label for="funding_maximum" class="requisition-field-label">Maximum Funding Amount</label>
                    <input type="number" step="0.01" min="0" name="funding_maximum"
                           id="funding_maximum" class="requisition-input form-control-sm"
                           value="{{ $field('funding_maximum') }}">
                    @error('funding_maximum') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-4">
                <div class="requisition-form-group">
                    <label for="funding_currency" class="requisition-field-label">
                        Funding Currency <span class="text-danger">*</span>
                    </label>
                    <select name="funding_currency" id="funding_currency"
                            class="requisition-input form-select-sm" required>
                        @foreach(['KES', 'USD', 'EUR', 'GBP'] as $currency)
                            <option value="{{ $currency }}" @selected($field('funding_currency', 'KES') === $currency)>
                                {{ $currency }}
                            </option>
                        @endforeach
                    </select>
                    @error('funding_currency') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="requisition-form-group">
                    <label for="funding_cycle" class="requisition-field-label">Funding Cycle</label>
                    <input type="text" name="funding_cycle" id="funding_cycle"
                           class="requisition-input form-control-sm"
                           value="{{ $field('funding_cycle') }}" maxlength="255"
                           placeholder="Annual, quarterly, rolling applications...">
                    @error('funding_cycle') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="requisition-form-group">
                    <label for="application_method" class="requisition-field-label">Application Method</label>
                    <input type="text" name="application_method" id="application_method"
                           class="requisition-input form-control-sm"
                           value="{{ $field('application_method') }}" maxlength="2000">
                    @error('application_method') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-12">
                <div class="requisition-form-group">
                    <label for="eligibility_requirements" class="requisition-field-label">Eligibility Requirements</label>
                    <textarea name="eligibility_requirements" id="eligibility_requirements"
                              class="requisition-input form-control-sm" rows="2"
                              maxlength="5000">{{ $field('eligibility_requirements') }}</textarea>
                    @error('eligibility_requirements') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

        </div>
    </div>
</div>

{{-- MAPPING AND FOLLOW-UP --}}
<div class="requisition-section">
    <div class="requisition-section-header">
        <div class="requisition-section-heading">
            <div class="requisition-section-icon">
                <i class="fa fa-bullseye"></i>
            </div>
            <div>
                <h5>Mapping and Follow-up</h5>
                <p>Capture research findings and the next planned engagement date.</p>
            </div>
        </div>
    </div>

    <div class="requisition-details-body">
        <div class="row g-2">

            <div class="col-md-4">
                <div class="requisition-form-group">
                    <label for="next_follow_up_at" class="requisition-field-label">Next Follow-up Date</label>
                    <input type="datetime-local" name="next_follow_up_at" id="next_follow_up_at"
                           class="requisition-input form-control-sm"
                           value="{{ $field('next_follow_up_at') ? \Illuminate\Support\Carbon::parse($field('next_follow_up_at'))->format('Y-m-d\TH:i') : '' }}">
                    @error('next_follow_up_at') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-12">
                <div class="requisition-form-group">
                    <label for="mapping_notes" class="requisition-field-label">Mapping Notes</label>
                    <textarea name="mapping_notes" id="mapping_notes"
                              class="requisition-input form-control-sm" rows="2"
                              maxlength="5000"
                              placeholder="Research findings, donor background and possible opportunities...">{{ $field('mapping_notes') }}</textarea>
                    @error('mapping_notes') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-12">
                <div class="requisition-form-group">
                    <label for="notes" class="requisition-field-label">General Notes</label>
                    <textarea name="notes" id="notes"
                              class="requisition-input form-control-sm" rows="2"
                              maxlength="5000">{{ $field('notes') }}</textarea>
                    @error('notes') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

        </div>
    </div>
</div>