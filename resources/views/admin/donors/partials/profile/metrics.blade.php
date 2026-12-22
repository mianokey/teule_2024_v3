{{-- DONOR PROFILE METRICS --}}

<div class="row g-3 mb-4">

    <div class="col-md-3 col-sm-6">
        <div class="requisition-section h-100">
            <div class="requisition-details-body">
                <div class="d-flex align-items-center gap-3">

                    <div class="requisition-section-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>

                    <div>
                        <div class="requisition-field-label">
                            Total Donations
                        </div>

                        <div class="requisition-page-title">
                            {{ $donationCount }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="requisition-section h-100">
            <div class="requisition-details-body">
                <div class="d-flex align-items-center gap-3">

                    <div class="requisition-section-icon">
                        <i class="fas fa-comments"></i>
                    </div>

                    <div>
                        <div class="requisition-field-label">
                            Relationship Interactions
                        </div>

                        <div class="requisition-page-title">
                            {{ $relationshipCommunicationCount }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="requisition-section h-100">
            <div class="requisition-details-body">
                <div class="d-flex align-items-center gap-3">

                    <div class="requisition-section-icon">
                        <i class="fas fa-tasks"></i>
                    </div>

                    <div>
                        <div class="requisition-field-label">
                            Open Tasks
                        </div>

                        <div class="requisition-page-title">
                            {{ $openTaskCount }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="requisition-section h-100">
            <div class="requisition-details-body">
                <div class="d-flex align-items-center gap-3">

                    <div class="requisition-section-icon">
                        <i class="fas fa-folder-open"></i>
                    </div>

                    <div>
                        <div class="requisition-field-label">
                            Funding Opportunities
                        </div>

                        <div class="requisition-page-title">
                            {{ $opportunityCount }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>