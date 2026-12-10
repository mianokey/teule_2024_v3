@extends('layouts.admin')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/stores.css?v=2.0.0') }}">
@endpush

@section('content')

<div class="store-requisition-page">

    {{-- PAGE HEADER --}}
    <div class="requisition-page-header">

        <div class="requisition-header-content">

            <div class="requisition-header-icon">
                <i class="fas fa-edit"></i>
            </div>

            <div>
                <div class="requisition-breadcrumb">
                    Finance / Fund Receipts / Edit Receipt
                </div>

                <h1 class="requisition-page-title">
                    Edit Fund Receipt
                </h1>

                <p class="requisition-page-subtitle">
                    Update the details of an existing fund receipt.
                </p>
            </div>

        </div>

        <div class="requisition-header-right">
            <a href="{{ route('admin.finance.fund-receipts.show', $fundReceipt->id) }}"
               class="requisition-cancel-button">
                <i class="fas fa-arrow-left"></i>
                Back to Receipt
            </a>
        </div>

    </div>


    {{-- RECEIPT NUMBER --}}
    <div class="requisition-section">

        <div class="requisition-section-body">

            <div class="row">

                <div class="col-md-6">
                    <div class="requisition-detail-item">
                        <span class="requisition-detail-label">
                            Receipt Number
                        </span>

                        <h4 class="mb-0">
                            {{ $fundReceipt->receipt_number }}
                        </h4>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="requisition-detail-item">
                        <span class="requisition-detail-label">
                            Original Record Date
                        </span>

                        <strong>
                            {{ $fundReceipt->created_at->format('d M Y, h:i A') }}
                        </strong>
                    </div>
                </div>

            </div>

            <small class="text-muted">
                The receipt number is system-generated and cannot be changed.
            </small>

        </div>

    </div>


    {{-- VALIDATION ERRORS --}}
    @if($errors->any())

        <div class="alert alert-danger">
            <strong>
                <i class="fas fa-exclamation-circle"></i>
                Please correct the following errors:
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>

    @endif


    {{-- EDIT FORM --}}
    <form method="POST"
          action="{{ route('admin.finance.fund-receipts.update', $fundReceipt->id) }}">

        @csrf
        @method('PUT')


        {{-- ALLOCATION DETAILS --}}
        <div class="requisition-section">

            <div class="requisition-section-header">

                <div class="requisition-section-heading">
                    <div class="requisition-section-icon">
                        <i class="fas fa-sitemap"></i>
                    </div>

                    <h3>Receipt Allocation</h3>
                </div>

            </div>

            <div class="requisition-section-body">

                <div class="row">

                    {{-- FINANCE PERIOD --}}
                    <div class="col-md-6">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Finance Period
                                <span class="text-danger">*</span>
                            </label>

                            <select name="finance_period_id"
                                    class="form-control requisition-input"
                                    required>

                                <option value="">
                                    Select Finance Period
                                </option>

                                @foreach($periods as $period)

                                    <option value="{{ $period->id }}"
                                        {{ old('finance_period_id', $fundReceipt->finance_period_id) == $period->id ? 'selected' : '' }}>

                                        {{ $period->name }}

                                    </option>

                                @endforeach

                            </select>

                            @error('finance_period_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                    </div>


                    {{-- COST CENTRE --}}
                    <div class="col-md-6">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Cost Centre
                                <span class="text-danger">*</span>
                            </label>

                            <select name="cost_centre_id"
                                    class="form-control requisition-input"
                                    required>

                                <option value="">
                                    Select Cost Centre
                                </option>

                                @foreach($costCentres as $costCentre)

                                    <option value="{{ $costCentre->id }}"
                                        {{ old('cost_centre_id', $fundReceipt->cost_centre_id) == $costCentre->id ? 'selected' : '' }}>

                                        {{ $costCentre->name }}
                                        ({{ $costCentre->code }})
                                        - {{ $costCentre->department->name ?? 'No Department' }}

                                    </option>

                                @endforeach

                            </select>

                            @error('cost_centre_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- RECEIPT INFORMATION --}}
        <div class="requisition-section">

            <div class="requisition-section-header">

                <div class="requisition-section-heading">
                    <div class="requisition-section-icon">
                        <i class="fas fa-receipt"></i>
                    </div>

                    <h3>Receipt Information</h3>
                </div>

            </div>

            <div class="requisition-section-body">

                <div class="row">

                    {{-- AMOUNT --}}
                    <div class="col-md-6">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Amount Received (KSh)
                                <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   name="amount"
                                   class="form-control requisition-input"
                                   value="{{ old('amount', $fundReceipt->amount) }}"
                                   min="0.01"
                                   step="0.01"
                                   required>

                            @error('amount')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                    </div>


                    {{-- DATE --}}
                    <div class="col-md-6">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Date Received
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                                   name="received_date"
                                   class="form-control requisition-input"
                                   value="{{ old('received_date', \Carbon\Carbon::parse($fundReceipt->received_date)->format('Y-m-d')) }}"
                                   required>

                            @error('received_date')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                    </div>


                    {{-- SOURCE --}}
                    <div class="col-md-6">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Source of Funds
                            </label>

                            <input type="text"
                                   name="source"
                                   class="form-control requisition-input"
                                   value="{{ old('source', $fundReceipt->source) }}"
                                   maxlength="255"
                                   placeholder="e.g. Donor, Partner, Individual, Grant">

                            @error('source')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                    </div>


                    {{-- PAYMENT REFERENCE --}}
                    <div class="col-md-6">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Payment Reference
                            </label>

                            <input type="text"
                                   name="payment_reference"
                                   class="form-control requisition-input"
                                   value="{{ old('payment_reference', $fundReceipt->payment_reference) }}"
                                   maxlength="255"
                                   placeholder="M-Pesa code or bank transaction reference">

                            @error('payment_reference')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                    </div>


                    {{-- DESCRIPTION --}}
                    <div class="col-md-12">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Description / Additional Notes
                            </label>

                            <textarea name="description"
                                      rows="4"
                                      maxlength="2000"
                                      class="form-control requisition-input"
                                      placeholder="Enter additional details...">{{ old('description', $fundReceipt->description) }}</textarea>

                            @error('description')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- FORM ACTIONS --}}
        <div class="requisition-section">

            <div class="requisition-section-body">

                <div class="d-flex justify-content-between flex-wrap gap-2">

                    <a href="{{ route('admin.finance.fund-receipts.show', $fundReceipt->id) }}"
                       class="requisition-cancel-button">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>

                    <button type="submit"
                            class="requisition-add-button">
                        <i class="fas fa-save"></i>
                        Update Fund Receipt
                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection
