@extends('layouts.admin')

@push('styles')

<link rel="stylesheet" href="{{ asset('assets/css/stores.css') }}">

@endpush

@section('content')

<div class="store-requisition-page">

    {{-- =========================================================
    PAGE HEADER
    ========================================================= --}}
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

                <h1 class="requisition-page-title">
                    M-Pesa Transactions
                </h1>

                <p class="requisition-page-subtitle">
                    View, search and manage incoming M-Pesa transactions.
                </p>

            </div>

        </div>

    </div>


    {{-- =========================================================
    MESSAGES
    ========================================================= --}}
    <x-message></x-message>


    {{-- =========================================================
    ADVANCED M-PESA TRANSACTION FILTERS
    ========================================================= --}}
    <div class="requisition-section donation-filters-section">

        <details class="donation-filters-details"
            {{ request()->hasAny([
                'search',
                'date_from',
                'date_to',
                'donor_id',
                'classification',
                'status',
                'amount_min',
                'amount_max',
                'donor_status'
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

                            {{-- General search --}}
                            <div class="row mb-3">

                                <div class="col-md-2">
                                    <label class="requisition-field-label">Search</label>
                                    <input
                                        type="text"
                                        name="search"
                                        value="{{ request('search') }}"
                                        class="requisition-input"
                                        placeholder="Transaction ID, bill reference, donor..."
                                    >
                                </div>

                                <div class="col-md-2">
                                    <label class="requisition-field-label">Date From</label>
                                    <input
                                        type="date"
                                        name="date_from"
                                        value="{{ request('date_from') }}"
                                        class="requisition-input"
                                    >
                                </div>

                                <div class="col-md-2">
                                    <label class="requisition-field-label">Date To</label>
                                    <input
                                        type="date"
                                        name="date_to"
                                        value="{{ request('date_to') }}"
                                        class="requisition-input"
                                    >
                                </div>

                                <div class="col-md-2">
                                    <label class="requisition-field-label">Donor</label>
                                    <select name="donor_id" class="requisition-input">

                                        <option value="">All Donors</option>

                                        @foreach($donors as $donor)
                                            <option
                                                value="{{ $donor->id }}"
                                                @selected((string) request('donor_id') === (string) $donor->id)
                                            >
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

                                            <option
                                                value="{{ $value }}"
                                                @selected(request('classification') === $value)
                                            >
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


                            {{-- Amount and donor assignment --}}
                            <div class="row mb-3">

                                <div class="col-md-2">
                                    <label class="requisition-field-label">Minimum Amount</label>
                                    <input
                                        type="number"
                                        name="amount_min"
                                        min="0"
                                        step="0.01"
                                        value="{{ request('amount_min') }}"
                                        class="requisition-input"
                                        placeholder="0.00"
                                    >
                                </div>

                                <div class="col-md-2">
                                    <label class="requisition-field-label">Maximum Amount</label>
                                    <input
                                        type="number"
                                        name="amount_max"
                                        min="0"
                                        step="0.01"
                                        value="{{ request('amount_max') }}"
                                        class="requisition-input"
                                        placeholder="No limit"
                                    >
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


                            {{-- Actions --}}
                            <div class="d-flex flex-wrap justify-content-end" style="gap: 10px;">

                                <button type="submit" class="requisition-save-button">
                                    <i class="fa fa-search"></i>
                                    Apply Filters
                                </button>

                                <a
                                    href="{{ route('admin.mpesa-transactions.index') }}"
                                    class="requisition-cancel-button"
                                    style="display:inline-flex;align-items:center;justify-content:center;gap:6px;"
                                >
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


    {{-- =========================================================
    M-PESA TRANSACTION LIST
    ========================================================= --}}
    <div class="requisition-section">


        {{-- TRANSACTION RECORDS HEADER --}}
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


        {{-- =====================================================
        TABLE
        ===================================================== --}}
        <div class="requisition-list-table-wrapper">

            <table class="requisition-list-table">

                <thead>

                    <tr>

                        <th style="min-width:160px;">
                            Transaction ID
                        </th>

                        <th style="min-width:130px;">
                            Date Received
                        </th>

                        <th style="min-width:180px;">
                            Donor
                        </th>

                        <th style="min-width:140px;">
                            Bill Reference
                        </th>

                        <th style="min-width:130px;">
                            Amount
                        </th>

                        <th style="min-width:130px;">
                            Classification
                        </th>

                        <th style="min-width:140px;">
                            Status
                        </th>

                        <th style="min-width:150px;">
                            Reviewed By
                        </th>

                        <th style="width:100px;">
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($transactions as $transaction)

                    <tr>

                        {{-- TRANSACTION ID --}}
                        <td>

                            <div class="requisition-list-number">

                                <a href="{{ route(
                                    'admin.mpesa-transactions.show',
                                    $transaction
                                ) }}">
                                    {{ $transaction->transaction_id }}
                                </a>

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
                        <td>

                            @if($transaction->donor)

                                <div class="requisition-list-number">

                                    <a href="{{ route(
                                        'admin.donors.show',
                                        $transaction->donor
                                    ) }}">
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
                        <td>

                            <span class="requisition-list-status

                                @if($transaction->classification === 'donation')
                                    requisition-list-status-approved
                                @elseif($transaction->classification === 'payment')
                                    requisition-list-status-pending
                                @elseif($transaction->classification === 'refund')
                                    requisition-list-status-rejected
                                @else
                                    requisition-list-status-draft
                                @endif
                            ">

                                <span class="requisition-list-status-dot"></span>

                                {{ ucfirst(str_replace('_', ' ', $transaction->classification ?? 'Unclassified')) }}

                            </span>

                        </td>


                        {{-- TRANSACTION STATUS --}}
                        <td>

                            <span class="requisition-list-status

                                @if($transaction->status === 'confirmed')
                                    requisition-list-status-approved
                                @elseif($transaction->status === 'pending_review')
                                    requisition-list-status-pending
                                @elseif($transaction->status === 'rejected')
                                    requisition-list-status-rejected
                                @else
                                    requisition-list-status-draft
                                @endif
                            ">

                                <span class="requisition-list-status-dot"></span>

                                {{ ucfirst(str_replace('_', ' ', $transaction->status ?? 'Unknown')) }}

                            </span>

                        </td>


                        {{-- REVIEWED BY --}}
                        <td>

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

                                <a
                                    href="{{ route(
                                        'admin.mpesa-transactions.show',
                                        $transaction
                                    ) }}"
                                    class="requisition-list-action primary"
                                    title="View transaction"
                                >
                                    <i class="fa fa-eye"></i>
                                </a>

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
                                    'search',
                                    'date_from',
                                    'date_to',
                                    'donor_id',
                                    'classification',
                                    'status',
                                    'amount_min',
                                    'amount_max',
                                    'donor_status'
                                ]))

                                    <h5>
                                        No transactions found
                                    </h5>

                                    <p>
                                        No M-Pesa transactions match the selected filters.
                                    </p>

                                    <a
                                        href="{{ route('admin.mpesa-transactions.index') }}"
                                        class="requisition-add-button"
                                    >
                                        <i class="fa fa-times"></i>
                                        Clear Filters
                                    </a>

                                @else

                                    <h5>
                                        No transactions found
                                    </h5>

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


        {{-- =====================================================
        SCROLL INDICATOR
        ===================================================== --}}
        @if($transactions->count() > 8)

            <div class="requisition-scroll-hint">

                <i class="fa fa-arrows-alt-v"></i>

                Scroll to view more transactions

            </div>

        @endif


        {{-- =====================================================
        PAGINATION
        ===================================================== --}}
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

@endsection