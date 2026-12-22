{{-- DONOR PROFILE OVERVIEW --}}

<div class="requisition-section">

    <div class="requisition-section-header">

        <div class="requisition-section-heading">

            <div class="requisition-section-icon">
                <i class="fas fa-address-card"></i>
            </div>

            <div>
                <h5>Donor Information</h5>
                <p>Contact and profile details</p>
            </div>

        </div>

        <span class="requisition-count-badge">
            {{ $donor->donor_number }}
        </span>

    </div>

    <div class="requisition-details-body">

        <div class="row g-3">

            <div class="col-md-4 col-sm-6">
                <div class="requisition-field-label">Donor Number</div>
                <div class="requisition-input">
                    {{ $donor->donor_number ?: '—' }}
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="requisition-field-label">Full Name</div>
                <div class="requisition-input">
                    {{ $donor->name ?: '—' }}
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="requisition-field-label">Organization</div>
                <div class="requisition-input">
                    {{ $donor->organization ?: 'Not stated' }}
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="requisition-field-label">Phone</div>
                <div class="requisition-input">
                    {{ $donor->phone ?: 'Not stated' }}
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="requisition-field-label">Email</div>
                <div class="requisition-input text-break">
                    {{ $donor->email ?: 'Not stated' }}
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="requisition-field-label">Address</div>
                <div class="requisition-input">
                    {{ $donor->address ?: 'Not stated' }}
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="requisition-field-label">Donor Type</div>
                <div class="requisition-input">
                    {{ $donor->donor_type
                        ? ucfirst(str_replace('_', ' ', $donor->donor_type))
                        : 'Not specified' }}
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="requisition-field-label">Mapping Status</div>
                <div class="requisition-input">
                    {{ ucfirst($donor->mapping_status ?? 'prospect') }}
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="requisition-field-label">Priority</div>
                <div class="requisition-input">
                    {{ ucfirst($donor->mapping_priority ?? 'medium') }}
                </div>
            </div>

            @if($donor->notes)
                <div class="col-12">
                    <div class="requisition-field-label">Notes</div>
                    <div class="requisition-input">
                        {{ $donor->notes }}
                    </div>
                </div>
            @endif

        </div>

    </div>

</div>