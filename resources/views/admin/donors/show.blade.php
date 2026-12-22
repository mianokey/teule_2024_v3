@extends('layouts.admin')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/stores.css') }}">
@endpush

@section('content')

@php
    $communicationsByDonation = $donor->communications
        ->groupBy('donation_id');

    $donationCount = $donor->donations->count();

    $transactionalCommunicationCount = $donor->communications->count();

    $relationshipCommunicationCount = $donor->relationshipCommunications->count();

    $communicationCountTotal = $transactionalCommunicationCount
        + $relationshipCommunicationCount;

    $openTaskCount = $donor->tasks
        ->whereNotIn('status', ['completed', 'cancelled'])
        ->count();

    $teamMemberCount = $donor->teamMembers->count();

    $opportunityCount = $donor->fundingOpportunities->count();
@endphp

<div class="store-requisition-page">

    {{-- ============================================================
         DONOR HEADER
    ============================================================= --}}
    @include('admin.donors.partials.profile.header')


    {{-- ============================================================
         DONOR METRICS
    ============================================================= --}}
    @include('admin.donors.partials.profile.metrics')


    {{-- ============================================================
         COLLAPSIBLE PROFILE SECTIONS
    ============================================================= --}}

    {{-- DONOR OVERVIEW --}}
    <div class="requisition-section mb-3">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">
                <div class="requisition-section-icon">
                    <i class="fas fa-user-circle"></i>
                </div>

                <div>
                    <h5>Donor Overview</h5>
                    <p>Contact information and donor profile</p>
                </div>
            </div>

            <button type="button"
                    class="requisition-add-button"
                    data-bs-toggle="collapse"
                    data-bs-target="#donorOverviewCollapse"
                    aria-expanded="false"
                    aria-controls="donorOverviewCollapse">
                <i class="fas fa-chevron-down me-1"></i>
                View
            </button>

        </div>

        <div class="collapse" id="donorOverviewCollapse">
            @include('admin.donors.partials.profile.overview')
        </div>

    </div>


    {{-- MAPPING AND FUNDING PROFILE --}}
    <div class="requisition-section mb-3">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">
                <div class="requisition-section-icon">
                    <i class="fas fa-bullseye"></i>
                </div>

                <div>
                    <h5>Mapping & Funding Profile</h5>
                    <p>Donor classification, interests and funding information</p>
                </div>
            </div>

            <button type="button"
                    class="requisition-add-button"
                    data-bs-toggle="collapse"
                    data-bs-target="#donorMappingCollapse"
                    aria-expanded="false"
                    aria-controls="donorMappingCollapse">
                <i class="fas fa-chevron-down me-1"></i>
                View
            </button>

        </div>

        <div class="collapse" id="donorMappingCollapse">
            @include('admin.donors.partials.profile.mapping-profile')
        </div>

    </div>


    {{-- RELATIONSHIP MANAGEMENT --}}
    <div class="requisition-section mb-3">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">
                <div class="requisition-section-icon">
                    <i class="fas fa-handshake"></i>
                </div>

                <div>
                    <h5>Relationship Management</h5>
                    <p>Engagement, opportunities and donor follow-ups</p>
                </div>
            </div>

            <button type="button"
                    class="requisition-add-button"
                    data-bs-toggle="collapse"
                    data-bs-target="#donorRelationshipCollapse"
                    aria-expanded="false"
                    aria-controls="donorRelationshipCollapse">
                <i class="fas fa-chevron-down me-1"></i>
                View
            </button>

        </div>

        <div class="collapse" id="donorRelationshipCollapse">
            @include('admin.donors.partials.profile.relationship-dashboard')
        </div>

    </div>


    {{-- ============================================================
         DONATION HISTORY
    ============================================================= --}}
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">
                <div class="requisition-section-icon">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>

                <div>
                    <h5>Donation History</h5>
                    <p>Donations and related communications</p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">

                <span class="requisition-count-badge">
                    {{ $donationCount }}
                    {{ $donationCount === 1 ? 'Donation' : 'Donations' }}
                </span>

                <button type="button"
                        class="requisition-add-button"
                        data-bs-toggle="collapse"
                        data-bs-target="#donationHistoryCollapse"
                        aria-expanded="false"
                        aria-controls="donationHistoryCollapse">
                    <i class="fas fa-chevron-down me-1"></i>
                    View
                </button>

            </div>

        </div>


        {{-- COLLAPSIBLE DONATION TABLE --}}
        <div class="collapse" id="donationHistoryCollapse">

            <div class="requisition-details-body">

                @if($donor->donations->isNotEmpty())

                    <div class="requisition-list-table-wrapper">

                        <table class="requisition-list-table">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Donation</th>
                                    <th>Date</th>
                                    <th>Source</th>
                                    <th>Amount</th>
                                    <th>Communications</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($donor->donations as $donation)

                                    @php
                                        $donationCommunications =
                                            $communicationsByDonation->get(
                                                $donation->id,
                                                collect()
                                            );

                                        $communicationCount =
                                            $donationCommunications->count();

                                        $sentCount = $donationCommunications
                                            ->where('status', 'sent')
                                            ->count();

                                        $pendingCount = $donationCommunications
                                            ->where('status', 'pending')
                                            ->count();

                                        $sendingCount = $donationCommunications
                                            ->where('status', 'sending')
                                            ->count();

                                        $failedCount = $donationCommunications
                                            ->where('status', 'failed')
                                            ->count();

                                        $cancelledCount = $donationCommunications
                                            ->where('status', 'cancelled')
                                            ->count();
                                    @endphp

                                    <tr>

                                        <td>
                                            <span class="requisition-list-row-number">
                                                {{ $loop->iteration }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="requisition-list-number">
                                                <a href="{{ route('admin.donations.show', $donation) }}">
                                                    {{ $donation->donation_number }}
                                                </a>
                                            </div>

                                            <div class="requisition-list-meta">
                                                {{ ucfirst(str_replace('_', ' ', $donation->type)) }}
                                            </div>

                                            @if($donation->purpose)
                                                <div class="requisition-list-purpose">
                                                    {{ $donation->purpose }}
                                                </div>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="requisition-list-date">
                                                {{ $donation->donation_date?->format('d M Y') ?? '—' }}
                                            </div>
                                        </td>

                                        <td>
                                            {{ $donation->source
                                                ? ucfirst(str_replace('_', ' ', $donation->source))
                                                : '—' }}
                                        </td>

                                        <td>
                                            @if($donation->amount !== null)
                                                <strong>
                                                    {{ $donation->currency ?: 'KES' }}
                                                    {{ number_format((float) $donation->amount, 2) }}
                                                </strong>
                                            @else
                                                <span>—</span>
                                            @endif
                                        </td>

                                        <td>

                                            @if($communicationCount > 0)

                                                <div class="d-flex flex-wrap gap-1">

                                                    @if($sentCount > 0)
                                                        <span class="requisition-list-status requisition-list-status-approved">
                                                            <i class="fas fa-check-circle"></i>
                                                            {{ $sentCount }} sent
                                                        </span>
                                                    @endif

                                                    @if($pendingCount > 0)
                                                        <span class="requisition-list-status requisition-list-status-pending">
                                                            <i class="fas fa-clock"></i>
                                                            {{ $pendingCount }} pending
                                                        </span>
                                                    @endif

                                                    @if($sendingCount > 0)
                                                        <span class="requisition-list-status requisition-list-status-pending">
                                                            <i class="fas fa-paper-plane"></i>
                                                            {{ $sendingCount }} sending
                                                        </span>
                                                    @endif

                                                    @if($failedCount > 0)
                                                        <span class="requisition-list-status requisition-list-status-rejected">
                                                            <i class="fas fa-exclamation-circle"></i>
                                                            {{ $failedCount }} failed
                                                        </span>
                                                    @endif

                                                    @if($cancelledCount > 0)
                                                        <span class="requisition-list-status">
                                                            <i class="fas fa-ban"></i>
                                                            {{ $cancelledCount }} cancelled
                                                        </span>
                                                    @endif

                                                </div>

                                            @else

                                                <span class="text-muted">
                                                    No communications
                                                </span>

                                            @endif

                                        </td>

                                        <td>
                                            <div class="requisition-list-actions">

                                                <a href="{{ route('admin.donations.show', $donation) }}"
                                                   class="requisition-list-action"
                                                   title="View donation">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                @if($communicationCount > 0)
                                                    <button type="button"
                                                            class="requisition-list-action"
                                                            title="View communication history"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#communicationModal{{ $donation->id }}">
                                                        <i class="fas fa-comments"></i>
                                                    </button>
                                                @endif

                                            </div>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="requisition-table-empty">

                        <div class="requisition-empty-icon">
                            <i class="fas fa-hand-holding-heart"></i>
                        </div>

                        <h5>No donations yet</h5>

                        <p>
                            No donations have been recorded for this donor.
                        </p>

                    </div>

                @endif

            </div>

        </div>


        {{-- ========================================================
             TRANSACTIONAL COMMUNICATION MODALS

             Kept outside the collapsed donation history so
             Bootstrap can open them correctly.
        ========================================================= --}}

        @foreach($donor->donations as $donation)

            @php
                $donationCommunications =
                    $communicationsByDonation->get(
                        $donation->id,
                        collect()
                    );

                $communicationCount =
                    $donationCommunications->count();
            @endphp

            @if($communicationCount > 0)

                <div class="modal fade"
                     id="communicationModal{{ $donation->id }}"
                     tabindex="-1"
                     aria-labelledby="communicationModalLabel{{ $donation->id }}"
                     aria-hidden="true">

                    <div class="modal-dialog modal-lg modal-dialog-scrollable">

                        <div class="modal-content">

                            <div class="modal-header">

                                <div>
                                    <h5 class="modal-title"
                                        id="communicationModalLabel{{ $donation->id }}">
                                        <i class="fas fa-comments me-2"></i>
                                        Communication History
                                    </h5>

                                    <div class="text-muted small mt-1">

                                        {{ $donation->donation_number }}

                                        @if($donation->amount !== null)
                                            <span class="mx-1">•</span>
                                            {{ $donation->currency ?: 'KES' }}
                                            {{ number_format((float) $donation->amount, 2) }}
                                        @endif

                                        @if($donation->donation_date)
                                            <span class="mx-1">•</span>
                                            {{ $donation->donation_date->format('d M Y') }}
                                        @endif

                                    </div>
                                </div>

                                <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"
                                        aria-label="Close"></button>

                            </div>


                            <div class="modal-body">

                                @foreach($donationCommunications as $communication)

                                    @php
                                        $statusClasses = [
                                            'pending' => 'requisition-list-status-pending',
                                            'sending' => 'requisition-list-status-pending',
                                            'sent' => 'requisition-list-status-approved',
                                            'failed' => 'requisition-list-status-rejected',
                                            'cancelled' => '',
                                        ];

                                        $statusClass =
                                            $statusClasses[$communication->status]
                                            ?? '';

                                        $channelIcon = match($communication->channel) {
                                            'email' => 'fa-envelope',
                                            'sms' => 'fa-sms',
                                            default => 'fa-paper-plane',
                                        };
                                    @endphp

                                    <div class="requisition-section mb-3">

                                        <div class="requisition-section-header">

                                            <div class="requisition-section-heading">

                                                <div class="requisition-section-icon">
                                                    <i class="fas {{ $channelIcon }}"></i>
                                                </div>

                                                <div>
                                                    <h5>
                                                        {{ strtoupper($communication->channel) }}
                                                    </h5>

                                                    <p class="text-break">
                                                        {{ $communication->recipient ?: 'Recipient not recorded' }}
                                                    </p>
                                                </div>

                                            </div>

                                            <span class="requisition-list-status {{ $statusClass }}">
                                                {{ ucfirst($communication->status) }}
                                            </span>

                                        </div>


                                        <div class="requisition-details-body">

                                            {{-- TIMESTAMPS --}}
                                            <div class="row g-3 mb-3">

                                                <div class="col-md-4">
                                                    <div class="requisition-field-label">
                                                        Created
                                                    </div>

                                                    <div>
                                                        {{ $communication->created_at?->format('d M Y H:i') ?? '—' }}
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="requisition-field-label">
                                                        Scheduled
                                                    </div>

                                                    <div>
                                                        {{ $communication->scheduled_at?->format('d M Y H:i') ?? '—' }}
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="requisition-field-label">
                                                        Sent
                                                    </div>

                                                    <div>
                                                        {{ $communication->sent_at?->format('d M Y H:i') ?? '—' }}
                                                    </div>
                                                </div>

                                            </div>


                                            {{-- COMMUNICATION TYPE --}}
                                            @if($communication->type)
                                                <div class="mb-3">
                                                    <div class="requisition-field-label">
                                                        Communication Type
                                                    </div>

                                                    <div>
                                                        {{ ucfirst(str_replace('_', ' ', $communication->type)) }}
                                                    </div>
                                                </div>
                                            @endif


                                            {{-- SUBJECT --}}
                                            @if($communication->subject)
                                                <div class="mb-3">
                                                    <div class="requisition-field-label">
                                                        Subject
                                                    </div>

                                                    <div>
                                                        {{ $communication->subject }}
                                                    </div>
                                                </div>
                                            @endif


                                            {{-- MESSAGE --}}
                                            <div class="mb-3">
                                                <div class="requisition-field-label">
                                                    Message
                                                </div>

                                                <div class="text-break">
                                                    {{ $communication->message ?: 'No message recorded.' }}
                                                </div>
                                            </div>


                                            {{-- SENDING ERROR --}}
                                            @if($communication->error_message)
                                                <div class="alert alert-danger mb-3">

                                                    <strong>
                                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                                        Sending Error
                                                    </strong>

                                                    <div class="mt-1 text-break">
                                                        {{ $communication->error_message }}
                                                    </div>

                                                </div>
                                            @endif


                                            {{-- ACTIONS --}}
                                            <div class="d-flex flex-wrap align-items-center gap-2 mt-3">

                                                <a href="{{ route('admin.donation-communications.show', $communication) }}"
                                                   class="requisition-add-button primary">
                                                    <i class="fas fa-eye"></i>
                                                    View Communication
                                                </a>

                                                @if(
                                                    in_array($communication->channel, ['sms', 'email'])
                                                    && in_array($communication->status, ['sent', 'failed', 'cancelled'])
                                                )

                                                    <form method="POST"
                                                          action="{{ route('admin.donations.resend-thank-you', $donation) }}"
                                                          onsubmit="return confirm('Schedule a new thank-you {{ $communication->channel }}?')">

                                                        @csrf

                                                        <input type="hidden"
                                                               name="channel"
                                                               value="{{ $communication->channel }}">

                                                        <button type="submit"
                                                                class="requisition-add-button">
                                                            <i class="fas fa-redo"></i>
                                                            Resend
                                                        </button>

                                                    </form>

                                                @endif

                                            </div>

                                        </div>

                                    </div>

                                @endforeach

                            </div>


                            <div class="modal-footer">

                                <span class="text-muted small me-auto">
                                    {{ $communicationCount }}
                                    {{ $communicationCount === 1 ? 'communication' : 'communications' }}
                                    recorded for this donation.
                                </span>

                                <button type="button"
                                        class="requisition-cancel-button"
                                        data-bs-dismiss="modal">
                                    Close
                                </button>

                            </div>

                        </div>

                    </div>

                </div>

            @endif

        @endforeach

    </div>


    {{-- ============================================================
         DONOR STATEMENT MODAL
    ============================================================= --}}
    <div class="modal fade"
         id="donorStatementModal"
         tabindex="-1"
         aria-labelledby="donorStatementModalLabel"
         aria-hidden="true">

        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

            <div class="modal-content">

                <div class="modal-header">

                    <div>
                        <h5 class="modal-title" id="donorStatementModalLabel">
                            <i class="fas fa-file-invoice me-2"></i>
                            Donor Statement
                        </h5>

                        <p class="text-muted small mb-0">
                            {{ $donor->name }} |
                            {{ $donor->donor_number }}
                        </p>
                    </div>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>

                </div>


                <div class="modal-body">

                    <form id="donorStatementFilterForm"
                          data-preview-url="{{ route('admin.donors.statement.preview', $donor) }}">

                        <div class="requisition-section mb-3">

                            <div class="requisition-section-header">

                                <div class="requisition-section-heading">

                                    <div class="requisition-section-icon">
                                        <i class="fas fa-filter"></i>
                                    </div>

                                    <div>
                                        <h5>Statement Filters</h5>
                                        <p>Select the transactions to include</p>
                                    </div>

                                </div>

                            </div>


                            <div class="requisition-details-body">

                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label class="requisition-field-label">
                                            From Date
                                        </label>

                                        <input type="date"
                                               name="date_from"
                                               class="requisition-input">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="requisition-field-label">
                                            To Date
                                        </label>

                                        <input type="date"
                                               name="date_to"
                                               class="requisition-input">
                                    </div>

                                    <div class="col-md-12">
                                        <label class="requisition-field-label">
                                            Donation Type
                                        </label>

                                        <select name="type"
                                                class="requisition-input">

                                            <option value="all">All Donations</option>
                                            <option value="cash">Cash Only</option>
                                            <option value="IN_KIND">In-Kind Only</option>

                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="requisition-field-label">
                                            Show In-Kind Valuation
                                        </label>

                                        <select name="show_in_kind_value"
                                                class="requisition-input">

                                            <option value="1" selected>Yes</option>
                                            <option value="0">No</option>

                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="requisition-field-label">
                                            Include In-Kind in Grand Total
                                        </label>

                                        <select name="include_in_kind_total"
                                                class="requisition-input">

                                            <option value="0" selected>No</option>
                                            <option value="1">Yes</option>

                                        </select>
                                    </div>

                                </div>


                                <div class="d-flex justify-content-end mt-3">

                                    <button type="submit"
                                            id="previewStatementButton"
                                            class="requisition-add-button primary">

                                        <i class="fas fa-eye"></i>
                                        Preview Statement

                                    </button>

                                </div>

                            </div>

                        </div>

                    </form>


                    {{-- PREVIEW LOADING --}}
                    <div id="statementPreviewLoading"
                         class="text-center py-5"
                         style="display:none;">

                        <div class="spinner-border"
                             style="color:#00096A;"
                             role="status"></div>

                        <p class="text-muted mt-2 mb-0">
                            Loading statement entries...
                        </p>

                    </div>


                    {{-- PREVIEW ERROR --}}
                    <div id="statementPreviewError"
                         class="alert alert-danger"
                         style="display:none;"></div>


                    {{-- STATEMENT PREVIEW --}}
                    <div id="statementPreviewContainer"></div>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- ================================================================
     OTHER MODALS
================================================================= --}}
@include('admin.donors.partials.modals.communication')

@include('admin.donors.partials.modals.communication-history')

@include('admin.donors.partials.modals.task-history')

@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | DONOR STATEMENT PREVIEW
    |--------------------------------------------------------------------------
    */

    const statementForm = document.getElementById('donorStatementFilterForm');

    if (statementForm) {

        const previewContainer = document.getElementById('statementPreviewContainer');
        const loading = document.getElementById('statementPreviewLoading');
        const error = document.getElementById('statementPreviewError');
        const previewButton = document.getElementById('previewStatementButton');

        statementForm.addEventListener('submit', async function (event) {

            event.preventDefault();

            const previewUrl = statementForm.dataset.previewUrl;
            const params = new URLSearchParams(new FormData(statementForm));

            previewContainer.innerHTML = '';
            error.style.display = 'none';
            loading.style.display = 'block';

            previewButton.disabled = true;
            previewButton.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i> Loading...';

            try {

                const response = await fetch(
                    previewUrl + '?' + params.toString(),
                    {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'text/html'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error('Unable to load the statement preview.');
                }

                previewContainer.innerHTML = await response.text();

            } catch (err) {

                error.textContent = err.message;
                error.style.display = 'block';

            } finally {

                loading.style.display = 'none';

                previewButton.disabled = false;
                previewButton.innerHTML =
                    '<i class="fas fa-eye"></i> Preview Statement';

            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | RECORD DONOR COMMUNICATION
    |--------------------------------------------------------------------------
    */

    const communicationForm = document.getElementById('donorCommunicationForm');

    if (communicationForm) {

        const submitButton = document.getElementById('saveDonorCommunication');
        const errorBox = document.getElementById('communicationFormErrors');

        communicationForm.addEventListener('submit', async function (event) {

            event.preventDefault();

            errorBox.classList.add('d-none');
            errorBox.innerHTML = '';

            submitButton.disabled = true;
            submitButton.innerHTML =
                '<i class="fas fa-spinner fa-spin me-1"></i> Saving...';

            try {

                const response = await fetch(communicationForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new FormData(communicationForm)
                });

                const result = await response.json();

                if (!response.ok) {

                    if (response.status === 422 && result.errors) {

                        const messages = Object.values(result.errors).flat();

                        errorBox.innerHTML = messages
                            .map(message => `<div>${message}</div>`)
                            .join('');

                    } else {

                        errorBox.textContent =
                            result.message || 'Unable to save communication.';

                    }

                    errorBox.classList.remove('d-none');

                    return;
                }

                if (result.success) {

                    const modalElement =
                        document.getElementById('recordCommunicationModal');

                    bootstrap.Modal
                        .getOrCreateInstance(modalElement)
                        .hide();

                    window.location.reload();

                }

            } catch (err) {

                errorBox.textContent =
                    'An unexpected error occurred. Please try again.';

                errorBox.classList.remove('d-none');

            } finally {

                submitButton.disabled = false;

                submitButton.innerHTML =
                    '<i class="fas fa-save me-1"></i> Save Communication';

            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | COMMUNICATION HISTORY AJAX
    |--------------------------------------------------------------------------
    */

    const historyButton = document.getElementById('loadCommunicationHistory');
    const historyBody = document.getElementById('communicationHistoryModalBody');

    if (historyButton && historyBody) {

        historyButton.addEventListener('click', function () {

            historyBody.innerHTML = `
                <div class="mpesa-info-body text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p class="mt-3 mb-0">Loading communication history...</p>
                </div>
            `;

            fetch(historyButton.dataset.url, {
                headers: {
                    'Accept': 'text/html',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {

                if (!response.ok) {
                    throw new Error('Unable to load communication history.');
                }

                return response.text();

            })
            .then(html => {

                historyBody.innerHTML = html;

            })
            .catch(err => {

                historyBody.innerHTML = `
                    <div class="alert alert-danger">
                        ${err.message}

                        <button type="button"
                                class="btn btn-sm btn-outline-danger ms-2"
                                onclick="document.getElementById('loadCommunicationHistory').click()">
                            Retry
                        </button>
                    </div>
                `;

            });

        });

    }


    /*
    |--------------------------------------------------------------------------
    | DONOR TASK HISTORY AJAX
    |--------------------------------------------------------------------------
    */

    const taskButton = document.getElementById('loadDonorTasks');
    const taskBody = document.getElementById('donorTaskHistoryBody');

    if (taskButton && taskBody) {

        taskButton.addEventListener('click', function () {

            taskBody.innerHTML = `
                <div class="mpesa-info-body text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p class="mt-3 mb-0">Loading tasks...</p>
                </div>
            `;

            fetch(taskButton.dataset.url, {
                headers: {
                    'Accept': 'text/html',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {

                if (!response.ok) {
                    throw new Error('Unable to load donor tasks.');
                }

                return response.text();

            })
            .then(html => {

                taskBody.innerHTML = html;

            })
            .catch(() => {

                taskBody.innerHTML = `
                    <div class="mpesa-reviewed-message">
                        <i class="fas fa-exclamation-circle"></i>
                        Unable to load donor tasks. Please try again.
                    </div>
                `;

            });

        });

    }


    /*
    |--------------------------------------------------------------------------
    | COLLAPSIBLE SECTION BUTTON LABELS
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(function (button) {

        const targetSelector = button.getAttribute('data-bs-target');

        if (!targetSelector) return;

        const target = document.querySelector(targetSelector);

        if (!target) return;

        target.addEventListener('show.bs.collapse', function () {

            button.setAttribute('aria-expanded', 'true');

            if (button.innerText.trim().toLowerCase().includes('view')) {
                button.innerHTML =
                    '<i class="fas fa-chevron-up me-1"></i> Hide';
            }

        });

        target.addEventListener('hide.bs.collapse', function () {

            button.setAttribute('aria-expanded', 'false');

            if (button.innerText.trim().toLowerCase().includes('hide')) {
                button.innerHTML =
                    '<i class="fas fa-chevron-down me-1"></i> View';
            }

        });

    });

});
</script>
@endpush