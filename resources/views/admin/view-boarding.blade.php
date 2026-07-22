@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold text-success mb-0">
            <i class="bi bi-house-door-fill me-2"></i>
            Boarding Details
        </h2>

        <a href="{{ route('admin.approved.boardings') }}"
           class="btn btn-outline-success">
            <i class="bi bi-arrow-left me-1"></i>
            Back

        </a>

    </div>


    <div class="row g-4">

        {{-- Boarding Image --}}
        <div class="col-lg-5">

            <div class="card border-0 shadow rounded-4 h-100">

                <div class="card-body p-3">

                    @if($boarding->image)

                        <img src="{{ asset('storage/' . $boarding->image) }}"
                             class="img-fluid rounded-4 w-100"
                             style="height: 350px; object-fit: cover;"
                             alt="Boarding Image">

                    @else

                        <div class="d-flex justify-content-center align-items-center bg-light rounded-4"
                             style="height: 350px;">

                            <div class="text-center text-muted">

                                <i class="bi bi-image fs-1"></i>

                                <p class="mt-2 mb-0">
                                    No Image Available
                                </p>

                            </div>

                        </div>

                    @endif

                </div>

            </div>

        </div>


        {{-- Boarding Information --}}
        <div class="col-lg-7">

            <div class="card border-0 shadow rounded-4 h-100">

                <div class="card-header bg-success text-white rounded-top-4 py-3">

                    <h4 class="mb-0 fw-bold">

                        <i class="bi bi-house-fill me-2"></i>

                        {{ $boarding->boarding_name }}

                    </h4>

                </div>


                <div class="card-body p-4">

                    <div class="row g-4">

                        <div class="col-md-6">

                            <small class="text-muted">
                                Location
                            </small>

                            <p class="fw-semibold mb-0">

                                <i class="bi bi-geo-alt-fill text-danger me-1"></i>

                                {{ $boarding->location }}

                            </p>

                        </div>


                        <div class="col-md-6">

                            <small class="text-muted">
                                Monthly Price
                            </small>

                            <p class="fw-bold text-success mb-0">

                                Rs. {{ number_format($boarding->price, 2) }}

                            </p>

                        </div>


                        <div class="col-md-6">

                            <small class="text-muted">
                                Available Rooms
                            </small>

                            <p class="fw-semibold mb-0">

                                <i class="bi bi-door-open me-1"></i>

                                {{ $boarding->available_rooms }}

                            </p>

                        </div>


                        <div class="col-md-6">

                            <small class="text-muted">
                                Current Status
                            </small>

                            <p class="mb-0">

                                @if($boarding->status == 'pending')

                                    <span class="badge bg-warning text-dark">
                                        Pending
                                    </span>

                                @elseif($boarding->status == 'approved')

                                    <span class="badge bg-success">
                                        Approved
                                    </span>

                                @else

                                    <span class="badge bg-danger">
                                        Rejected
                                    </span>

                                @endif

                            </p>

                        </div>

                    </div>


                    <hr class="my-4">


                    {{-- Description --}}
                    <h5 class="fw-bold text-success mb-3">

                        <i class="bi bi-card-text me-1"></i>
                        Description

                    </h5>

                    <p class="text-secondary">
                        {{ $boarding->description }}
                    </p>


                    <hr class="my-4">


                    {{-- Facilities --}}
                    <h5 class="fw-bold text-success mb-3">

                        <i class="bi bi-stars me-1"></i>
                        Facilities

                    </h5>


                    @if($boarding->facilities)

                        <div class="d-flex flex-wrap gap-2">

                            @foreach(explode(',', $boarding->facilities) as $facility)

                                <span class="badge bg-success-subtle text-success border border-success px-3 py-2">

                                    <i class="bi bi-check-circle-fill me-1"></i>

                                    {{ trim($facility) }}

                                </span>

                            @endforeach

                        </div>

                    @else

                        <p class="text-muted mb-0">
                            No facilities added.
                        </p>

                    @endif

                </div>

            </div>

        </div>


        {{-- Owner Details --}}
        <div class="col-12">

            <div class="card border-0 shadow rounded-4">

                <div class="card-header bg-light py-3">

                    <h4 class="fw-bold text-success mb-0">

                        <i class="bi bi-person-badge-fill me-2"></i>
                        Owner Details

                    </h4>

                </div>


                <div class="card-body p-4">

                    @if($boarding->owner)

                        <div class="row g-4">

                            <div class="col-md-4">

                                <small class="text-muted">
                                    Full Name
                                </small>

                                <p class="fw-semibold mb-0">

                                    <i class="bi bi-person-fill me-1"></i>

                                    {{ $boarding->owner->full_name }}

                                </p>

                            </div>


                            <div class="col-md-4">

                                <small class="text-muted">
                                    Email
                                </small>

                                <p class="fw-semibold mb-0">

                                    <i class="bi bi-envelope-fill me-1"></i>

                                    {{ $boarding->owner->email }}

                                </p>

                            </div>


                            <div class="col-md-4">

                                <small class="text-muted">
                                    Phone
                                </small>

                                <p class="fw-semibold mb-0">

                                    <i class="bi bi-telephone-fill me-1"></i>

                                    {{ $boarding->owner->phone }}

                                </p>

                            </div>


                            <div class="col-md-4">

                                <small class="text-muted">
                                    NIC
                                </small>

                                <p class="fw-semibold mb-0">

                                    <i class="bi bi-person-vcard-fill me-1"></i>

                                    {{ $boarding->owner->nic }}

                                </p>

                            </div>


                            <div class="col-md-8">

                                <small class="text-muted">
                                    Address
                                </small>

                                <p class="fw-semibold mb-0">

                                    <i class="bi bi-geo-alt-fill me-1"></i>

                                    {{ $boarding->owner->address }}

                                </p>

                            </div>

                        </div>

                    @else

                        <div class="alert alert-warning mb-0">

                            <i class="bi bi-exclamation-triangle-fill me-2"></i>

                            Owner information could not be found.

                        </div>

                    @endif

                </div>

            </div>

        </div>


        {{-- Admin Actions --}}
        @if($boarding->status == 'pending')

            <div class="col-12">

                <div class="card border-0 shadow rounded-4">

                    <div class="card-body p-4 text-center">

                        <h5 class="fw-bold mb-3">
                            Admin Decision
                        </h5>


                        <a href="{{ route('admin.approve.boarding', $boarding->id) }}"
                           class="btn btn-success px-4 me-2">

                            <i class="bi bi-check-circle-fill me-1"></i>
                            Approve Boarding

                        </a>


                        <a href="{{ route('admin.reject.boarding', $boarding->id) }}"
                           class="btn btn-danger px-4">

                            <i class="bi bi-x-circle-fill me-1"></i>
                            Reject Boarding

                        </a>

                    </div>

                </div>

            </div>

        @endif

    </div>

</div>

@endsection