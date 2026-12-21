@php
    $customerName = trim(implode(' ', array_filter([
        $mpesaTransaction->first_name ?? '',
        $mpesaTransaction->middle_name ?? '',
        $mpesaTransaction->last_name ?? '',
    ]))) ?: 'Unknown';

    $isPending = $mpesaTransaction->status === 'pending_review';

    $modalId = 'mpesaDetails' . $mpesaTransaction->id;

    $selectedDonor = $mpesaTransaction->donor ?: ($matchedDonor ?? null);

    $selectedDonorId = $mpesaTransaction->donor_id
        ?? ($matchedDonor?->id ?? null);

    $donation = $mpesaTransaction->donation;
    $donationDonorId = $donation?->donor_id;

    $statusLabel = match ($mpesaTransaction->status) {
        'confirmed' => 'Confirmed',
        'rejected' => 'Rejected',
        'pending_review' => 'Pending Review',
        default => ucwords(str_replace('_', ' ', $mpesaTransaction->status ?? 'Unknown')),
    };

    $customerPhone = $selectedDonor?->phone ?: '—';

    $accordionId = $modalId . 'Accordion';
@endphp

<div class="mpesa-modal-content">

    {{-- =====================================================
         TRANSACTION SUMMARY
    ====================================================== --}}
    <div class="mpesa-summary-strip">

        <div class="mpesa-summary-item mpesa-summary-amount">
            <span>Amount received</span>
            <strong>
                KES {{ number_format((float) $mpesaTransaction->amount, 2) }}
            </strong>
        </div>

        <div class="mpesa-summary-item">
            <span>Customer</span>
            <strong>{{ $customerName }}</strong>
        </div>

        <div class="mpesa-summary-item">
            <span>Transaction ID</span>
            <strong>{{ $mpesaTransaction->transaction_id ?: '—' }}</strong>
        </div>

        <div class="mpesa-summary-item">
            <span>Date received</span>
            <strong>
                {{ $mpesaTransaction->received_at
                    ? \Carbon\Carbon::parse($mpesaTransaction->received_at)->format('d M Y, H:i')
                    : '—' }}
            </strong>
        </div>

        <div class="mpesa-summary-item">
            <span>Bill reference</span>
            <strong>{{ $mpesaTransaction->bill_ref_number ?: '—' }}</strong>
        </div>

    </div>


    {{-- =====================================================
         INFORMATION CARDS
         Only one card can be open at a time.
    ====================================================== --}}
    <div class="mpesa-info-grid" id="{{ $accordionId }}">

        {{-- M-PESA DETAILS --}}
        <div class="mpesa-info-card">

            <button
                type="button"
                class="mpesa-info-toggle collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#{{ $modalId }}Mpesa"
                aria-expanded="false"
                aria-controls="{{ $modalId }}Mpesa">

                <span class="mpesa-info-icon">
                    <i class="fas fa-mobile-alt"></i>
                </span>

                <span class="mpesa-info-heading">
                    <strong>M-Pesa details</strong>
                    <small>Transaction and account details</small>
                </span>

                <i class="fas fa-chevron-down mpesa-chevron"></i>
            </button>

            <div
                class="collapse"
                id="{{ $modalId }}Mpesa"
                data-bs-parent="#{{ $accordionId }}">

                <div class="mpesa-info-body">

                    <div class="mpesa-detail-row">
                        <span>Transaction time</span>
                        <strong>{{ $mpesaTransaction->trans_time ?: '—' }}</strong>
                    </div>

                    <div class="mpesa-detail-row">
                        <span>Transaction type</span>
                        <strong>{{ $mpesaTransaction->transaction_type ?: '—' }}</strong>
                    </div>

                    <div class="mpesa-detail-row">
                        <span>Classification</span>
                        <strong>
                            {{ $mpesaTransaction->classification
                                ? ucfirst(str_replace('_', ' ', $mpesaTransaction->classification))
                                : 'Not classified' }}
                        </strong>
                    </div>

                    <div class="mpesa-detail-row">
                        <span>Business short code</span>
                        <strong>{{ $mpesaTransaction->business_short_code ?: '—' }}</strong>
                    </div>

                    <div class="mpesa-detail-row">
                        <span>Invoice number</span>
                        <strong>{{ $mpesaTransaction->invoice_number ?: '—' }}</strong>
                    </div>

                    <div class="mpesa-detail-row">
                        <span>Account balance</span>
                        <strong>
                            {{ $mpesaTransaction->org_account_balance !== null
                                ? 'KES ' . number_format((float) $mpesaTransaction->org_account_balance, 2)
                                : '—' }}
                        </strong>
                    </div>

                    <div class="mpesa-detail-row">
                        <span>Currency</span>
                        <strong>{{ $mpesaTransaction->currency ?: 'KES' }}</strong>
                    </div>

                </div>
            </div>
        </div>


        {{-- DONOR INFORMATION --}}
        <div class="mpesa-info-card">

            <button
                type="button"
                class="mpesa-info-toggle collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#{{ $modalId }}Donor"
                aria-expanded="false"
                aria-controls="{{ $modalId }}Donor">

                <span class="mpesa-info-icon">
                    <i class="fas fa-user"></i>
                </span>

                <span class="mpesa-info-heading">
                    <strong>Donor information</strong>
                    <small>Donor match and contact details</small>
                </span>

                <i class="fas fa-chevron-down mpesa-chevron"></i>
            </button>

            <div
                class="collapse"
                id="{{ $modalId }}Donor"
                data-bs-parent="#{{ $accordionId }}">

                <div class="mpesa-info-body">

                    <div class="mpesa-detail-row">
                        <span>Matched donor</span>
                        <strong>{{ $selectedDonor?->name ?: 'Unmatched donor' }}</strong>
                    </div>

                    <div class="mpesa-detail-row">
                        <span>Donor phone</span>
                        <strong>{{ $selectedDonor?->phone ?: '—' }}</strong>
                    </div>

                    <div class="mpesa-detail-row">
                        <span>Donor email</span>
                        <strong>{{ $selectedDonor?->email ?: '—' }}</strong>
                    </div>

                    <div class="mpesa-detail-row">
                        <span>Customer mobile</span>
                        <strong>{{ $customerPhone }}</strong>
                    </div>

                    @if($selectedDonor)

                        <div class="mpesa-donor-link">
                            <a href="{{ route('admin.donors.show', $selectedDonor) }}">
                                <i class="fas fa-external-link-alt"></i>
                                View donor record
                            </a>
                        </div>

                        @if(!$mpesaTransaction->donor && $isPending)
                            <div class="mpesa-donor-suggestion">
                                <i class="fas fa-info-circle"></i>
                                Suggested donor match. Confirm the selection below.
                            </div>
                        @endif

                    @else

                        <div class="mpesa-donor-suggestion">
                            <i class="fas fa-info-circle"></i>
                            No matching donor found.
                        </div>

                    @endif

                </div>
            </div>
        </div>


        {{-- REVIEW INFORMATION --}}
        <div class="mpesa-info-card">

            <button
                type="button"
                class="mpesa-info-toggle collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#{{ $modalId }}Review"
                aria-expanded="false"
                aria-controls="{{ $modalId }}Review">

                <span class="mpesa-info-icon">
                    <i class="fas fa-clipboard-check"></i>
                </span>

                <span class="mpesa-info-heading">
                    <strong>Review information</strong>
                    <small>Review history and notes</small>
                </span>

                <i class="fas fa-chevron-down mpesa-chevron"></i>
            </button>

            <div
                class="collapse"
                id="{{ $modalId }}Review"
                data-bs-parent="#{{ $accordionId }}">

                <div class="mpesa-info-body">

                    <div class="mpesa-detail-row">
                        <span>Reviewed by</span>
                        <strong>
                            {{ $mpesaTransaction->reviewedBy?->name ?: 'Not reviewed' }}
                        </strong>
                    </div>

                    <div class="mpesa-detail-row">
                        <span>Review date</span>
                        <strong>
                            {{ $mpesaTransaction->reviewed_at
                                ? \Carbon\Carbon::parse($mpesaTransaction->reviewed_at)->format('d M Y, H:i')
                                : '—' }}
                        </strong>
                    </div>

                    <div class="mpesa-review-notes">
                        <span>Review notes</span>
                        <p>{{ $mpesaTransaction->notes ?: 'No review notes available.' }}</p>
                    </div>

                </div>
            </div>
        </div>

    </div>


    {{-- =====================================================
         LINKED DONATION
    ====================================================== --}}
    @if($donation)

        <div class="mpesa-linked-donation">
            <i class="fa fa-download"></i>

            <span>This transaction is linked to a donation.</span>

            @if($donationDonorId)
                <a href="{{ route('admin.donors.statement', ['donor' => $donationDonorId]) }}">
                    Download donor statement
                </a>
            @else
                <span>No donor is assigned to this donation.</span>
            @endif
        </div>

    @endif


    {{-- =====================================================
         REVIEW FORM
    ====================================================== --}}
    @if($isPending)

        <div class="mpesa-review-section">

            <div class="mpesa-review-heading">
                <div>
                    <strong>Review transaction</strong>
                    <small>
                        Confirm the classification and assign a donor where applicable.
                    </small>
                </div>

                <span class="mpesa-review-required">
                    Action required
                </span>
            </div>

            <form
                method="POST"
                action="{{ route('admin.mpesa-transactions.confirm', $mpesaTransaction) }}"
                class="mpesa-review-form">

                @csrf

                <div class="mpesa-form-grid">

                    <div class="form-group">
                        <label>Classification</label>

                        <select name="classification" class="requisition-input" required>
                            <option value="">Select classification</option>

                            @foreach([
                                'donation' => 'Donation',
                                'payment' => 'Payment',
                                'refund' => 'Refund',
                                'other' => 'Other',
                                'unclassified' => 'Unclassified',
                            ] as $value => $label)

                                <option
                                    value="{{ $value }}"
                                    @selected(($mpesaTransaction->classification ?? 'unclassified') === $value)>
                                    {{ $label }}
                                </option>

                            @endforeach
                        </select>
                    </div>


                    <div class="form-group">
                        <label>Assign donor</label>

                        <select name="donor_id" class="requisition-input">
                            <option value="">No donor assigned</option>

                            @foreach($donors as $donor)

                                <option
                                    value="{{ $donor->id }}"
                                    @selected($selectedDonorId == $donor->id)>
                                    {{ $donor->name }}{{ $donor->phone ? ' — ' . $donor->phone : '' }}
                                </option>

                            @endforeach
                        </select>
                    </div>


                    <div class="form-group mpesa-notes-field">
                        <label>
                            Review notes
                            <span>(optional)</span>
                        </label>

                        <textarea
                            name="notes"
                            class="requisition-input"
                            rows="2"
                            placeholder="Add any relevant review notes...">{{ $mpesaTransaction->notes }}</textarea>
                    </div>

                </div>


                <div class="mpesa-review-actions">

                    <button
                        type="button"
                        class="requisition-add-button mpesa-reject-button"
                        data-reject-url="{{ route('admin.mpesa-transactions.reject', $mpesaTransaction) }}">

                        <i class="fas fa-times"></i>
                        Reject transaction
                    </button>

                    <button
                        type="submit"
                        class="requisition-add-button mpesa-confirm-button">

                        <i class="fas fa-check"></i>
                        Confirm transaction
                    </button>

                </div>

            </form>
        </div>

    @else

        <div class="mpesa-reviewed-message">
            <i class="fas fa-info-circle"></i>
            This transaction has already been reviewed. No further review action is available.
        </div>

    @endif

</div>