@extends('layouts.admin')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/stores.css') }}">
@endpush

@section('content')

<div class="store-requisition-page">

    <div class="requisition-page-header">
        <div class="requisition-header-content">
            <div class="requisition-header-icon">
                <i class="fas fa-money-bill-transfer"></i>
            </div>

            <div>
                <div class="requisition-breadcrumb">
                    <a href="{{ route('admin.finance.petty-cash.funding.index') }}">
                        Funding Releases
                    </a>
                    <i class="fas fa-chevron-right"></i>
                    <span>{{ $release->release_number }}</span>
                </div>

                <h1 class="requisition-page-title">
                    {{ $release->release_number }}
                </h1>

                <p class="requisition-page-subtitle">
                    Funding release details and cost centre allocations.
                </p>
            </div>
        </div>

        <div class="requisition-header-right">
            <div class="requisition-page-actions">
                <button type="button"
                        onclick="window.print()"
                        class="requisition-add-button">
                    <i class="fas fa-print"></i>
                    Print
                </button>

                <a href="{{ route('admin.finance.petty-cash.funding.index') }}"
                   class="requisition-cancel-button">
                    <i class="fas fa-arrow-left"></i>
                    Back
                </a>
            </div>
        </div>
    </div>

    <x-message></x-message>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RELEASE STATUS --}}
    <div class="requisition-state-panel">
        <div class="requisition-state-main">
            <div class="requisition-state-icon">
                @if($release->status === 'posted')
                    <i class="fas fa-check-circle"></i>
                @elseif($release->status === 'draft')
                    <i class="fas fa-clock"></i>
                @else
                    <i class="fas fa-ban"></i>
                @endif
            </div>

            <div class="requisition-state-text">
                <strong>
                    @if($release->status === 'posted')
                        Funding Release Posted
                    @elseif($release->status === 'draft')
                        Funding Release Draft
                    @else
                        Funding Release Cancelled
                    @endif
                </strong>

                <span>
                    Release Number: {{ $release->release_number }}
                </span>
            </div>
        </div>

        <div class="requisition-state-actions">
            @if($release->status === 'posted')
                <span class="stores-badge text-success">Posted</span>
            @elseif($release->status === 'draft')
                <span class="stores-badge text-warning">Draft</span>
            @else
                <span class="stores-badge text-muted">Cancelled</span>
            @endif
        </div>
    </div>

    {{-- RELEASE DETAILS --}}
    <div class="requisition-section">
        <div class="requisition-section-header">
            <div class="requisition-section-heading">
                <span class="requisition-section-icon">
                    <i class="fas fa-file-invoice-dollar"></i>
                </span>

                <div>
                    <h5>Funding Release Details</h5>
                    <p>Identification and transfer information.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">Release Number</div>
                    <div class="requisition-detail-value fw-semibold">
                        {{ $release->release_number }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">Finance Period</div>
                    <div class="requisition-detail-value fw-semibold">
                        {{ $release->period->name ?? 'N/A' }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">Total Amount</div>
                    <div class="requisition-detail-value fw-semibold text-success">
                        KSh {{ number_format((float) $release->total_amount, 2) }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">Operational Account</div>
                    <div class="requisition-detail-value fw-semibold">
                        {{ $release->account->account_name ?? 'N/A' }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">Account Type</div>
                    <div class="requisition-detail-value">
                        {{ $release->account->account_type ?? 'N/A' }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">Account Number</div>
                    <div class="requisition-detail-value">
                        {{ $release->account->account_number ?: '—' }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">Transfer Date</div>
                    <div class="requisition-detail-value">
                        {{ $release->transfer_date
                            ? \Carbon\Carbon::parse($release->transfer_date)->format('d M Y')
                            : 'Not posted' }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">Payment Reference</div>
                    <div class="requisition-detail-value">
                        {{ $release->payment_reference ?: '—' }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">Created By</div>
                    <div class="requisition-detail-value">
                        {{ $release->creator->name ?? 'System' }}
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">Description / Notes</div>
                    <div class="requisition-detail-value">
                        {!! nl2br(e($release->description ?: '—')) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- COST CENTRE ALLOCATIONS --}}
    <div class="requisition-section">
        <div class="requisition-section-header">
            <div class="requisition-section-heading">
                <span class="requisition-section-icon">
                    <i class="fas fa-sitemap"></i>
                </span>

                <div>
                    <h5>Cost Centre Allocations</h5>
                    <p>Breakdown of funds allocated from this operational transfer.</p>
                </div>
            </div>
        </div>

        <div class="requisition-list-table-wrapper">
            <table class="requisition-list-table">
                <thead>
                    <tr>
                        <th style="min-width:180px;">Cost Centre</th>
                        <th style="min-width:180px;">Department</th>
                        <th style="min-width:150px;">Budget Ceiling</th>
                        <th style="min-width:150px;">Allocated Amount</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($release->allocations as $allocation)
                        <tr>
                            <td>
                                <div class="requisition-list-number">
                                    {{ $allocation->costCentre->name ?? 'N/A' }}
                                </div>

                                <div class="requisition-list-meta">
                                    {{ $allocation->costCentre->code ?? '' }}
                                </div>
                            </td>

                            <td>
                                <span class="requisition-list-department">
                                    {{ $allocation->costCentre->department->name ?? 'N/A' }}
                                </span>
                            </td>

                            <td>
                                KSh {{ number_format(
                                    (float) ($allocation->budget->approved_amount ?? 0)
                                    + (float) ($allocation->budget->carried_forward_amount ?? 0),
                                    2
                                ) }}
                            </td>

                            <td>
                                <strong>
                                    KSh {{ number_format((float) $allocation->amount, 2) }}
                                </strong>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="requisition-table-empty">
                                    No cost centre allocations found.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($release->allocations->isNotEmpty())
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total Allocated</th>
                            <th>
                                KSh {{ number_format(
                                    (float) $release->allocations->sum('amount'),
                                    2
                                ) }}
                            </th>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    {{-- POSTING INFORMATION --}}
    @if($release->status === 'posted')
        <div class="requisition-section">
            <div class="requisition-section-header">
                <div class="requisition-section-heading">
                    <span class="requisition-section-icon">
                        <i class="fas fa-check-double"></i>
                    </span>

                    <div>
                        <h5>Posting Information</h5>
                        <p>Confirmation of the recorded operational funding transfer.</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="requisition-detail-item">
                        <div class="requisition-detail-label">Posted By</div>
                        <div class="requisition-detail-value">
                            {{ $release->poster->name ?? 'System' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="requisition-detail-item">
                        <div class="requisition-detail-label">Date Posted</div>
                        <div class="requisition-detail-value">
                            {{ optional($release->posted_at)->format('d M Y, h:i A') ?? '—' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="requisition-detail-item">
                        <div class="requisition-detail-label">Ledger Entry</div>
                        <div class="requisition-detail-value text-success">
                            Funding received
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- FUNDING SUMMARY --}}
    <div class="requisition-section">
        <div class="requisition-section-header">
            <div class="requisition-section-heading">
                <span class="requisition-section-icon">
                    <i class="fas fa-calculator"></i>
                </span>

                <div>
                    <h5>Funding Summary</h5>
                    <p>Summary of this release and its allocation.</p>
                </div>
            </div>
        </div>

        <div class="requisition-summary-strip">
            <div class="requisition-summary-item">
                <div class="requisition-summary-label">Total Released</div>
                <div class="requisition-summary-value">
                    KSh {{ number_format((float) $release->total_amount, 2) }}
                </div>
            </div>

            <div class="requisition-summary-item">
                <div class="requisition-summary-label">Cost Centres</div>
                <div class="requisition-summary-value">
                    {{ $release->allocations->count() }}
                </div>
            </div>

            <div class="requisition-summary-item">
                <div class="requisition-summary-label">Finance Period</div>
                <div class="requisition-summary-value">
                    {{ $release->period->name ?? 'N/A' }}
                </div>
            </div>

            <div class="requisition-summary-item">
                <div class="requisition-summary-label">Status</div>
                <div class="requisition-summary-value">
                    {{ ucfirst($release->status) }}
                </div>
            </div>
        </div>
    </div>

    {{-- RECORD INFORMATION --}}
    <div class="requisition-section">
        <div class="requisition-section-header">
            <div class="requisition-section-heading">
                <span class="requisition-section-icon">
                    <i class="fas fa-history"></i>
                </span>

                <div>
                    <h5>Record Information</h5>
                    <p>Information about when this funding release was created and posted.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">Created By</div>
                    <div class="requisition-detail-value">
                        {{ $release->creator->name ?? 'System' }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">Date Created</div>
                    <div class="requisition-detail-value">
                        {{ optional($release->created_at)->format('d M Y, h:i A') ?? '—' }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">Last Updated</div>
                    <div class="requisition-detail-value">
                        {{ optional($release->updated_at)->format('d M Y, h:i A') ?? '—' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ACTIONS --}}
    <div class="requisition-bottom-actions">
        <div class="requisition-bottom-actions-left">
            <span class="text-muted small">
                This is a system-generated funding release record.
            </span>
        </div>

        <div class="requisition-bottom-actions-right">

            @if($release->status === 'draft')
                <form method="POST"
                      action="{{ route('admin.finance.petty-cash.funding.post', $release) }}"
                      onsubmit="return confirm('Confirm that the transfer has been received and post this funding release?');">
                    @csrf

                    <div class="requisition-section mb-3">
                        <div class="requisition-section-header">
                            <div class="requisition-section-heading">
                                <span class="requisition-section-icon">
                                    <i class="fas fa-university"></i>
                                </span>

                                <div>
                                    <h5>Confirm Actual Fund Transfer</h5>
                                    <p>Enter the details of the completed transfer before posting.</p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="requisition-detail-item">
                                    <label for="transfer_date"
                                           class="requisition-detail-label">
                                        Actual Transfer Date <span class="text-danger">*</span>
                                    </label>

                                    <input type="date"
                                           name="transfer_date"
                                           id="transfer_date"
                                           class="form-control requisition-input @error('transfer_date') is-invalid @enderror"
                                           value="{{ old('transfer_date', $release->transfer_date ?: now()->toDateString()) }}"
                                           required>

                                    @error('transfer_date')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="requisition-detail-item">
                                    <label for="payment_reference"
                                           class="requisition-detail-label">
                                        Bank / M-Pesa Reference

                                        @if(in_array(strtoupper($release->account->account_type ?? ''), ['BANK', 'MPESA']))
                                            <span class="text-danger">*</span>
                                        @else
                                            <span class="text-muted">(Optional for cash)</span>
                                        @endif
                                    </label>

                                    <input type="text"
                                           name="payment_reference"
                                           id="payment_reference"
                                           class="form-control requisition-input @error('payment_reference') is-invalid @enderror"
                                           value="{{ old('payment_reference', $release->payment_reference) }}"
                                           maxlength="255"
                                           placeholder="Enter actual transfer transaction reference"
                                           @if(in_array(strtoupper($release->account->account_type ?? ''), ['BANK', 'MPESA'])) required @endif>

                                    @error('payment_reference')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning mt-3 mb-0">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            Only post after the funds have actually been transferred into the selected operational account.
                        </div>
                    </div>

                    <button type="submit" class="requisition-add-button">
                        <i class="fas fa-check-circle"></i>
                        Confirm Transfer &amp; Post
                    </button>
                </form>
            @endif

            <button type="button"
                    onclick="window.print()"
                    class="requisition-add-button">
                <i class="fas fa-print"></i>
                Print Funding Release
            </button>
        </div>
    </div>

</div>

@endsection