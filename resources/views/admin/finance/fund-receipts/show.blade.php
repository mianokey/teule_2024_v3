@extends('layouts.admin')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/stores.css') }}">
@endpush

@section('content')

<div class="store-requisition-page">

    {{-- ============================================================
    HEADER
    ============================================================ --}}
    <div class="requisition-page-header">

        <div class="requisition-header-content">

            <div class="requisition-header-icon">
                <i class="fas fa-receipt"></i>
            </div>

            <div>
                <div class="requisition-breadcrumb">
                    <a href="{{ route('admin.finance.fund-receipts.index') }}">
                        Fund Receipts
                    </a>
                    <i class="fas fa-chevron-right"></i>
                    <span>{{ $fundReceipt->receipt_number }}</span>
                </div>

                <h1 class="requisition-page-title">
                    {{ $fundReceipt->receipt_number }}
                </h1>

                <p class="requisition-page-subtitle">
                    Fund receipt details and cost centre allocation.
                </p>
            </div>

        </div>

        <div class="requisition-header-right">
            <div class="requisition-page-actions">

                <a href="{{ route('admin.finance.fund-receipts.edit', $fundReceipt) }}"
                   class="requisition-add-button">
                    <i class="fas fa-edit"></i>
                    Edit
                </a>

                <button type="button"
                        onclick="window.print()"
                        class="requisition-add-button">
                    <i class="fas fa-print"></i>
                    Print
                </button>

                <a href="{{ route('admin.finance.fund-receipts.index') }}"
                   class="requisition-cancel-button">
                    <i class="fas fa-arrow-left"></i>
                    Back
                </a>

            </div>
        </div>

    </div>


    {{-- ============================================================
    FLASH MESSAGES
    ============================================================ --}}
    <x-message></x-message>


    {{-- ============================================================
    RECEIPT STATUS
    ============================================================ --}}
    <div class="requisition-state-panel">

        <div class="requisition-state-main">

            <div class="requisition-state-icon">
                <i class="fas fa-check-circle"></i>
            </div>

            <div class="requisition-state-text">

                <strong>
                    Fund Receipt Recorded
                </strong>

                <span>
                    Receipt Number: {{ $fundReceipt->receipt_number }}
                </span>

            </div>

        </div>

        <div class="requisition-state-actions">

            <span class="stores-badge">
                Recorded
            </span>

        </div>

    </div>


    {{-- ============================================================
    RECEIPT DETAILS
    ============================================================ --}}
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <span class="requisition-section-icon">
                    <i class="fas fa-file-invoice-dollar"></i>
                </span>

                <div>
                    <h5>Receipt Details</h5>
                    <p>Receipt identification and payment information.</p>
                </div>

            </div>

        </div>


        <div class="row">

            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Receipt Number
                    </div>

                    <div class="requisition-detail-value fw-semibold">
                        {{ $fundReceipt->receipt_number }}
                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Date Received
                    </div>

                    <div class="requisition-detail-value fw-semibold">
                        {{ \Carbon\Carbon::parse($fundReceipt->received_date)->format('d M Y') }}
                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Amount Received
                    </div>

                    <div class="requisition-detail-value fw-semibold text-success">
                        KSh {{ number_format((float) $fundReceipt->amount, 2) }}
                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Source of Funds
                    </div>

                    <div class="requisition-detail-value">
                        {{ $fundReceipt->source ?: '—' }}
                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Payment Reference
                    </div>

                    <div class="requisition-detail-value">
                        {{ $fundReceipt->payment_reference ?: '—' }}
                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Recorded By
                    </div>

                    <div class="requisition-detail-value">
                        {{ $fundReceipt->creator->name ?? '—' }}
                    </div>
                </div>
            </div>


            <div class="col-md-12">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Description / Notes
                    </div>

                    <div class="requisition-detail-value">
                        {!! nl2br(e($fundReceipt->description ?: '—')) !!}
                    </div>
                </div>
            </div>

        </div>

    </div>


    {{-- ============================================================
    COST CENTRE ALLOCATION
    ============================================================ --}}
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <span class="requisition-section-icon">
                    <i class="fas fa-sitemap"></i>
                </span>

                <div>
                    <h5>Cost Centre Allocation</h5>
                    <p>The department and cost centre receiving these funds.</p>
                </div>

            </div>

        </div>


        <div class="row">

            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Department
                    </div>

                    <div class="requisition-detail-value fw-semibold">
                        {{ $fundReceipt->costCentre->department->name ?? '—' }}
                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Cost Centre
                    </div>

                    <div class="requisition-detail-value fw-semibold">
                        {{ $fundReceipt->costCentre->name ?? '—' }}
                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Cost Centre Code
                    </div>

                    <div class="requisition-detail-value">
                        {{ $fundReceipt->costCentre->code ?? '—' }}
                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Finance Period
                    </div>

                    <div class="requisition-detail-value fw-semibold">
                        {{ $fundReceipt->period->name ?? '—' }}
                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Period Start Date
                    </div>

                    <div class="requisition-detail-value">
                        {{ $fundReceipt->period && $fundReceipt->period->starts_on
                            ? \Carbon\Carbon::parse($fundReceipt->period->starts_on)->format('d M Y')
                            : '—' }}
                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Period End Date
                    </div>

                    <div class="requisition-detail-value">
                        {{ $fundReceipt->period && $fundReceipt->period->ends_on
                            ? \Carbon\Carbon::parse($fundReceipt->period->ends_on)->format('d M Y')
                            : '—' }}
                    </div>
                </div>
            </div>

        </div>

    </div>


    {{-- ============================================================
    RECEIPT SUMMARY
    ============================================================ --}}
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <span class="requisition-section-icon">
                    <i class="fas fa-calculator"></i>
                </span>

                <div>
                    <h5>Receipt Summary</h5>
                    <p>Summary of the funds recorded under this receipt.</p>
                </div>

            </div>

        </div>


        <div class="requisition-summary-strip">

            <div class="requisition-summary-item">
                <div class="requisition-summary-label">
                    Amount Received
                </div>

                <div class="requisition-summary-value">
                    KSh {{ number_format((float) $fundReceipt->amount, 2) }}
                </div>
            </div>


            <div class="requisition-summary-item">
                <div class="requisition-summary-label">
                    Finance Period
                </div>

                <div class="requisition-summary-value">
                    {{ $fundReceipt->period->name ?? '—' }}
                </div>
            </div>


            <div class="requisition-summary-item">
                <div class="requisition-summary-label">
                    Cost Centre
                </div>

                <div class="requisition-summary-value">
                    {{ $fundReceipt->costCentre->code ?? '—' }}
                </div>
            </div>


            <div class="requisition-summary-item">
                <div class="requisition-summary-label">
                    Receipt Date
                </div>

                <div class="requisition-summary-value">
                    {{ \Carbon\Carbon::parse($fundReceipt->received_date)->format('d M Y') }}
                </div>
            </div>

        </div>

    </div>


    {{-- ============================================================
    RECORD INFORMATION
    ============================================================ --}}
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <span class="requisition-section-icon">
                    <i class="fas fa-history"></i>
                </span>

                <div>
                    <h5>Record Information</h5>
                    <p>Information about when this receipt was recorded and updated.</p>
                </div>

            </div>

        </div>


        <div class="row">

            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Created By
                    </div>

                    <div class="requisition-detail-value">
                        {{ $fundReceipt->creator->name ?? 'System' }}
                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Date Created
                    </div>

                    <div class="requisition-detail-value">
                        {{ optional($fundReceipt->created_at)->format('d M Y, h:i A') ?? '—' }}
                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Last Updated
                    </div>

                    <div class="requisition-detail-value">
                        {{ optional($fundReceipt->updated_at)->format('d M Y, h:i A') ?? '—' }}
                    </div>
                </div>
            </div>

        </div>

    </div>


    {{-- ============================================================
    PRINT RECEIPT
    ============================================================ --}}
    <div class="requisition-bottom-actions">

        <div class="requisition-bottom-actions-left">

            <span class="text-muted small">
                This is a system-generated fund receipt record.
            </span>

        </div>

        <div class="requisition-bottom-actions-right">

            <button type="button"
                    onclick="window.print()"
                    class="requisition-add-button">

                <i class="fas fa-print"></i>
                Print Receipt

            </button>

        </div>

    </div>


</div>

@endsection