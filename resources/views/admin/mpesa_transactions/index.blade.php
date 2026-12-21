@extends('layouts.admin')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/stores.css') }}">


@endpush

@section('content')

<div class="store-requisition-page">

    {{-- PAGE HEADER --}}
    <div class="requisition-page-header">
        <div class="requisition-header-content">

            <div class="requisition-header-icon">
                <i class="fa fa-mobile-alt"></i>
            </div>

            <div>
                <div class="requisition-breadcrumb">
                    <span>M-Pesa</span>
                    <span>/</span>
                    <span>Transaction Records</span>
                </div>

                <h1 class="requisition-page-title">M-Pesa Transactions</h1>

                <p class="requisition-page-subtitle">
                    View, search and manage incoming M-Pesa transactions.
                </p>
            </div>

        </div>
    </div>

    <x-message></x-message>

    {{-- ADVANCED FILTERS --}}
    <div class="requisition-section donation-filters-section">

        <details class="donation-filters-details"
            {{ request()->hasAny([
                'search', 'date_from', 'date_to', 'donor_id',
                'classification', 'status', 'amount_min',
                'amount_max', 'donor_status'
            ]) ? 'open' : '' }}>

            <summary class="requisition-section-header donation-filters-summary">

                <div class="requisition-section-heading">
                    <div class="requisition-section-icon">
                        <i class="fa fa-filter"></i>
                    </div>

                    <div>
                        <h5>Search & Filter M-Pesa Transactions</h5>
                        <p>Click to expand or collapse the transaction filters.</p>
                    </div>
                </div>

                <i class="fa fa-chevron-down donation-filters-chevron"></i>
            </summary>

            <div class="requisition-details-body donation-filters-body">
                <div class="requisition-section">
                    <div class="requisition-details-body">

                        <form method="GET" action="{{ route('admin.mpesa-transactions.index') }}">

                            <div class="row mb-3">

                                <div class="col-md-2">
                                    <label class="requisition-field-label">Search</label>
                                    <input type="text" name="search"
                                        value="{{ request('search') }}"
                                        class="requisition-input"
                                        placeholder="Transaction ID, bill reference, donor...">
                                </div>

                                <div class="col-md-2">
                                    <label class="requisition-field-label">Date From</label>
                                    <input type="date" name="date_from"
                                        value="{{ request('date_from') }}"
                                        class="requisition-input">
                                </div>

                                <div class="col-md-2">
                                    <label class="requisition-field-label">Date To</label>
                                    <input type="date" name="date_to"
                                        value="{{ request('date_to') }}"
                                        class="requisition-input">
                                </div>

                                <div class="col-md-2">
                                    <label class="requisition-field-label">Donor</label>
                                    <select name="donor_id" class="requisition-input">
                                        <option value="">All Donors</option>

                                        @foreach($donors as $donor)
                                            <option value="{{ $donor->id }}"
                                                @selected((string) request('donor_id') === (string) $donor->id)>
                                                {{ $donor->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label class="requisition-field-label">Classification</label>
                                    <select name="classification" class="requisition-input">
                                        <option value="">All Classifications</option>

                                        @foreach([
                                            'donation' => 'Donation',
                                            'payment' => 'Payment',
                                            'refund' => 'Refund',
                                            'other' => 'Other',
                                            'unclassified' => 'Unclassified',
                                        ] as $value => $label)
                                            <option value="{{ $value }}"
                                                @selected(request('classification') === $value)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label class="requisition-field-label">Transaction Status</label>
                                    <select name="status" class="requisition-input">
                                        <option value="">All Statuses</option>
                                        <option value="pending_review" @selected(request('status') === 'pending_review')>
                                            Pending Review
                                        </option>
                                        <option value="confirmed" @selected(request('status') === 'confirmed')>
                                            Confirmed
                                        </option>
                                        <option value="rejected" @selected(request('status') === 'rejected')>
                                            Rejected
                                        </option>
                                    </select>
                                </div>

                            </div>

                            <div class="row mb-3">

                                <div class="col-md-2">
                                    <label class="requisition-field-label">Minimum Amount</label>
                                    <input type="number" name="amount_min"
                                        min="0" step="0.01"
                                        value="{{ request('amount_min') }}"
                                        class="requisition-input"
                                        placeholder="0.00">
                                </div>

                                <div class="col-md-2">
                                    <label class="requisition-field-label">Maximum Amount</label>
                                    <input type="number" name="amount_max"
                                        min="0" step="0.01"
                                        value="{{ request('amount_max') }}"
                                        class="requisition-input"
                                        placeholder="No limit">
                                </div>

                                <div class="col-md-2">
                                    <label class="requisition-field-label">Donor Assignment</label>
                                    <select name="donor_status" class="requisition-input">
                                        <option value="">All Transactions</option>
                                        <option value="assigned" @selected(request('donor_status') === 'assigned')>
                                            Donor Assigned
                                        </option>
                                        <option value="unassigned" @selected(request('donor_status') === 'unassigned')>
                                            No Donor Assigned
                                        </option>
                                    </select>
                                </div>

                            </div>

                            <div class="d-flex flex-wrap justify-content-end" style="gap:10px;">

                                <button type="submit" class="requisition-save-button">
                                    <i class="fa fa-search"></i>
                                    Apply Filters
                                </button>

                                <a href="{{ route('admin.mpesa-transactions.index') }}"
                                    class="requisition-cancel-button"
                                    style="display:inline-flex;align-items:center;justify-content:center;gap:6px;">
                                    <i class="fa fa-times"></i>
                                    Clear Filters
                                </a>

                            </div>

                        </form>

                    </div>
                </div>
            </div>

        </details>
    </div>

    {{-- TRANSACTION LIST --}}
    <div class="requisition-section">

        <div class="requisition-section-header">
            <div class="requisition-section-heading">

                <div class="requisition-section-icon">
                    <i class="fa fa-table"></i>
                </div>

                <div>
                    <h5>M-Pesa Transaction Records</h5>
                    <p>
                        {{ number_format($transactions->total()) }}
                        {{ $transactions->total() === 1 ? 'record' : 'records' }}
                        <span class="mx-1">·</span>
                        Generated {{ now()->format('d M Y, H:i') }}
                    </p>
                </div>

            </div>
        </div>

        {{-- TABLE --}}
        <div class="requisition-list-table-wrapper">

            <table class="requisition-list-table">

                <thead>
                    <tr>
                        <th style="min-width:160px;">Transaction ID</th>
                        <th style="min-width:130px;">Date Received</th>
                        <th style="min-width:180px;">Donor</th>
                        <th style="min-width:140px;">Bill Reference</th>
                        <th style="min-width:130px;">Amount</th>
                        <th style="min-width:130px;">Classification</th>
                        <th style="min-width:140px;">Status</th>
                        <th style="min-width:150px;">Reviewed By</th>
                        <th style="width:100px;">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($transactions as $transaction)

                    <tr data-transaction-row="{{ $transaction->id }}">

                        {{-- TRANSACTION ID --}}
                        <td>
                            <div class="requisition-list-number">
                                <button type="button"
                                    class="btn btn-link p-0 text-decoration-none"
                                    data-transaction-modal
                                    data-detail-url="{{ route('admin.mpesa-transactions.show', $transaction) }}">
                                    {{ $transaction->transaction_id }}
                                </button>
                            </div>
                        </td>

                        {{-- DATE RECEIVED --}}
                        <td>
                            <span class="requisition-list-date">
                                {{ $transaction->received_at
                                    ? \Illuminate\Support\Carbon::parse($transaction->received_at)->format('d M Y, H:i')
                                    : '—' }}
                            </span>
                        </td>

                        {{-- DONOR --}}
                        <td data-cell="donor">

                            @if($transaction->donor)
                                <div class="requisition-list-number">
                                    <a href="{{ route('admin.donors.show', $transaction->donor) }}">
                                        {{ $transaction->donor->name }}
                                    </a>
                                </div>
                            @else
                                <span class="requisition-list-department">
                                    Unassigned
                                </span>
                            @endif

                        </td>

                        {{-- BILL REFERENCE --}}
                        <td>
                            <span class="requisition-list-purpose">
                                {{ $transaction->bill_ref_number ?: '—' }}
                            </span>
                        </td>

                        {{-- AMOUNT --}}
                        <td>
                            <strong>
                                KES {{ number_format((float) $transaction->amount, 2) }}
                            </strong>
                        </td>

                        {{-- CLASSIFICATION --}}
                        <td data-cell="classification">
                            <span class="requisition-list-status
                                @if($transaction->classification === 'donation')
                                    requisition-list-status-approved
                                @elseif($transaction->classification === 'payment')
                                    requisition-list-status-pending
                                @elseif($transaction->classification === 'refund')
                                    requisition-list-status-rejected
                                @else
                                    requisition-list-status-draft
                                @endif">

                                <span class="requisition-list-status-dot"></span>

                                {{ ucfirst(str_replace('_', ' ', $transaction->classification ?? 'Unclassified')) }}
                            </span>
                        </td>

                        {{-- STATUS --}}
                        <td data-cell="status">
                            <span class="requisition-list-status
                                @if($transaction->status === 'confirmed')
                                    requisition-list-status-approved
                                @elseif($transaction->status === 'pending_review')
                                    requisition-list-status-pending
                                @elseif($transaction->status === 'rejected')
                                    requisition-list-status-rejected
                                @else
                                    requisition-list-status-draft
                                @endif">

                                <span class="requisition-list-status-dot"></span>

                                {{ ucfirst(str_replace('_', ' ', $transaction->status ?? 'Unknown')) }}
                            </span>
                        </td>

                        {{-- REVIEWED BY --}}
                        <td data-cell="reviewed-by">

                            @if($transaction->reviewedBy)
                                <span class="requisition-list-department">
                                    {{ $transaction->reviewedBy->name }}
                                </span>
                            @else
                                <span class="requisition-list-meta">
                                    Not reviewed
                                </span>
                            @endif

                        </td>

                        {{-- ACTIONS --}}
                        <td>
                            <div class="requisition-list-actions">

                                <button type="button"
                                    class="requisition-list-action primary"
                                    title="View transaction"
                                    data-transaction-modal
                                    data-detail-url="{{ route('admin.mpesa-transactions.show', $transaction) }}">
                                    <i class="fa fa-eye"></i>
                                </button>

                            </div>
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="9">

                            <div class="requisition-table-empty">

                                <div class="requisition-empty-icon">
                                    <i class="fa fa-mobile-alt"></i>
                                </div>

                                @if(request()->hasAny([
                                    'search', 'date_from', 'date_to', 'donor_id',
                                    'classification', 'status', 'amount_min',
                                    'amount_max', 'donor_status'
                                ]))

                                    <h5>No transactions found</h5>

                                    <p>
                                        No M-Pesa transactions match the selected filters.
                                    </p>

                                    <a href="{{ route('admin.mpesa-transactions.index') }}"
                                        class="requisition-add-button">
                                        <i class="fa fa-times"></i>
                                        Clear Filters
                                    </a>

                                @else

                                    <h5>No transactions found</h5>

                                    <p>
                                        There are currently no M-Pesa transaction records.
                                    </p>

                                @endif

                            </div>

                        </td>
                    </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        {{-- SCROLL INDICATOR --}}
        @if($transactions->count() > 8)
            <div class="requisition-scroll-hint">
                <i class="fa fa-arrows-alt-v"></i>
                Scroll to view more transactions
            </div>
        @endif

        {{-- PAGINATION --}}
        @if($transactions->total() > 0)

            <div class="stores-pagination-section">

                <div class="stores-pagination-info">

                    <div class="stores-pagination-info-icon">
                        <i class="fa fa-layer-group"></i>
                    </div>

                    <div class="stores-pagination-info-text">

                        <span class="stores-pagination-info-label">
                            Showing transactions
                        </span>

                        <strong>
                            {{ $transactions->firstItem() ?? 0 }}
                            –
                            {{ $transactions->lastItem() ?? 0 }}
                        </strong>

                        <span class="stores-pagination-info-total">
                            of {{ number_format($transactions->total()) }} total
                        </span>

                    </div>

                </div>

                @if($transactions->hasPages())
                    <div class="stores-pagination-controls">
                        {{ $transactions->onEachSide(2)->withQueryString()->links('pagination::bootstrap-5') }}
                    </div>
                @endif

            </div>

        @endif

    </div>
</div>


{{-- M-PESA TRANSACTION MODAL --}}
<div class="modal fade" id="mpesaTransactionModal" tabindex="-1"
    aria-labelledby="mpesaTransactionModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="mpesaTransactionModalLabel">
                    <i class="fa fa-mobile-alt me-2"></i>
                    M-Pesa Transaction Details
                </h5>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body" id="mpesaTransactionModalBody">

                <div class="mpesa-loading">
                    <i class="fa fa-spinner fa-spin"></i>
                    <p class="mt-3 mb-0">Loading transaction details...</p>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const modalElement = document.getElementById('mpesaTransactionModal');
    const modalBody = document.getElementById('mpesaTransactionModalBody');

    if (!modalElement || !modalBody) {
        console.error('M-Pesa modal elements were not found.');
        return;
    }

    if (typeof bootstrap === 'undefined') {
        console.error('Bootstrap JavaScript is not loaded.');
        return;
    }

    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

    let activeRow = null;
    let requestController = null;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function showLoading() {
        modalBody.innerHTML = `
            <div class="mpesa-loading">
                <i class="fa fa-spinner fa-spin"></i>
                <p class="mt-3 mb-0">Loading transaction details...</p>
            </div>
        `;
    }

    function showError(message) {
        modalBody.innerHTML = `
            <div class="alert alert-danger mb-0">
                <i class="fa fa-exclamation-circle me-2"></i>
                ${escapeHtml(message)}
            </div>
        `;
    }

    function showNotice(message, type = 'success') {
        const existing = modalBody.querySelector('.mpesa-ajax-alert');

        if (existing) existing.remove();

        const notice = document.createElement('div');
        notice.className = `alert alert-${type} mpesa-ajax-alert py-2 mb-3`;
        notice.textContent = message;

        modalBody.prepend(notice);
    }

    function statusLabel(status) {
        return (status || 'unknown')
            .replace(/_/g, ' ')
            .replace(/\b\w/g, letter => letter.toUpperCase());
    }

    /*
    |--------------------------------------------------------------------------
    | EXTRACT MODAL CONTENT
    |--------------------------------------------------------------------------
    | Supports:
    | 1. Direct modal partial response.
    | 2. Full HTML show page containing .mpesa-modal-content.
    */

    function extractModalContent(html) {

        const parser = new DOMParser();
        const documentResponse = parser.parseFromString(html, 'text/html');

        // Direct partial response.
        const directContent = documentResponse.querySelector('.mpesa-modal-content');

        if (directContent) {
            return directContent.outerHTML;
        }

        // Full show page response.
        const fullPageContent = documentResponse.querySelector(
            '#mpesaTransactionModalBody .mpesa-modal-content, ' +
            '.modal-body .mpesa-modal-content, ' +
            '.mpesa-modal-content'
        );

        if (fullPageContent) {
            return fullPageContent.outerHTML;
        }

        // Detect login or authentication page.
        const pageTitle = documentResponse.title || '';

        if (
            /login|sign in/i.test(pageTitle) ||
            documentResponse.querySelector('form[action*="login"]')
        ) {
            throw new Error(
                'Your session may have expired. Please refresh the page and log in again.'
            );
        }

        // Do not inject the entire admin layout into the modal.
        throw new Error(
            'The server returned a page without the M-Pesa modal content. Check the show() controller response.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LOAD TRANSACTION
    |--------------------------------------------------------------------------
    */

    async function loadTransaction(button) {

        const url = button.dataset.detailUrl;

        if (!url) {
            showError('Transaction details URL is missing.');
            modal.show();
            return;
        }

        if (requestController) {
            requestController.abort();
        }

        requestController = new AbortController();

        activeRow = button.closest('[data-transaction-row]');

        showLoading();
        modal.show();

        try {

            const response = await fetch(url, {
                method: 'GET',
                credentials: 'same-origin',
                cache: 'no-store',
                redirect: 'follow',
                signal: requestController.signal,
                headers: {
                    'Accept': 'text/html',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (response.redirected) {
                const redirectedUrl = new URL(response.url);

                if (/login|sign-in/i.test(redirectedUrl.pathname)) {
                    throw new Error(
                        'Your session has expired. Please log in again.'
                    );
                }
            }

            if (!response.ok) {
                throw new Error(
                    `Unable to load transaction details. Server returned ${response.status}.`
                );
            }

            const html = await response.text();

            if (!html.trim()) {
                throw new Error('The server returned an empty response.');
            }

            const modalContent = extractModalContent(html);

            modalBody.innerHTML = modalContent;

            // Make sure the modal starts at the top.
            modalBody.scrollTop = 0;

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            console.error('M-Pesa modal loading error:', error);

            showError(error.message || 'Unable to load transaction details.');

        } finally {
            requestController = null;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE TABLE AFTER REVIEW
    |--------------------------------------------------------------------------
    */

    function setTableBadge(cell, value, isStatus = false) {

        if (!cell) return;

        const badge = document.createElement('span');
        badge.className = 'requisition-list-status';

        if (isStatus) {

            if (value === 'confirmed') {
                badge.classList.add('requisition-list-status-approved');
            } else if (value === 'pending_review') {
                badge.classList.add('requisition-list-status-pending');
            } else if (value === 'rejected') {
                badge.classList.add('requisition-list-status-rejected');
            } else {
                badge.classList.add('requisition-list-status-draft');
            }

        } else {

            if (value === 'donation') {
                badge.classList.add('requisition-list-status-approved');
            } else if (value === 'payment') {
                badge.classList.add('requisition-list-status-pending');
            } else if (value === 'refund') {
                badge.classList.add('requisition-list-status-rejected');
            } else {
                badge.classList.add('requisition-list-status-draft');
            }
        }

        const dot = document.createElement('span');
        dot.className = 'requisition-list-status-dot';

        badge.appendChild(dot);

        badge.appendChild(
            document.createTextNode(
                statusLabel(value || (isStatus ? 'unknown' : 'unclassified'))
            )
        );

        cell.replaceChildren(badge);
    }

    function updateTransactionRow(result) {

        if (!activeRow) return;

        const donorCell = activeRow.querySelector('[data-cell="donor"]');
        const classificationCell = activeRow.querySelector('[data-cell="classification"]');
        const statusCell = activeRow.querySelector('[data-cell="status"]');
        const reviewedCell = activeRow.querySelector('[data-cell="reviewed-by"]');

        if (donorCell) {

            const donor = document.createElement('div');
            donor.className = 'requisition-list-number';
            donor.textContent = result.donor_name || 'Unassigned';

            donorCell.replaceChildren(donor);
        }

        setTableBadge(classificationCell, result.classification);
        setTableBadge(statusCell, result.status, true);

        if (reviewedCell) {

            const reviewer = document.createElement('span');
            reviewer.className = 'requisition-list-department';
            reviewer.textContent = result.reviewed_by || 'Not reviewed';

            reviewedCell.replaceChildren(reviewer);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE MODAL STATUS
    |--------------------------------------------------------------------------
    */

    function updateModalStatus(status) {

        const statusPill = modalBody.querySelector('.mpesa-status-pill');

        if (!statusPill) return;

        statusPill.className = `mpesa-status-pill ${status}`;

        statusPill.innerHTML = `
            <span></span>
            ${escapeHtml(statusLabel(status))}
        `;
    }

    function replaceReviewSection(message, icon = 'fa-check-circle') {

        const reviewSection = modalBody.querySelector('.mpesa-review-section');

        if (!reviewSection) return;

        const successMessage = document.createElement('div');

        successMessage.className = 'mpesa-reviewed-message';

        const iconElement = document.createElement('i');
        iconElement.className = `fa ${icon}`;

        successMessage.appendChild(iconElement);
        successMessage.appendChild(document.createTextNode(message));

        reviewSection.replaceWith(successMessage);
    }

    /*
    |--------------------------------------------------------------------------
    | OPEN TRANSACTION MODAL
    |--------------------------------------------------------------------------
    */

    document.addEventListener('click', function (event) {

        const button = event.target.closest('[data-transaction-modal]');

        if (!button) return;

        event.preventDefault();
        event.stopPropagation();

        loadTransaction(button);
    });

    /*
    |--------------------------------------------------------------------------
    | CONFIRM TRANSACTION
    |--------------------------------------------------------------------------
    */


modalBody.addEventListener('submit', async function (event) {

    const form = event.target.closest('.mpesa-review-form');

    if (!form) return;

    event.preventDefault();

    if (!confirm('Are you sure you want to confirm this M-Pesa transaction?')) {
        return;
    }

    const submitButton = form.querySelector('[type="submit"]');
    const rejectButton = form.querySelector('.mpesa-reject-button');

    if (!submitButton) return;

    const originalText = submitButton.innerHTML;

    submitButton.disabled = true;

    if (rejectButton) rejectButton.disabled = true;

    submitButton.innerHTML =
        '<i class="fa fa-spinner fa-spin"></i> Processing...';

    try {

        const response = await fetch(form.action, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new FormData(form)
        });

        const responseText = await response.text();

        let result;

        try {
            result = JSON.parse(responseText);
        } catch (parseError) {

            console.error('Invalid JSON response:', responseText);

            throw new Error(
                'The server returned an invalid response. Check the Laravel logs for details.'
            );
        }

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || 'Unable to confirm transaction.'
            );
        }

        updateTransactionRow(result);

        updateModalStatus(result.status);

        replaceReviewSection(
            result.message || 'Transaction confirmed successfully.'
        );

        showNotice(
            result.message || 'Transaction confirmed successfully.'
        );

    } catch (error) {

        console.error('M-Pesa confirmation error:', error);

        showNotice(error.message, 'danger');

        submitButton.disabled = false;

        if (rejectButton) rejectButton.disabled = false;

        submitButton.innerHTML = originalText;
    }
});



    /*
    |--------------------------------------------------------------------------
    | REJECT TRANSACTION
    |--------------------------------------------------------------------------
    */

    modalBody.addEventListener('click', async function (event) {

        const button = event.target.closest('.mpesa-reject-button');

        if (!button) return;

        event.preventDefault();

        if (!confirm('Are you sure you want to reject this M-Pesa transaction?')) {
            return;
        }

        const form = button.closest('.mpesa-review-form');

        if (!form) return;

        const confirmButton = form.querySelector('[type="submit"]');

        if (!confirmButton) return;

        const originalRejectText = button.innerHTML;
        const originalConfirmText = confirmButton.innerHTML;

        const token = form.querySelector('[name="_token"]')?.value;

        if (!token) {
            showNotice(
                'Security token is missing. Refresh the page and try again.',
                'danger'
            );
            return;
        }

        const rejectUrl = button.dataset.rejectUrl;

        if (!rejectUrl) {
            showNotice('Reject URL is missing.', 'danger');
            return;
        }

        button.disabled = true;
        confirmButton.disabled = true;

        button.innerHTML =
            '<i class="fa fa-spinner fa-spin"></i> Processing...';

        try {

            const response = await fetch(rejectUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': token
                },
                body: new URLSearchParams({
                    _token: token
                })
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || 'Unable to reject transaction.'
                );
            }

            updateTransactionRow(result);

            updateModalStatus(result.status);

            replaceReviewSection(
                result.message || 'Transaction rejected successfully.',
                'fa-info-circle'
            );

            showNotice(
                result.message || 'Transaction rejected successfully.'
            );

        } catch (error) {

            console.error('M-Pesa rejection error:', error);

            showNotice(error.message, 'danger');

            button.disabled = false;
            confirmButton.disabled = false;

            button.innerHTML = originalRejectText;
            confirmButton.innerHTML = originalConfirmText;
        }
    });

    /*
    |--------------------------------------------------------------------------
    | RESET MODAL WHEN CLOSED
    |--------------------------------------------------------------------------
    */

    modalElement.addEventListener('hidden.bs.modal', function () {

        if (requestController) {
            requestController.abort();
            requestController = null;
        }

        activeRow = null;

        modalBody.innerHTML = `
            <div class="mpesa-loading">
                <i class="fa fa-spinner fa-spin"></i>
                <p class="mt-3 mb-0">Loading transaction details...</p>
            </div>
        `;
    });

});
</script>
@endpush