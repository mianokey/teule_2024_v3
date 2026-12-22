@extends('layouts.admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/stores.css') }}">
@endpush

@section('content')

<div class="store-requisition-page">

    <div class="requisition-page-header">

        <div class="requisition-header-content">

            <div class="requisition-header-icon">
                <i class="fa fa-handshake"></i>
            </div>

            <div>
                <div class="requisition-breadcrumb">
                    <span>Donor Management</span>
                    <span>/</span>
                    <span>Donors</span>
                    <span>/</span>
                    <span>Add</span>
                </div>

                <h1 class="requisition-page-title">Add Donor / Prospect</h1>

                <p class="requisition-page-subtitle">
                    Register and map a potential or existing funding partner.
                </p>
            </div>

        </div>

        <div class="requisition-header-right">
            <a href="{{ route('admin.donors.index') }}" class="requisition-cancel-button">
                <i class="fa fa-arrow-left"></i>
                Back to Donors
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

    <form method="POST" action="{{ route('admin.donors.store') }}">
        @csrf

        @include('admin.donors.partials.form-fields', ['donor' => null])

        <div class="requisition-bottom-actions">

            <a href="{{ route('admin.donors.index') }}" class="requisition-cancel-button">
                <i class="fa fa-times"></i>
                Cancel
            </a>

            <button type="submit" class="requisition-save-button">
                <i class="fa fa-save"></i>
                Save Donor / Prospect
            </button>

        </div>

    </form>

</div>

@endsection