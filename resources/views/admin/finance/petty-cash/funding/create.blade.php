@extends('layouts.admin')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/stores.css') }}">
<style>
    .funding-allocation-row {
        background: #f8f9fc;
        border: 1px solid #e5e8f0;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 12px;
    }

    .funding-total-panel {
        background: #f5f6fc;
        border: 1px solid #e2e5ef;
        border-radius: 8px;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .funding-total-panel strong {
        color: #000096;
        font-size: 21px;
    }

    .funding-remove-button {
        border: 1px solid #dc3545;
        background: #fff;
        color: #dc3545;
        border-radius: 6px;
        padding: 8px 12px;
    }

    .funding-remove-button:hover {
        background: #dc3545;
        color: #fff;
    }
</style>
@endpush

@section('content')

<div class="store-requisition-page">

    {{-- PAGE HEADER --}}
    <div class="requisition-page-header">

        <div class="requisition-header-content">

            <div class="requisition-header-icon">
                <i class="fa fa-money-bill-transfer"></i>
            </div>

            <div>
                <div class="requisition-breadcrumb">
                    <a href="{{ route('admin.finance.petty-cash.funding.index') }}">
                        Funding Releases
                    </a>
                    <span>/</span>
                    <span>Record Release</span>
                </div>

                <h1 class="requisition-page-title">
                    Record Funding Release
                </h1>

                <p class="requisition-page-subtitle">
                    Record funds transferred into an operational account and allocate them across approved cost centre budgets.
                </p>
            </div>

        </div>

        <div class="requisition-header-right">
            <a href="{{ route('admin.finance.petty-cash.funding.index') }}"
               class="requisition-cancel-button">
                <i class="fas fa-arrow-left"></i>
                Back to Funding Releases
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

    <form method="POST"
          action="{{ route('admin.finance.petty-cash.funding.store') }}"
          id="fundingReleaseForm">

        @csrf

        {{-- FUNDING DETAILS --}}
        <div class="requisition-section">

            <div class="requisition-section-header">

                <div class="requisition-section-heading">

                    <div class="requisition-section-icon">
                        <i class="fas fa-wallet"></i>
                    </div>

                    <div>
                        <h5>Funding Release Details</h5>
                        <p>Identify the finance period and operational account receiving the funds.</p>
                    </div>

                </div>

                <span class="stores-badge">Required Information</span>

            </div>

            <div class="requisition-section-body">

                <div class="row">

                    {{-- FINANCE PERIOD --}}
                    <div class="col-md-6">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Finance Period <span class="text-danger">*</span>
                            </label>

                            <select name="finance_period_id"
                                    id="finance_period_id"
                                    class="form-control requisition-input @error('finance_period_id') is-invalid @enderror"
                                    required>

                                <option value="">Select Finance Period</option>

                                @foreach($periods as $period)
                                    <option value="{{ $period->id }}"
                                        @selected(old('finance_period_id') == $period->id)>
                                        {{ $period->name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('finance_period_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                    </div>

                    {{-- OPERATIONAL ACCOUNT --}}
                    <div class="col-md-6">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Receiving Operational Account
                                <span class="text-danger">*</span>
                            </label>

                            <select name="operational_account_id"
                                    id="operational_account_id"
                                    class="form-control requisition-input @error('operational_account_id') is-invalid @enderror"
                                    required>

                                <option value="">Select Operational Account</option>

                                @foreach($accounts as $account)
                                    <option value="{{ $account->id }}"
                                        @selected(old('operational_account_id') == $account->id)>
                                        {{ $account->account_name }}
                                        ({{ $account->account_type }})
                                        @if($account->account_number)
                                            - {{ $account->account_number }}
                                        @endif
                                    </option>
                                @endforeach

                            </select>

                            @error('operational_account_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                            <small class="text-muted">
                                Select the bank, M-Pesa or cash account into which the funds were transferred.
                            </small>

                        </div>

                    </div>

                    {{-- DESCRIPTION --}}
                    <div class="col-md-12">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Description / Notes
                            </label>

                            <textarea name="description"
                                      rows="3"
                                      maxlength="2000"
                                      class="form-control requisition-input @error('description') is-invalid @enderror"
                                      placeholder="Enter funding release details...">{{ old('description') }}</textarea>

                            @error('description')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- COST CENTRE ALLOCATIONS --}}
        <div class="requisition-section">

            <div class="requisition-section-header">

                <div class="requisition-section-heading">

                    <div class="requisition-section-icon">
                        <i class="fas fa-sitemap"></i>
                    </div>

                    <div>
                        <h5>Cost Centre Allocations</h5>
                        <p>Distribute the transferred funds among approved monthly cost centre budgets.</p>
                    </div>

                </div>

                <button type="button"
                        class="requisition-add-button"
                        id="addAllocation">
                    <i class="fas fa-plus"></i>
                    Add Allocation
                </button>

            </div>

            <div class="requisition-section-body">

                @if($budgets->isEmpty())

                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-exclamation-triangle"></i>
                        No approved budgets are currently available for open finance periods.
                    </div>

                @else

                    <div id="allocationRows">

                        {{-- ROWS ADDED BY JAVASCRIPT --}}

                    </div>

                    <div class="funding-total-panel mt-3">

                        <div>
                            <div class="requisition-detail-label">
                                Total Funding Allocation
                            </div>

                            <small class="text-muted">
                                Sum of all cost centre allocations
                            </small>
                        </div>

                        <strong>
                            KSh <span id="allocationTotal">0.00</span>
                        </strong>

                    </div>

                    <small class="text-muted d-block mt-2">
                        The total allocation will be recorded against the selected operational account when the release is posted.
                    </small>

                @endif

            </div>

        </div>

        {{-- FORM ACTIONS --}}
        <div class="mt-2">

            <div class="requisition-section-body">

                <div class="d-flex justify-content-between flex-wrap gap-2">

                    <a href="{{ route('admin.finance.petty-cash.funding.index') }}"
                       class="requisition-cancel-button">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>

                    <button type="submit"
                            class="requisition-add-button"
                            @disabled($budgets->isEmpty())>
                        <i class="fas fa-save"></i>
                        Save Funding Release
                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

{{-- APPROVED BUDGET OPTIONS --}}
<script type="application/json" id="approvedBudgetsData">
[
    @foreach($budgets as $budget)
        {
            "id": {{ $budget->id }},
            "period_id": {{ $budget->finance_period_id }},
            "period": @json($budget->period->name ?? 'N/A'),
            "cost_centre": @json($budget->costCentre->name ?? 'N/A'),
            "code": @json($budget->costCentre->code ?? ''),
            "department": @json($budget->costCentre->department->name ?? 'No Department'),
            "approved": {{ (float) $budget->approved_amount }},
            "carried_forward": {{ (float) $budget->carried_forward_amount }}
        }@if(!$loop->last),@endif
    @endforeach
]
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const budgets = JSON.parse(
        document.getElementById('approvedBudgetsData').textContent
    );

    const rowsContainer = document.getElementById('allocationRows');
    const periodSelect = document.getElementById('finance_period_id');
    const addButton = document.getElementById('addAllocation');
    const totalDisplay = document.getElementById('allocationTotal');
    const form = document.getElementById('fundingReleaseForm');

    let rowIndex = 0;

    function money(value) {
        return Number(value || 0).toLocaleString('en-KE', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function getAvailableBudgets() {
        const periodId = periodSelect.value;

        return budgets.filter(function (budget) {
            return !periodId || String(budget.period_id) === String(periodId);
        });
    }

    function refreshBudgetOptions() {

        const selectedPeriod = periodSelect.value;

        document.querySelectorAll('.allocation-budget').forEach(function (select) {

            const currentValue = select.value;

            select.innerHTML = '<option value="">Select Approved Budget</option>';

            getAvailableBudgets().forEach(function (budget) {

                const option = document.createElement('option');

                option.value = budget.id;

                option.textContent =
                    budget.cost_centre +
                    ' (' + budget.code + ')' +
                    ' - ' + budget.department +
                    ' - Ceiling: KSh ' +
                    money(budget.approved + budget.carried_forward);

                select.appendChild(option);
            });

            if (
                currentValue &&
                Array.from(select.options).some(option => option.value === currentValue)
            ) {
                select.value = currentValue;
            }

        });

        if (!selectedPeriod) {
            document.querySelectorAll('.allocation-budget').forEach(function (select) {
                select.value = '';
            });
        }
    }

    function updateTotal() {

        let total = 0;

        document.querySelectorAll('.allocation-amount').forEach(function (input) {
            total += Number(input.value || 0);
        });

        totalDisplay.textContent = money(total);
    }

    function addAllocation(data = null) {

        const index = rowIndex++;

        const row = document.createElement('div');

        row.className = 'funding-allocation-row';

        row.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-3">

                <strong class="text-primary">
                    Allocation #${index + 1}
                </strong>

                <button type="button" class="funding-remove-button remove-allocation">
                    <i class="fas fa-trash"></i>
                    Remove
                </button>

            </div>

            <div class="row">

                <div class="col-md-8">

                    <div class="requisition-detail-item">

                        <label class="requisition-detail-label">
                            Approved Cost Centre Budget
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            name="allocations[${index}][cost_centre_budget_id]"
                            class="form-control requisition-input allocation-budget"
                            required>
                            <option value="">Select Approved Budget</option>
                        </select>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="requisition-detail-item">

                        <label class="requisition-detail-label">
                            Allocation Amount (KSh)
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="number"
                            name="allocations[${index}][amount]"
                            class="form-control requisition-input allocation-amount"
                            min="0.01"
                            step="0.01"
                            value="${data ? data.amount : ''}"
                            placeholder="Enter amount"
                            required>

                    </div>

                </div>

            </div>
        `;

        rowsContainer.appendChild(row);

        refreshBudgetOptions();

        if (data && data.cost_centre_budget_id) {
            row.querySelector('.allocation-budget').value =
                data.cost_centre_budget_id;
        }

        row.querySelector('.remove-allocation').addEventListener('click', function () {
            row.remove();
            updateTotal();
        });

        row.querySelector('.allocation-amount').addEventListener('input', updateTotal);

        updateTotal();
    }

    addButton?.addEventListener('click', function () {
        addAllocation();
    });

    periodSelect.addEventListener('change', function () {
        refreshBudgetOptions();

        document.querySelectorAll('.allocation-budget').forEach(function (select) {
            select.value = '';
        });
    });

    form.addEventListener('submit', function (event) {

        const rows = document.querySelectorAll('.funding-allocation-row');

        if (!rows.length) {
            event.preventDefault();
            alert('Add at least one cost centre allocation.');
            return;
        }

        let total = 0;
        let valid = true;
        const selectedBudgets = [];

        rows.forEach(function (row) {

            const budgetSelect = row.querySelector('.allocation-budget');
            const amountInput = row.querySelector('.allocation-amount');

            const budgetId = budgetSelect.value;
            const amount = Number(amountInput.value || 0);

            if (!budgetId || amount <= 0) {
                valid = false;
            }

            if (selectedBudgets.includes(budgetId)) {
                valid = false;
                alert('Each approved budget can only appear once in this funding release.');
            }

            selectedBudgets.push(budgetId);
            total += amount;
        });

        if (!valid) {
            event.preventDefault();

            if (!selectedBudgets.some(id => id === '')) {
                alert('Check your allocations. Each budget must be unique and every amount must be greater than zero.');
            }

            return;
        }

        if (total <= 0) {
            event.preventDefault();
            alert('The total funding allocation must be greater than zero.');
        }

    });

    @if(old('allocations'))
        @foreach(old('allocations') as $allocation)
            addAllocation({
                cost_centre_budget_id: @json($allocation['cost_centre_budget_id'] ?? ''),
                amount: @json($allocation['amount'] ?? '')
            });
        @endforeach
    @else
        addAllocation();
    @endif

});
</script>

@endsection