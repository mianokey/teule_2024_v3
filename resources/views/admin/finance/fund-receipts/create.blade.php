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
                <i class="fas fa-hand-holding-usd"></i>
            </div>

            <div>
                <div class="requisition-breadcrumb">
                    Finance / Fund Receipts / Record Receipt
                </div>

                <h1 class="requisition-page-title">
                    Record Fund Receipt
                </h1>

                <p class="requisition-page-subtitle">
                    Record funds received and allocate them to a specific cost centre and finance period.
                </p>
            </div>

        </div>

        <div class="requisition-header-right">

            <a href="{{ route('admin.finance.fund-receipts.index') }}"
               class="requisition-cancel-button">
                <i class="fas fa-arrow-left"></i>
                Back to Receipts
            </a>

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


    {{-- RECEIPT FORM --}}
    <form method="POST"
          action="{{ route('admin.finance.fund-receipts.store') }}">

        @csrf

        {{-- ALLOCATION DETAILS --}}
        <div class="requisition-section">

            <div class="requisition-section-header">

                <div class="requisition-section-heading">

                    <div class="requisition-section-icon">
                        <i class="fas fa-sitemap"></i>
                    </div>

                    <h3>Receipt Allocation</h3>

                </div>

                <span class="stores-badge">
                    Required Information
                </span>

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
                                    id="finance_period_id"
                                    class="form-control requisition-input @error('finance_period_id') is-invalid @enderror"
                                    required>

                                <option value="">
                                    Select Finance Period
                                </option>

                                @foreach($periods as $period)

                                    <option value="{{ $period->id }}"
                                        {{ old('finance_period_id') == $period->id ? 'selected' : '' }}>

                                        {{ $period->name }}

                                    </option>

                                @endforeach

                            </select>

                            @error('finance_period_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                            <small class="text-muted">
                                Select the month in which these funds are being allocated.
                            </small>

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
                                    id="cost_centre_id"
                                    class="form-control requisition-input @error('cost_centre_id') is-invalid @enderror"
                                    required>

                                <option value="">
                                    Select Cost Centre
                                </option>

                                @foreach($costCentres as $costCentre)

                                    <option value="{{ $costCentre->id }}"
                                        {{ old('cost_centre_id') == $costCentre->id ? 'selected' : '' }}>

                                        {{ $costCentre->name }}
                                        ({{ $costCentre->code }})
                                        - {{ $costCentre->department->name ?? 'No Department' }}

                                    </option>

                                @endforeach

                            </select>

                            @error('cost_centre_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                            <small class="text-muted">
                                Each receipt must belong to one cost centre only.
                            </small>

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
                                   id="amount"
                                   class="form-control requisition-input @error('amount') is-invalid @enderror"
                                   value="{{ old('amount') }}"
                                   min="0.01"
                                   step="0.01"
                                   placeholder="Enter amount received"
                                   required>

                            @error('amount')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                    </div>


                    {{-- RECEIVED DATE --}}
                    <div class="col-md-6">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Date Received
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                                   name="received_date"
                                   id="received_date"
                                   class="form-control requisition-input @error('received_date') is-invalid @enderror"
                                   value="{{ old('received_date', now()->format('Y-m-d')) }}"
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
                                   id="source"
                                   class="form-control requisition-input @error('source') is-invalid @enderror"
                                   value="{{ old('source') }}"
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
                                   id="payment_reference"
                                   class="form-control requisition-input @error('payment_reference') is-invalid @enderror"
                                   value="{{ old('payment_reference') }}"
                                   maxlength="255"
                                   placeholder="e.g. M-Pesa code, bank transaction reference">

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
                                      id="description"
                                      rows="4"
                                      maxlength="2000"
                                      class="form-control requisition-input @error('description') is-invalid @enderror"
                                      placeholder="Enter additional details about the funds received...">{{ old('description') }}</textarea>

                            @error('description')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                    </div>

                </div>

            </div>

        </div>


     


        {{-- FORM ACTIONS --}}
        <div class="mt-2">

            <div class="requisition-section-body">

                <div class="d-flex justify-content-between flex-wrap gap-2">

                    <a href="{{ route('admin.finance.fund-receipts.index') }}"
                       class="requisition-cancel-button">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>

                    <button type="submit"
                            class="requisition-add-button">

                        <i class="fas fa-save"></i>
                        Save Fund Receipt

                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection