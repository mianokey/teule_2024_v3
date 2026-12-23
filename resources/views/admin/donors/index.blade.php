@extends('layouts.admin')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/stores.css') }}">
@endpush

@section('content')

@php
    $mappingStatuses = [
        'prospect' => [
            'label' => 'Prospect',
            'class' => 'bg-secondary-subtle text-secondary',
            'icon' => 'fa-user-plus',
        ],
        'contacted' => [
            'label' => 'Contacted',
            'class' => 'bg-info-subtle text-info',
            'icon' => 'fa-phone',
        ],
        'qualified' => [
            'label' => 'Qualified',
            'class' => 'bg-primary-subtle text-primary',
            'icon' => 'fa-check-circle',
        ],
        'cultivation' => [
            'label' => 'Cultivation',
            'class' => 'bg-warning-subtle text-warning',
            'icon' => 'fa-seedling',
        ],
        'active' => [
            'label' => 'Active Donor',
            'class' => 'bg-success-subtle text-success',
            'icon' => 'fa-heart',
        ],
        'inactive' => [
            'label' => 'Inactive',
            'class' => 'bg-secondary-subtle text-secondary',
            'icon' => 'fa-pause-circle',
        ],
    ];
@endphp

<div class="store-requisition-page">

    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}
    <div class="requisition-page-header">

        <div class="requisition-header-content">

            <div class="requisition-header-icon">
                <i class="fas fa-users"></i>
            </div>

            <div>

                <div class="requisition-breadcrumb">
                    <span>Donations</span>
                    <span>/</span>
                    <span>Donors</span>
                </div>

                <h1 class="requisition-page-title">
                    All Donors
                </h1>

                <p class="requisition-page-subtitle">
                    Manage donor records, mapping progress and donation history.
                </p>

            </div>

        </div>

        <div class="requisition-header-right">

            <a href="{{ route('admin.donors.create') }}"
               class="requisition-add-button">

                <i class="fas fa-plus"></i>
                Add Donor

            </a>

        </div>

    </div>


    {{-- =========================================================
         FLASH MESSAGES
    ========================================================== --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <x-message></x-message>


    {{-- =========================================================
         SEARCH AND FILTERS
    ========================================================== --}}
    <div class="requisition-section mb-3">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <div class="requisition-section-icon">
                    <i class="fas fa-filter"></i>
                </div>

                <div>
                    <h5>Find Donors</h5>
                    <p>Search donor details or filter by mapping status.</p>
                </div>

            </div>

            @if(request()->filled('search') || request()->filled('mapping_status'))
                <span class="requisition-count-badge">
                    Filters applied
                </span>
            @endif

        </div>


        <div class="requisition-details-body">

            <form method="GET"
                  action="{{ route('admin.donors.index') }}">

                <div class="row g-3 align-items-end">

                    {{-- SEARCH --}}
                    <div class="col-lg-7">

                        <label class="requisition-field-label">
                            Search donors
                        </label>

                        <input type="text"
                               name="search"
                               value="{{ $search }}"
                               class="requisition-input"
                               placeholder="Donor number, name, phone, email or organization...">

                    </div>


                    {{-- MAPPING STATUS --}}
                    <div class="col-lg-3">

                        <label class="requisition-field-label">
                            Mapping Status
                        </label>

                        <select name="mapping_status"
                                class="requisition-input">

                            <option value="">All Mapping Statuses</option>

                            @foreach($mappingStatuses as $value => $status)

                                <option value="{{ $value }}"
                                    {{ $mappingStatus === $value ? 'selected' : '' }}>

                                    {{ $status['label'] }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- ACTIONS --}}
                    <div class="col-lg-2">

                        <div class="d-flex gap-2">

                            <button type="submit"
                                    class="requisition-save-button w-100">

                                <i class="fas fa-search"></i>
                                Filter

                            </button>

                            @if(request()->filled('search') || request()->filled('mapping_status'))

                                <a href="{{ route('admin.donors.index') }}"
                                   class="requisition-cancel-button"
                                   title="Clear filters">

                                    <i class="fas fa-times"></i>

                                </a>

                            @endif

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- =========================================================
         DONOR LIST
    ========================================================== --}}
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <div class="requisition-section-icon">
                    <i class="fas fa-users"></i>
                </div>

                <div>

                    <h5>Donor Directory</h5>

                    <p>

                        @if($search || $mappingStatus)

                            Showing filtered donor records.

                        @else

                            Registered donor records and mapping progress.

                        @endif

                    </p>

                </div>

            </div>


            <span class="requisition-count-badge">

                {{ number_format($donors->total()) }}
                {{ $donors->total() === 1 ? 'Donor' : 'Donors' }}

            </span>

        </div>


        {{-- TABLE --}}
        <div class="requisition-list-table-wrapper">

            <table class="requisition-list-table">

                <thead>

                    <tr>

                        <th style="min-width:140px;">
                            Donor Number
                        </th>

                        <th style="min-width:180px;">
                            Donor
                        </th>

                        <th style="min-width:140px;">
                            Phone
                        </th>

                        <th style="min-width:210px;">
                            Email
                        </th>

                        <th style="min-width:170px;">
                            Organization
                        </th>

                        <th style="min-width:145px;">
                            Mapping Status
                        </th>

                        <th style="min-width:110px;">
                            Donations
                        </th>

                        <th style="width:100px;">
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($donors as $donor)

                        @php
                            $status = $mappingStatuses[$donor->mapping_status] ?? [
                                'label' => ucfirst(str_replace('_', ' ', $donor->mapping_status ?? 'prospect')),
                                'class' => 'bg-secondary-subtle text-secondary',
                                'icon' => 'fa-question-circle',
                            ];
                        @endphp

                        <tr>

                            {{-- DONOR NUMBER --}}
                            <td>

                                <div class="requisition-list-number">

                                    <a href="{{ route('admin.donors.show', $donor) }}">
                                        {{ $donor->donor_number }}
                                    </a>

                                </div>

                            </td>


                            {{-- DONOR NAME --}}
                            <td>

                                <div class="requisition-list-number">

                                    <a href="{{ route('admin.donors.show', $donor) }}">
                                        {{ $donor->name }}
                                    </a>

                                </div>

                                @if($donor->donor_type)
                                    <div class="requisition-list-meta">
                                        {{ ucfirst(str_replace('_', ' ', $donor->donor_type)) }}
                                    </div>
                                @endif

                            </td>


                            {{-- PHONE --}}
                            <td>

                                <span class="requisition-list-department">
                                    {{ $donor->phone ?: '—' }}
                                </span>

                            </td>


                            {{-- EMAIL --}}
                            <td>

                                <span class="requisition-list-purpose">
                                    {{ $donor->email ?: '—' }}
                                </span>

                            </td>


                            {{-- ORGANIZATION --}}
                            <td>

                                <span class="requisition-list-department">
                                    {{ $donor->organization ?: '—' }}
                                </span>

                            </td>


                            {{-- MAPPING STATUS --}}
                            <td>

                                <span class="badge rounded-pill px-2 py-2 {{ $status['class'] }}">

                                    <i class="fas {{ $status['icon'] }} me-1"></i>

                                    {{ $status['label'] }}

                                </span>

                            </td>


                            {{-- DONATION COUNT --}}
                            <td>

                                <span class="requisition-list-item-count">

                                    {{ $donor->donations_count }}

                                    {{ $donor->donations_count == 1
                                        ? 'Donation'
                                        : 'Donations'
                                    }}

                                </span>

                            </td>


                            {{-- ACTIONS --}}
                            <td>

                                <div class="requisition-list-actions">

                                    <a href="{{ route('admin.donors.show', $donor) }}"
                                       class="requisition-list-action primary"
                                       title="View donor">

                                        <i class="fas fa-eye"></i>

                                    </a>

                                    <a href="{{ route('admin.donors.edit', $donor) }}"
                                       class="requisition-list-action"
                                       title="Edit donor">

                                        <i class="fas fa-pen"></i>

                                    </a>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8">

                                <div class="requisition-table-empty">

                                    <div class="requisition-empty-icon">
                                        <i class="fas fa-users"></i>
                                    </div>

                                    <h5>No donors found</h5>

                                    @if($search || $mappingStatus)

                                        <p>
                                            No donor records match the selected search criteria.
                                        </p>

                                        <a href="{{ route('admin.donors.index') }}"
                                           class="requisition-add-button">

                                            <i class="fas fa-times"></i>
                                            Clear Filters

                                        </a>

                                    @else

                                        <p>
                                            There are currently no donor records.
                                        </p>

                                        <a href="{{ route('admin.donors.create') }}"
                                           class="requisition-add-button">

                                            <i class="fas fa-plus"></i>
                                            Add Donor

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
             PAGINATION
        ====================================================== --}}
  @if($donors->total() > 0)

    <div class="stores-pagination-section">

        <div class="stores-pagination-info">

            <div class="stores-pagination-info-icon">
                <i class="fa fa-users"></i>
            </div>

            <div class="stores-pagination-info-text">

                <span class="stores-pagination-info-label">
                    Showing donors
                </span>

                <strong>
                    {{ $donors->firstItem() ?? 0 }}
                    –
                    {{ $donors->lastItem() ?? 0 }}
                </strong>

                <span class="stores-pagination-info-total">
                    of {{ number_format($donors->total()) }} total
                </span>

            </div>

        </div>

        @if($donors->hasPages())

            <div class="stores-pagination-controls">
                {{ $donors->onEachSide(2)->withQueryString()->links('pagination::bootstrap-5') }}
            </div>

        @endif

    </div>

@endif

    </div>

</div>

@endsection
