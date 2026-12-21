@extends('layouts.admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/stores.css') }}">
@endpush

@section('content')

@php
    $customerName = trim(
        ($mpesaTransaction->first_name ?? '') . ' ' .
        ($mpesaTransaction->middle_name ?? '') . ' ' .
        ($mpesaTransaction->last_name ?? '')
    ) ?: 'Unknown';

    $statusLabel = match ($mpesaTransaction->status) {
        'confirmed' => 'Confirmed',
        'rejected' => 'Rejected',
        default => 'Pending Review',
    };

    $statusClass = match ($mpesaTransaction->status) {
        'confirmed' => 'success',
        'rejected' => 'danger',
        default => 'warning',
    };

    $classificationLabel = match ($mpesaTransaction->classification) {
        'donation' => 'Donation',
        'payment' => 'Payment',
        'refund' => 'Refund',
        'other' => 'Other',
        default => 'Unclassified',
    };
@endphp

<div class="store-requisition-page">

    {{-- HEADER --}}
    <div class="requisition-page-header">
        <div class="requisition-header-content">
            <div class="requisition-header-icon">
                <i class="fas fa-receipt"></i>
            </div>

            <div>
                <div class="requisition-breadcrumb">
                    <a href="{{ route('admin.mpesa-transactions.index') }}">
                        M-Pesa Transactions
                    </a>
                    <i class="fas fa-chevron-right"></i>
                    <span>Details</span>
                </div>

                <h1 class="requisition-page-title">Transaction Details</h1>
                <p class="requisition-page-subtitle">
                    Transaction reference: {{ $mpesaTransaction->transaction_id }}
                </p>
            </div>
        </div>

        <div class="requisition-header-right">
            <a href="{{ route('admin.mpesa-transactions.index') }}"
               class="requisition-cancel-button">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <x-message></x-message>

    {{-- TRANSACTION OVERVIEW --}}
    <div class="requisition-section mb-3">
        <div class="p-3 p-md-4">
            <div class="row align-items-center g-3">

                <div class="col-md-5">
                    <div class="text-muted small mb-1">Amount received</div>
                    <div class="h2 fw-bold mb-0">
                        KES {{ number_format((float) $mpesaTransaction->amount, 2) }}
                    </div>
                    <div class="text-muted small mt-2">
                        {{ $mpesaTransaction->transaction_id }}
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="text-muted small mb-2">Status</div>
                    <span class="mpesa-status mpesa-status-{{ $statusClass }}">
                        {{ $statusLabel }}
                    </span>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small mb-1">Date received</div>
                    <div class="fw-semibold">
                        {{ $mpesaTransaction->received_at?->format('d M Y') ?: '—' }}
                    </div>
                    <div class="text-muted small">
                        {{ $mpesaTransaction->received_at?->format('h:i A') ?: '—' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- INFORMATION --}}
    <div class="row g-3">

        {{-- CUSTOMER --}}
        <div class="col-lg-4">
            <div class="requisition-section h-100">
                <div class="requisition-section-header">
                    <div class="requisition-section-heading">
                        Customer
                    </div>
                </div>

                <div class="p-3">
                    <div class="mb-3">
                        <div class="text-muted small">Name</div>
                        <div class="fw-semibold">{{ $customerName }}</div>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small">Phone</div>
                        <div class="fw-semibold">
                            {{ $mpesaTransaction->phone_number ?: '—' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small">Bill reference</div>
                        <div class="fw-semibold">
                            {{ $mpesaTransaction->bill_ref_number ?: '—' }}
                        </div>
                    </div>

                    <div>
                        <div class="text-muted small">Transaction time</div>
                        <div class="fw-semibold">
                            {{ $mpesaTransaction->trans_time ?: '—' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- PAYMENT --}}
        <div class="col-lg-4">
            <div class="requisition-section h-100">
                <div class="requisition-section-header">
                    <div class="requisition-section-heading">
                        Payment Details
                    </div>
                </div>

                <div class="p-3">
                    <div class="mb-3">
                        <div class="text-muted small">Transaction type</div>
                        <div class="fw-semibold">
                            {{ $mpesaTransaction->transaction_type ?: '—' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small">Classification</div>
                        <div class="fw-semibold">{{ $classificationLabel }}</div>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small">Business short code</div>
                        <div class="fw-semibold">
                            {{ $mpesaTransaction->business_short_code ?: '—' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small">Invoice number</div>
                        <div class="fw-semibold">
                            {{ $mpesaTransaction->invoice_number ?: '—' }}
                        </div>
                    </div>

                    <div>
                        <div class="text-muted small">Organisation balance</div>
                        <div class="fw-semibold">
                            {{ $mpesaTransaction->org_account_balance ?: '—' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- DONOR --}}
        <div class="col-lg-4">
            <div class="requisition-section h-100">
                <div class="requisition-section-header">
                    <div class="requisition-section-heading">
                        Donor
                    </div>
                </div>

                <div class="p-3">

                    @if($mpesaTransaction->donor)
                        <div class="fw-semibold">
                            {{ $mpesaTransaction->donor->name }}
                        </div>

                        <div class="text-muted small mt-1">
                            {{ $mpesaTransaction->donor->phone ?: 'No phone number' }}
                        </div>

                        <div class="text-success small mt-3">
                            <i class="fas fa-check-circle"></i>
                            Donor matched
                        </div>

                    @elseif($matchedDonor)
                        <div class="text-muted small mb-2">Suggested match</div>

                        <div class="fw-semibold">
                            {{ $matchedDonor->name }}
                        </div>

                        <div class="text-muted small mt-1">
                            {{ $matchedDonor->phone ?: 'No phone number' }}
                        </div>

                        @if($mpesaTransaction->status === 'pending_review')
                            <button
                                type="button"
                                class="requisition-save-button mt-3"
                                onclick="document.getElementById('donor_id').value='{{ $matchedDonor->id }}'">
                                Use donor
                            </button>
                        @endif

                    @else
                        <div class="text-muted small py-2">
                            No matching donor found.
                        </div>
                    @endif

                </div>
            </div>
        </div>

    </div>

    {{-- REVIEW --}}
    @if($mpesaTransaction->status === 'pending_review')

        <div class="requisition-section mt-3">

            <div class="requisition-section-header">
                <div class="requisition-section-heading">
                    Review Transaction
                </div>
                <span class="mpesa-status mpesa-status-warning">
                    Pending Action
                </span>
            </div>

            <div class="p-3 p-md-4">

                <p class="text-muted small mb-3">
                    Confirm the classification and donor before processing this transaction.
                </p>

                <form method="POST"
                      id="confirm-form"
                      action="{{ route('admin.mpesa-transactions.confirm', $mpesaTransaction) }}">
                    @csrf

                    <div class="row g-3">

                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Classification</label>
                            <select name="classification" class="form-select requisition-input" required>
                                <option value="">Select classification</option>
                                @foreach(['donation' => 'Donation', 'payment' => 'Payment', 'refund' => 'Refund', 'other' => 'Other', 'unclassified' => 'Unclassified'] as $value => $label)
                                    <option value="{{ $value }}"
                                        @selected($mpesaTransaction->classification === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Donor</label>
                            <select name="donor_id" id="donor_id" class="form-select requisition-input">
                                <option value="">Select donor</option>
                                @foreach($donors as $donor)
                                    <option value="{{ $donor->id }}"
                                        @selected($mpesaTransaction->donor_id == $donor->id)>
                                        {{ $donor->name }}{{ $donor->phone ? ' — '.$donor->phone : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Notes</label>
                            <input type="text"
                                   name="notes"
                                   class="form-control requisition-input"
                                   placeholder="Optional review note">
                        </div>

                    </div>

                    <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">

                        <button type="submit" class="requisition-add-button">
                            <i class="fas fa-check"></i>
                            Confirm Transaction
                        </button>

                        <button type="submit"
                                form="reject-form"
                                class="requisition-cancel-button"
                                onclick="return confirm('Are you sure you want to reject this transaction?');">
                            <i class="fas fa-times"></i>
                            Reject
                        </button>

                    </div>
                </form>

                <form method="POST"
                      id="reject-form"
                      action="{{ route('admin.mpesa-transactions.reject', $mpesaTransaction) }}">
                    @csrf
                </form>

            </div>
        </div>

    @else

        <div class="requisition-section mt-3">
            <div class="p-3">
                <div class="fw-semibold">Review completed</div>
                <div class="text-muted small mt-1">
                    This transaction has already been reviewed.
                    @if($mpesaTransaction->reviewedBy)
                        Reviewed by <strong>{{ $mpesaTransaction->reviewedBy->name }}</strong>.
                    @endif
                </div>
            </div>
        </div>

    @endif

    {{-- LINKED DONATION --}}
    @if($mpesaTransaction->donation)
        <div class="requisition-section mt-3">
            <div class="p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <div class="text-muted small">Linked donation</div>
                    <div class="fw-semibold">
                        {{ $mpesaTransaction->donation->donation_number }}
                    </div>
                </div>

                <a href="{{ route('admin.donations.show', $mpesaTransaction->donation) }}"
                   class="requisition-save-button">
                    View Donation <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    @endif

</div>

@endsection