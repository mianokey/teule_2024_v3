@extends('layouts.admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/stores.css') }}">

    <style>
        .mpesa-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .mpesa-summary-item {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .mpesa-summary-icon {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #f0f2fa;
            color: #00096A;
            font-size: 16px;
        }

        .mpesa-summary-label {
            font-size: 11px;
            color: #77778F;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .mpesa-summary-value {
            font-size: 19px;
            font-weight: 700;
            color: #00096A;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .mpesa-transaction-number {
            font-family: monospace;
            font-size: 12px;
            font-weight: 700;
            color: #00096A;
            overflow-wrap: anywhere;
        }

        .mpesa-donor-name {
            font-weight: 600;
            color: #24243D;
        }

        .mpesa-secondary-text {
            display: block;
            color: #77778F;
            font-size: 11px;
            margin-top: 3px;
        }

        .mpesa-amount {
            font-weight: 700;
            color: #24243D;
            white-space: nowrap;
        }

        .mpesa-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
            border: 1px solid transparent;
        }

        .mpesa-pill-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .pill-donation,
        .pill-confirmed,
        .reminder-2 {
            color: #087f5b;
            background: #eaf8f3;
            border-color: #d5f0e7;
        }

        .pill-payment {
            color: #2864a8;
            background: #edf4ff;
            border-color: #dce9fa;
        }

        .pill-refund,
        .pill-pending,
        .reminder-1 {
            color: #936d00;
            background: #fff8df;
            border-color: #f7eabd;
        }

        .pill-other,
        .pill-rejected {
            color: #b42318;
            background: #fff0ef;
            border-color: #fbd5d2;
        }

        .pill-unclassified,
        .reminder-none {
            color: #667085;
            background: #f2f4f7;
            border-color: #e5e7eb;
        }

        .mpesa-reminder-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .mpesa-empty-state {
            padding: 45px 20px;
            text-align: center;
        }

        .mpesa-empty-icon {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            border-radius: 12px;
            background: #f0f2fa;
            color: #00096A;
            font-size: 20px;
        }

        .mpesa-empty-state h5 {
            color: #24243D;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .mpesa-empty-state p {
            color: #77778F;
            font-size: 12px;
            margin: 0;
        }

        @media (max-width: 992px) {
            .mpesa-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 576px) {
            .mpesa-summary-grid {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .mpesa-summary-item {
                gap: 8px;
            }

            .mpesa-summary-icon {
                width: 34px;
                height: 34px;
                flex-basis: 34px;
                font-size: 13px;
            }

            .mpesa-summary-value {
                font-size: 15px;
            }

            .mpesa-summary-label {
                font-size: 9px;
            }
        }
    </style>
@endpush

@section('content')

@php
    $totalTransactions = $transactions->count();

    $pendingCount = $transactions
        ->where('status', 'pending_review')
        ->count();

    $confirmedCount = $transactions
        ->where('status', 'confirmed')
        ->count();

    $totalAmount = $transactions->sum(
        fn ($transaction) => (float) $transaction->amount
    );
@endphp

<div class="store-requisition-page">

    {{-- PAGE HEADER --}}
    <div class="requisition-page-header">

        <div class="requisition-header-content">

            <div class="requisition-header-icon">
                <i class="fa fa-mobile-alt"></i>
            </div>

            <div>
                <div class="requisition-breadcrumb">
                    <span>Finance</span>
                    <span>/</span>
                    <span>M-Pesa Transactions</span>
                </div>

                <h1 class="requisition-page-title">
                    M-Pesa Transactions
                </h1>

                <p class="requisition-page-subtitle">
                    Review and classify incoming Paybill transactions.
                </p>
            </div>

        </div>

    </div>

    {{-- MESSAGES --}}
    <x-message></x-message>

    {{-- SUMMARY --}}
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <div class="requisition-section-icon">
                    <i class="fa fa-chart-bar"></i>
                </div>

                <div>
                    <h5>Transaction Overview</h5>
                    <p>Summary of the available M-Pesa transactions.</p>
                </div>

            </div>

        </div>

        <div class="requisition-details-body">

            <div class="mpesa-summary-grid">

                <div class="mpesa-summary-item">
                    <div class="mpesa-summary-icon">
                        <i class="fa fa-receipt"></i>
                    </div>

                    <div>
                        <div class="mpesa-summary-label">
                            Transactions
                        </div>

                        <div class="mpesa-summary-value">
                            {{ number_format($totalTransactions) }}
                        </div>
                    </div>
                </div>

                <div class="mpesa-summary-item">
                    <div class="mpesa-summary-icon">
                        <i class="fa fa-clock"></i>
                    </div>

                    <div>
                        <div class="mpesa-summary-label">
                            Pending Review
                        </div>

                        <div class="mpesa-summary-value">
                            {{ number_format($pendingCount) }}
                        </div>
                    </div>
                </div>

                <div class="mpesa-summary-item">
                    <div class="mpesa-summary-icon">
                        <i class="fa fa-check-circle"></i>
                    </div>

                    <div>
                        <div class="mpesa-summary-label">
                            Confirmed
                        </div>

                        <div class="mpesa-summary-value">
                            {{ number_format($confirmedCount) }}
                        </div>
                    </div>
                </div>

                <div class="mpesa-summary-item">
                    <div class="mpesa-summary-icon">
                        <i class="fa fa-coins"></i>
                    </div>

                    <div>
                        <div class="mpesa-summary-label">
                            Total Value
                        </div>

                        <div class="mpesa-summary-value">
                            KES {{ number_format($totalAmount, 0) }}
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    {{-- TRANSACTION RECORDS --}}
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <div class="requisition-section-icon">
                    <i class="fa fa-table"></i>
                </div>

                <div>
                    <h5>M-Pesa Transaction Records</h5>

                    <p>
                        {{ number_format($totalTransactions) }}
                        {{ $totalTransactions === 1 ? 'record' : 'records' }}
                        <span class="mx-1">·</span>
                        Latest transactions first
                    </p>
                </div>

            </div>

        </div>

        @if($transactions->count())

            <div class="requisition-list-table-wrapper">

                <table class="requisition-list-table">

                    <thead>
                        <tr>
                            <th style="min-width: 125px;">Date</th>
                            <th style="min-width: 150px;">Transaction</th>
                            <th style="min-width: 170px;">Donor / Name</th>
                            <th style="min-width: 130px;">Phone</th>
                            <th style="min-width: 140px;">Amount</th>
                            <th style="min-width: 120px;">Reference</th>
                            <th style="min-width: 130px;">Classification</th>
                            <th style="min-width: 100px;">Reminder</th>
                            <th style="min-width: 130px;">Status</th>
                            <th style="width: 100px;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($transactions as $transaction)

                            @php
                                $displayName = $transaction->donor
                                    ? $transaction->donor->name
                                    : trim(
                                        ($transaction->first_name ?? '') . ' ' .
                                        ($transaction->middle_name ?? '') . ' ' .
                                        ($transaction->last_name ?? '')
                                    );

                                $displayName = $displayName ?: 'Unknown';

                                $classificationConfig = match ($transaction->classification) {
                                    'donation' => [
                                        'class' => 'pill-donation',
                                        'label' => 'Donation',
                                    ],
                                    'payment' => [
                                        'class' => 'pill-payment',
                                        'label' => 'Payment',
                                    ],
                                    'refund' => [
                                        'class' => 'pill-refund',
                                        'label' => 'Refund',
                                    ],
                                    'other' => [
                                        'class' => 'pill-other',
                                        'label' => 'Other',
                                    ],
                                    default => [
                                        'class' => 'pill-unclassified',
                                        'label' => 'Unclassified',
                                    ],
                                };

                                $statusConfig = match ($transaction->status) {
                                    'confirmed' => [
                                        'class' => 'pill-confirmed',
                                        'label' => 'Confirmed',
                                    ],
                                    'rejected' => [
                                        'class' => 'pill-rejected',
                                        'label' => 'Rejected',
                                    ],
                                    default => [
                                        'class' => 'pill-pending',
                                        'label' => 'Pending Review',
                                    ],
                                };
                            @endphp

                            <tr>

                                {{-- DATE --}}
                                <td>
                                    @if($transaction->received_at)
                                        <span class="requisition-list-date">
                                            {{ $transaction->received_at->format('d M Y') }}
                                        </span>

                                        <span class="mpesa-secondary-text">
                                            {{ $transaction->received_at->format('H:i') }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                {{-- TRANSACTION ID --}}
                                <td>
                                    <span class="mpesa-transaction-number">
                                        {{ $transaction->transaction_id }}
                                    </span>
                                </td>

                                {{-- DONOR --}}
                                <td>
                                    <span class="mpesa-donor-name">
                                        {{ $displayName }}
                                    </span>
                                </td>

                                {{-- PHONE --}}
                                <td>
                                    <span class="mpesa-secondary-text" style="margin-top: 0;">
                                        {{ $transaction->phone_number ?: '—' }}
                                    </span>
                                </td>

                                {{-- AMOUNT --}}
                                <td>
                                    <span class="mpesa-amount">
                                        KES {{ number_format((float) $transaction->amount, 2) }}
                                    </span>
                                </td>

                                {{-- REFERENCE --}}
                                <td>
                                    <span class="mpesa-secondary-text" style="margin-top: 0;">
                                        {{ $transaction->bill_ref_number ?: '—' }}
                                    </span>
                                </td>

                                {{-- CLASSIFICATION --}}
                                <td>
                                    <span class="mpesa-pill {{ $classificationConfig['class'] }}">
                                        <span class="mpesa-pill-dot"></span>
                                        {{ $classificationConfig['label'] }}
                                    </span>
                                </td>

                                {{-- REMINDER --}}
                                <td>
                                    @if($transaction->status !== 'pending_review')

                                        <span class="text-muted">—</span>

                                    @elseif($transaction->review_reminder_2_sent_at)

                                        <span class="mpesa-reminder-pill reminder-2">
                                            <i class="fa fa-check-double"></i>
                                            2 sent
                                        </span>

                                    @elseif($transaction->review_reminder_1_sent_at)

                                        <span class="mpesa-reminder-pill reminder-1">
                                            <i class="fa fa-bell"></i>
                                            1 sent
                                        </span>

                                    @else

                                        <span class="mpesa-reminder-pill reminder-none">
                                            <i class="fa fa-minus"></i>
                                            None
                                        </span>

                                    @endif
                                </td>

                                {{-- STATUS --}}
                                <td>
                                    <span class="mpesa-pill {{ $statusConfig['class'] }}">
                                        <span class="mpesa-pill-dot"></span>
                                        {{ $statusConfig['label'] }}
                                    </span>
                                </td>

                                {{-- ACTION --}}
                                <td>
                                    <a href="{{ route('admin.mpesa-transactions.show', $transaction) }}"
                                       class="requisition-save-button"
                                       style="display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:7px 12px;text-decoration:none;white-space:nowrap;">

                                        <i class="fa fa-eye"></i>
                                        View
                                    </a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            {{-- EMPTY STATE --}}
            <div class="mpesa-empty-state">

                <div class="mpesa-empty-icon">
                    <i class="fa fa-mobile-alt"></i>
                </div>

                <h5>No M-Pesa Transactions</h5>

                <p>
                    Transactions received through the M-Pesa callback
                    will appear here for review.
                </p>

            </div>

        @endif

    </div>

</div>

@endsection