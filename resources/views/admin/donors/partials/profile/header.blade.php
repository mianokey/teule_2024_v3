{{-- DONOR PROFILE HEADER --}}
<div class="requisition-page-header">

    <div class="requisition-header-content">

        <div class="requisition-header-icon">
            <i class="fas fa-user"></i>
        </div>

        <div>
            <div class="requisition-breadcrumb">
                <span>Donations</span>
                <span>/</span>
                <span>Donors</span>
                <span>/</span>
                <span>{{ $donor->donor_number }}</span>
            </div>

            <h1 class="requisition-page-title">
                {{ $donor->name }}
            </h1>

            <p class="requisition-page-subtitle">
                Donor relationship and giving profile
            </p>
        </div>

    </div>

    <div class="requisition-header-right">

        <button type="button"
                class="requisition-add-button primary"
                data-bs-toggle="modal"
                data-bs-target="#donorStatementModal">
            <i class="fas fa-file-pdf"></i>
            Donor Statement
        </button>

        <a href="{{ route('admin.donors.edit', $donor) }}"
           class="requisition-add-button primary">
            <i class="fas fa-edit"></i>
            Edit Donor
        </a>
        <button type="button"
    class="requisition-add-button"
    id="loadCommunicationHistory"
    data-url="{{ route('admin.donors.relationship-communications.index', $donor->id) }}"
    data-bs-toggle="modal"
    data-bs-target="#communicationHistoryModal">

    <i class="fas fa-history me-1"></i>
    Communication History
</button>
<button type="button"
    class="requisition-add-button"
    id="loadDonorTasks"
    data-url="{{ route('admin.donors.tasks.index', $donor->id) }}"
    data-bs-toggle="modal"
    data-bs-target="#donorTaskHistoryModal">

    <i class="fas fa-tasks me-1"></i>
    Tasks & Follow-ups
</button>


        <a href="{{ route('admin.donors.index') }}"
           class="requisition-cancel-button">
            <i class="fas fa-arrow-left"></i>
            Back
        </a>

    </div>

</div>