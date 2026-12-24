@extends('layouts.admin')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/stores.css') }}">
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
                    <span>Finance</span>
                    <span>/</span>
                    <span>Petty Cash</span>
                    <span>/</span>
                    <span>Funding Releases</span>
                </div>

                <h1 class="requisition-page-title">Funding Releases</h1>

                <p class="requisition-page-subtitle">
                    Record operational funds transferred and allocate them to approved cost centre budgets.
                </p>
            </div>

        </div>

        <div class="requisition-header-right">
            <a href="{{ route('admin.finance.petty-cash.funding.create') }}"
               class="requisition-add-button">
                <i class="fa fa-plus"></i>
                Record Funding Release
            </a>
        </div>

    </div>

    <x-message></x-message>

    {{-- FILTERS --}}
    <div class="requisition-section donation-filters-section">

        <details class="donation-filters-details"
            {{ request()->hasAny(['finance_period_id', 'operational_account_id', 'status']) ? 'open' : '' }}>

            <summary class="requisition-section-header donation-filters-summary">

                <div class="requisition-section-heading">
                    <div class="requisition-section-icon">
                        <i class="fa fa-filter"></i>
                    </div>

                    <div>
                        <h5>Search & Filter Funding Releases</h5>
                        <p>Filter releases by finance period, account or status.</p>
                    </div>
                </div>

                <i class="fa fa-chevron-down donation-filters-chevron"></i>

            </summary>

            <div class="requisition-details-body donation-filters-body">

                <form method="GET"
                      action="{{ route('admin.finance.petty-cash.funding.index') }}">

                    <div class="row mb-3">

                        <div class="col-md-4">
                            <label class="requisition-field-label">Finance Period</label>

                            <select name="finance_period_id" class="requisition-input">
                                <option value="">All Finance Periods</option>

                                @foreach($periods as $period)
                                    <option value="{{ $period->id }}"
                                        @selected((string) request('finance_period_id') === (string) $period->id)>
                                        {{ $period->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="requisition-field-label">Operational Account</label>

                            <select name="operational_account_id" class="requisition-input">
                                <option value="">All Accounts</option>

                                @foreach($accounts as $account)
                                    <option value="{{ $account->id }}"
                                        @selected((string) request('operational_account_id') === (string) $account->id)>
                                        {{ $account->account_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="requisition-field-label">Release Status</label>

                            <select name="status" class="requisition-input">
                                <option value="">All Statuses</option>
                                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                                <option value="posted" @selected(request('status') === 'posted')>Posted</option>
                                <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                            </select>
                        </div>

                    </div>

                    <div class="d-flex flex-wrap justify-content-end" style="gap:10px;">

                        <button type="submit" class="requisition-save-button">
                            <i class="fa fa-search"></i>
                            Apply Filters
                        </button>

                        <a href="{{ route('admin.finance.petty-cash.funding.index') }}"
                           class="requisition-cancel-button"
                           style="display:inline-flex;align-items:center;justify-content:center;gap:6px;">
                            <i class="fa fa-times"></i>
                            Clear Filters
                        </a>

                    </div>

                </form>

            </div>

        </details>

    </div>

    {{-- FUNDING RELEASES TABLE --}}
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <div class="requisition-section-icon">
                    <i class="fa fa-table"></i>
                </div>

                <div>
                    <h5>Recorded Funding Releases</h5>

                    <p>
                        {{ number_format($releases->total()) }}
                        {{ $releases->total() === 1 ? 'record' : 'records' }}

                        <span class="mx-1">·</span>

                        Generated {{ now()->format('d M Y, H:i') }}
                    </p>
                </div>

            </div>

        </div>

        <div class="requisition-list-table-wrapper">

            <table class="requisition-list-table">

                <thead>
                    <tr>
                        <th style="min-width:150px;">Release</th>
                        <th style="min-width:160px;">Finance Period</th>
                        <th style="min-width:180px;">Operational Account</th>
                        <th style="min-width:130px;">Transfer Date</th>
                        <th style="min-width:130px;">Allocations</th>
                        <th style="min-width:150px;">Amount</th>
                        <th style="min-width:120px;">Status</th>
                        <th style="width:100px;">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($releases as $release)

                        <tr>

                            <td>
                                <div class="requisition-list-number">
                                    <a href="{{ route('admin.finance.petty-cash.funding.show', $release) }}">
                                        {{ $release->release_number }}
                                    </a>
                                </div>

                                <div class="requisition-list-meta">
                                    {{ $release->payment_reference ?: 'No payment reference' }}
                                </div>
                            </td>

                            <td>
                                <span class="requisition-list-department">
                                    {{ $release->period->name ?? 'N/A' }}
                                </span>
                            </td>

                            <td>
                                <div class="requisition-list-number">
                                    {{ $release->account->account_name ?? 'N/A' }}
                                </div>

                                <div class="requisition-list-meta">
                                    {{ $release->account->account_type ?? '' }}
                                </div>
                            </td>

                            <td>
                                <span class="requisition-list-date">
                                    {{ $release->transfer_date
                                        ? \Carbon\Carbon::parse($release->transfer_date)->format('d M Y')
                                        : 'Not transferred' }}
                                </span>
                            </td>

                            <td>
                                <strong>{{ $release->allocations->count() }}</strong>
                                <div class="requisition-list-meta">
                                    Cost centres
                                </div>
                            </td>

                            <td>
                                <strong>
                                    KSh {{ number_format((float) $release->total_amount, 2) }}
                                </strong>
                            </td>

                            <td>
                                @if($release->status === 'posted')
                                    <span class="stores-badge text-success">Posted</span>
                                @elseif($release->status === 'draft')
                                    <span class="stores-badge text-warning">Draft</span>
                                @else
                                    <span class="stores-badge text-muted">Cancelled</span>
                                @endif
                            </td>

                            <td>
                                <div class="requisition-list-actions">
                                    <a href="{{ route('admin.finance.petty-cash.funding.show', $release) }}"
                                       class="requisition-list-action primary"
                                       title="View funding release">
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
                                        <i class="fa fa-money-bill-transfer"></i>
                                    </div>

                                    <h5>No Funding Releases Found</h5>

                                    <p>
                                        No funding releases match your current filters.
                                        Record a funding release to allocate transferred funds.
                                    </p>

                                    <a href="{{ route('admin.finance.petty-cash.funding.create') }}"
                                       class="requisition-add-button">
                                        <i class="fa fa-plus"></i>
                                        Record Funding Release
                                    </a>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($releases->count() > 8)
            <div class="requisition-scroll-hint">
                <i class="fa fa-arrows-alt-v"></i>
                Scroll to view more funding releases
            </div>
        @endif

        @if($releases->total() > 0)

            <div class="stores-pagination-section">

                <div class="stores-pagination-info">

                    <div class="stores-pagination-info-icon">
                        <i class="fa fa-layer-group"></i>
                    </div>

                    <div class="stores-pagination-info-text">
                        <span class="stores-pagination-info-label">
                            Showing funding releases
                        </span>

                        <strong>
                            {{ $releases->firstItem() ?? 0 }}
                            –
                            {{ $releases->lastItem() ?? 0 }}
                        </strong>

                        <span class="stores-pagination-info-total">
                            of {{ number_format($releases->total()) }} total
                        </span>
                    </div>

                </div>

                @if($releases->hasPages())
                    <div class="stores-pagination-controls">
                        {{ $releases->onEachSide(2)->withQueryString()->links('pagination::bootstrap-5') }}
                    </div>
                @endif

            </div>

        @endif

    </div>

</div>

@endsection