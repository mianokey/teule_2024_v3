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
                <i class="fa fa-hand-holding-usd"></i>
            </div>

            <div>
                <div class="requisition-breadcrumb">
                    <span>Finance</span>
                    <span>/</span>
                    <span>Fund Receipts</span>
                </div>

                <h1 class="requisition-page-title">
                    Fund Receipts
                </h1>

                <p class="requisition-page-subtitle">
                    Record and track funds received for individual cost centres.
                </p>
            </div>

        </div>

        <div class="requisition-header-right">
            <a href="{{ route('admin.finance.fund-receipts.create') }}"
               class="requisition-add-button">
                <i class="fa fa-plus"></i>
                Record Fund Receipt
            </a>
        </div>

    </div>


    {{-- =========================================================
         MESSAGES
    ========================================================= --}}
    <x-message></x-message>



    {{-- =========================================================
         ADVANCED RECEIPT FILTERS
    ========================================================= --}}
    <div class="requisition-section donation-filters-section">

        <details class="donation-filters-details"
            {{ request()->hasAny(['search', 'finance_period_id', 'cost_centre_id']) ? 'open' : '' }}>

            <summary class="requisition-section-header donation-filters-summary">

                <div class="requisition-section-heading">

                    <div class="requisition-section-icon">
                        <i class="fa fa-filter"></i>
                    </div>

                    <div>
                        <h5>Search & Filter Fund Receipts</h5>
                        <p>Click to expand or collapse the receipt filters.</p>
                    </div>

                </div>

                <i class="fa fa-chevron-down donation-filters-chevron"></i>

            </summary>

            <div class="requisition-details-body donation-filters-body">

                <div class="requisition-section">

                    <div class="requisition-details-body">

                        <form method="GET"
                              action="{{ route('admin.finance.fund-receipts.index') }}">

                            <div class="row mb-3">

                                <div class="col-md-4">

                                    <label class="requisition-field-label">
                                        Search Receipt
                                    </label>

                                    <input
                                        type="text"
                                        name="search"
                                        value="{{ request('search') }}"
                                        class="requisition-input"
                                        placeholder="Receipt number or payment reference..."
                                    >

                                </div>

                                <div class="col-md-4">

                                    <label class="requisition-field-label">
                                        Finance Period
                                    </label>

                                    <select name="finance_period_id" class="requisition-input">

                                        <option value="">All Finance Periods</option>

                                        @foreach($periods as $period)
                                            <option
                                                value="{{ $period->id }}"
                                                @selected((string) request('finance_period_id') === (string) $period->id)
                                            >
                                                {{ $period->name }}
                                            </option>
                                        @endforeach

                                    </select>

                                </div>

                                <div class="col-md-4">

                                    <label class="requisition-field-label">
                                        Cost Centre
                                    </label>

                                    <select name="cost_centre_id" class="requisition-input">

                                        <option value="">All Cost Centres</option>

                                        @foreach($costCentres as $costCentre)
                                            <option
                                                value="{{ $costCentre->id }}"
                                                @selected((string) request('cost_centre_id') === (string) $costCentre->id)
                                            >
                                                {{ $costCentre->name }}
                                                ({{ $costCentre->code }})
                                            </option>
                                        @endforeach

                                    </select>

                                </div>

                            </div>

                            {{-- ACTIONS --}}
                            <div class="d-flex flex-wrap justify-content-end"
                                 style="gap: 10px;">

                                <button type="submit" class="requisition-save-button">
                                    <i class="fa fa-search"></i>
                                    Apply Filters
                                </button>

                                <a
                                    href="{{ route('admin.finance.fund-receipts.index') }}"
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
         FUND RECEIPT LIST
    ========================================================= --}}
    <div class="requisition-section">

        {{-- RECEIPT RECORDS HEADER --}}
        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <div class="requisition-section-icon">
                    <i class="fa fa-table"></i>
                </div>

                <div>
                    <h5>Recorded Fund Receipts</h5>

                    <p>
                        {{ number_format($receipts->total()) }}
                        {{ $receipts->total() === 1 ? 'record' : 'records' }}

                        <span class="mx-1">·</span>

                        Generated {{ now()->format('d M Y, H:i') }}
                    </p>
                </div>

            </div>

        </div>


        {{-- =====================================================
             TABLE
        ====================================================== --}}
        <div class="requisition-list-table-wrapper">

            <table class="requisition-list-table">

                <thead>

                    <tr>

                        <th style="min-width:140px;">
                            Receipt
                        </th>

                        <th style="min-width:180px;">
                            Finance Period
                        </th>

                        <th style="min-width:180px;">
                            Cost Centre
                        </th>

                        <th style="min-width:120px;">
                            Received Date
                        </th>

                        <th style="min-width:150px;">
                            Amount Received
                        </th>

                        <th style="min-width:180px;">
                            Source / Reference
                        </th>

                        <th style="min-width:150px;">
                            Recorded By
                        </th>

                        <th style="width:110px;">
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($receipts as $receipt)

                        <tr>

                            {{-- RECEIPT NUMBER --}}
                            <td>

                                <div class="requisition-list-number">

                                    <a href="{{ route(
                                        'admin.finance.fund-receipts.show',
                                        $receipt
                                    ) }}">
                                        {{ $receipt->receipt_number }}
                                    </a>

                                </div>

                                <div class="requisition-list-meta">
                                    {{ $receipt->description ?: 'No description provided' }}
                                </div>

                            </td>


                            {{-- FINANCE PERIOD --}}
                            <td>

                                <span class="requisition-list-department">
                                    {{ $receipt->period->name ?? 'N/A' }}
                                </span>

                            </td>


                            {{-- COST CENTRE --}}
                            <td>

                                <div class="requisition-list-number">
                                    {{ $receipt->costCentre->name ?? 'N/A' }}
                                </div>

                                <div class="requisition-list-meta">
                                    {{ $receipt->costCentre->department->name ?? 'No department' }}
                                </div>

                            </td>


                            {{-- RECEIVED DATE --}}
                            <td>

                                <span class="requisition-list-date">
                                    {{ $receipt->received_date
                                        ? \Carbon\Carbon::parse($receipt->received_date)->format('d M Y')
                                        : 'N/A' }}
                                </span>

                            </td>


                            {{-- AMOUNT --}}
                            <td>

                                <strong>
                                    KSh {{ number_format((float) $receipt->amount, 2) }}
                                </strong>

                            </td>


                            {{-- SOURCE / REFERENCE --}}
                            <td>

                                <div class="requisition-list-department">
                                    {{ $receipt->source ? ucfirst($receipt->source) : 'N/A' }}
                                </div>

                                <div class="requisition-list-meta">
                                    {{ $receipt->payment_reference ?: 'No reference' }}
                                </div>

                            </td>


                            {{-- RECORDED BY --}}
                            <td>

                                <span class="requisition-list-department">
                                    {{ $receipt->creator->name ?? 'System' }}
                                </span>

                            </td>


                            {{-- ACTIONS --}}
                            <td>

                                <div class="requisition-list-actions">

                                    <a
                                        href="{{ route(
                                            'admin.finance.fund-receipts.show',
                                            $receipt
                                        ) }}"
                                        class="requisition-list-action primary"
                                        title="View fund receipt"
                                    >
                                        <i class="fa fa-eye"></i>
                                    </a>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8">

                                <div class="requisition-table-empty">

                                    <div class="requisition-empty-icon">
                                        <i class="fa fa-receipt"></i>
                                    </div>

                                    @if(request('search'))

                                        <h5>
                                            No fund receipts found
                                        </h5>

                                        <p>
                                            No receipt records match
                                            "{{ request('search') }}".
                                        </p>

                                        <a
                                            href="{{ route('admin.finance.fund-receipts.index') }}"
                                            class="requisition-add-button"
                                        >
                                            <i class="fa fa-times"></i>
                                            Clear Search
                                        </a>

                                    @else

                                        <h5>
                                            No Fund Receipts Found
                                        </h5>

                                        <p>
                                            No receipts match your current filters.
                                            Record a new fund receipt to get started.
                                        </p>

                                        <a
                                            href="{{ route('admin.finance.fund-receipts.create') }}"
                                            class="requisition-add-button"
                                        >
                                            <i class="fa fa-plus"></i>
                                            Record Fund Receipt
                                        </a>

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
        ====================================================== --}}
        @if($receipts->count() > 8)

            <div class="requisition-scroll-hint">

                <i class="fa fa-arrows-alt-v"></i>

                Scroll to view more fund receipts

            </div>

        @endif


        {{-- =====================================================
             PAGINATION
        ====================================================== --}}
        @if($receipts->total() > 0)

            <div class="stores-pagination-section">

                <div class="stores-pagination-info">

                    <div class="stores-pagination-info-icon">
                        <i class="fa fa-layer-group"></i>
                    </div>

                    <div class="stores-pagination-info-text">

                        <span class="stores-pagination-info-label">
                            Showing fund receipts
                        </span>

                        <strong>
                            {{ $receipts->firstItem() ?? 0 }}
                            –
                            {{ $receipts->lastItem() ?? 0 }}
                        </strong>

                        <span class="stores-pagination-info-total">
                            of {{ number_format($receipts->total()) }} total
                        </span>

                    </div>

                </div>

                @if($receipts->hasPages())

                    <div class="stores-pagination-controls">
                        {{ $receipts->onEachSide(2)->withQueryString()->links('pagination::bootstrap-5') }}
                    </div>

                @endif

            </div>

        @endif

    </div>

</div>

@endsection