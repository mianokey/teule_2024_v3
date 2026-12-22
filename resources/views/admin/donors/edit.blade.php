@extends('layouts.admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/stores.css') }}">
@endpush

@section('content')

<div class="store-requisition-page">

    <div class="requisition-page-header">

        <div class="requisition-header-content">

            <div class="requisition-header-icon">
                <i class="fa fa-user-edit"></i>
            </div>

            <div>
                <div class="requisition-breadcrumb">
                    <span>Donor Management</span>
                    <span>/</span>
                    <span>Donors</span>
                    <span>/</span>
                    <span>Edit</span>
                </div>

                <h1 class="requisition-page-title">Edit Donor / Prospect</h1>

                <p class="requisition-page-subtitle">
                    {{ $donor->donor_number }} — Update donor mapping and relationship information.
                </p>
            </div>

        </div>

        <div class="requisition-header-right">
            <a href="{{ route('admin.donors.show', $donor) }}" class="requisition-cancel-button">
                <i class="fa fa-arrow-left"></i>
                Back to Profile
            </a>
        </div>

    </div>

    <x-message></x-message>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.donors.update', $donor) }}">
        @csrf
        @method('PUT')

        @include('admin.donors.partials.form-fields', ['donor' => $donor])

        <div class="requisition-bottom-actions">

            <a href="{{ route('admin.donors.show', $donor) }}" class="requisition-cancel-button">
                <i class="fa fa-times"></i>
                Cancel
            </a>

            <button type="submit" class="requisition-save-button">
                <i class="fa fa-save"></i>
                Update Donor
            </button>

        </div>

    </form>

</div>

@endsection
