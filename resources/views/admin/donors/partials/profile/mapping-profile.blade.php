{{-- DONOR MAPPING AND FUNDING PROFILE --}}

@php
    $mappingStatuses = [
        'prospect' => 'Prospect',
        'contacted' => 'Contacted',
        'qualified' => 'Qualified',
        'cultivation' => 'Cultivation',
        'active' => 'Active',
        'inactive' => 'Inactive',
    ];

    $mappingPriorities = [
        'low' => 'Low',
        'medium' => 'Medium',
        'high' => 'High',
        'urgent' => 'Urgent',
    ];

    $donorTypes = [
        'individual' => 'Individual',
        'foundation' => 'Foundation',
        'corporate' => 'Corporate',
        'institutional' => 'Institutional',
        'government' => 'Government',
        'faith_based' => 'Faith Based',
        'local_organised_groups' => 'Local Organised Groups',
        'other' => 'Other',
    ];
@endphp

<div class="requisition-section">

    <div class="requisition-section-header">
        <div class="requisition-section-heading">
            <div class="requisition-section-icon">
                <i class="fas fa-bullseye"></i>
            </div>

            <div>
                <h5>Donor Mapping & Funding Profile</h5>
                <p>Classification, funding interests and engagement planning</p>
            </div>
        </div>

        <a href="{{ route('admin.donors.edit', $donor) }}"
           class="requisition-add-button">
            <i class="fas fa-edit"></i>
            Update Profile
        </a>
    </div>

    <div class="requisition-details-body">

        <div class="row g-3">

            <div class="col-md-3 col-sm-6">
                <div class="requisition-field-label">Donor Type</div>
                <div class="requisition-input">
                    {{ $donorTypes[$donor->donor_type] ?? 'Not specified' }}
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="requisition-field-label">Mapping Status</div>
                <div class="requisition-input">
                    {{ $mappingStatuses[$donor->mapping_status] ?? ucfirst($donor->mapping_status ?? 'prospect') }}
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="requisition-field-label">Priority</div>
                <div class="requisition-input">
                    {{ $mappingPriorities[$donor->mapping_priority] ?? 'Medium' }}
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="requisition-field-label">Mapping Score</div>
                <div class="requisition-input">
                    {{ $donor->mapping_score ?? 0 }} / 100
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="requisition-field-label">Country</div>
                <div class="requisition-input">
                    {{ $donor->country ?: 'Not stated' }}
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="requisition-field-label">City</div>
                <div class="requisition-input">
                    {{ $donor->city ?: 'Not stated' }}
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="requisition-field-label">Last Contacted</div>
                <div class="requisition-input">
                    {{ $donor->last_contacted_at?->format('d M Y') ?? 'Not recorded' }}
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="requisition-field-label">Next Follow-up</div>
                <div class="requisition-input">
                    {{ $donor->next_follow_up_at?->format('d M Y H:i') ?? 'Not scheduled' }}
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="requisition-field-label">Contact Person</div>
                <div class="requisition-input">
                    {{ $donor->contact_person ?: 'Not stated' }}
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="requisition-field-label">Designation</div>
                <div class="requisition-input">
                    {{ $donor->contact_designation ?: 'Not stated' }}
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="requisition-field-label">Contact Phone</div>
                <div class="requisition-input">
                    {{ $donor->contact_phone ?: 'Not stated' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="requisition-field-label">Contact Email</div>
                <div class="requisition-input text-break">
                    {{ $donor->contact_email ?: 'Not stated' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="requisition-field-label">Website</div>
                <div class="requisition-input text-break">
                    @if($donor->website)
                        <a href="{{ $donor->website }}"
                           target="_blank"
                           rel="noopener noreferrer">
                            {{ $donor->website }}
                        </a>
                    @else
                        Not stated
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <div class="requisition-field-label">Funding Interests</div>
                <div class="requisition-input" style="min-height: 85px;">
                    {{ $donor->funding_interests ?: 'Not recorded' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="requisition-field-label">Geographical Focus</div>
                <div class="requisition-input" style="min-height: 85px;">
                    {{ $donor->geographical_focus ?: 'Not recorded' }}
                </div>
            </div>

            <div class="col-md-4">
                <div class="requisition-field-label">Minimum Funding</div>
                <div class="requisition-input">
                    @if($donor->funding_minimum !== null)
                        {{ $donor->funding_currency ?: 'KES' }}
                        {{ number_format((float) $donor->funding_minimum, 2) }}
                    @else
                        Not stated
                    @endif
                </div>
            </div>

            <div class="col-md-4">
                <div class="requisition-field-label">Maximum Funding</div>
                <div class="requisition-input">
                    @if($donor->funding_maximum !== null)
                        {{ $donor->funding_currency ?: 'KES' }}
                        {{ number_format((float) $donor->funding_maximum, 2) }}
                    @else
                        Not stated
                    @endif
                </div>
            </div>

            <div class="col-md-4">
                <div class="requisition-field-label">Funding Cycle</div>
                <div class="requisition-input">
                    {{ $donor->funding_cycle ?: 'Not stated' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="requisition-field-label">Application Method</div>
                <div class="requisition-input" style="min-height: 85px;">
                    {{ $donor->application_method ?: 'Not recorded' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="requisition-field-label">Eligibility Requirements</div>
                <div class="requisition-input" style="min-height: 85px;">
                    {{ $donor->eligibility_requirements ?: 'Not recorded' }}
                </div>
            </div>

            @if($donor->mapping_notes)
                <div class="col-12">
                    <div class="requisition-field-label">Mapping Notes</div>
                    <div class="requisition-input">
                        {{ $donor->mapping_notes }}
                    </div>
                </div>
            @endif

        </div>

    </div>
</div>
