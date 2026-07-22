@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    {{-- ================= HEADER ================= --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h2 class="fw-bold text-success mb-1">
                <i class="bi bi-person-badge-fill me-2"></i>
                Owner Details
            </h2>

            <p class="text-muted mb-0">
                View and manage boarding owner information
            </p>
        </div>


        <div class="d-flex gap-2 flex-wrap">

            <a href="{{ route('admin.owners.edit', $owner->id) }}"
               class="btn btn-success">

                <i class="bi bi-pencil-square me-1"></i>
                Edit Owner

            </a>


            <a href="{{ route('admin.owners') }}"
               class="btn btn-outline-success">

                <i class="bi bi-arrow-left me-1"></i>
                Back to Owners

            </a>

        </div>

    </div>


    {{-- ================= OWNER SUMMARY ================= --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <div class="d-flex align-items-center gap-3 flex-wrap">

                <div class="d-flex align-items-center justify-content-center
                            bg-success text-white rounded-circle flex-shrink-0"
                     style="width: 80px; height: 80px; font-size: 34px;">

                    <i class="bi bi-person-fill"></i>

                </div>


                <div>

                    <h3 class="fw-bold mb-1">
                        {{ $owner->full_name }}
                    </h3>

                    <p class="text-muted mb-2">

                        <i class="bi bi-envelope me-1"></i>

                        {{ $owner->email }}

                    </p>


                    <span class="badge bg-success-subtle text-success border border-success px-3 py-2">

                        <i class="bi bi-house-door-fill me-1"></i>

                        Boarding Owner

                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- ================= PERSONAL INFORMATION ================= --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-header bg-white border-0 pt-4 px-4">

            <h5 class="fw-bold text-success mb-0">

                <i class="bi bi-info-circle-fill me-2"></i>

                Personal Information

            </h5>

        </div>


        <div class="card-body p-4">

            <div class="row g-4">


                {{-- Full Name --}}
                <div class="col-md-6">

                    <div class="p-3 bg-light rounded-3 h-100">

                        <small class="text-muted d-block mb-2">
                            Full Name
                        </small>

                        <div class="fw-semibold">

                            <i class="bi bi-person-fill text-success me-2"></i>

                            {{ $owner->full_name }}

                        </div>

                    </div>

                </div>


                {{-- Email --}}
                <div class="col-md-6">

                    <div class="p-3 bg-light rounded-3 h-100">

                        <small class="text-muted d-block mb-2">
                            Email Address
                        </small>

                        <div class="fw-semibold text-break">

                            <i class="bi bi-envelope-fill text-success me-2"></i>

                            {{ $owner->email }}

                        </div>

                    </div>

                </div>


                {{-- Phone --}}
                <div class="col-md-6">

                    <div class="p-3 bg-light rounded-3 h-100">

                        <small class="text-muted d-block mb-2">
                            Phone Number
                        </small>

                        <div class="fw-semibold">

                            <i class="bi bi-telephone-fill text-success me-2"></i>

                            {{ $owner->phone }}

                        </div>

                    </div>

                </div>


                {{-- NIC --}}
                <div class="col-md-6">

                    <div class="p-3 bg-light rounded-3 h-100">

                        <small class="text-muted d-block mb-2">
                            NIC Number
                        </small>

                        <div class="fw-semibold">

                            <i class="bi bi-person-vcard-fill text-success me-2"></i>

                            {{ $owner->nic }}

                        </div>

                    </div>

                </div>


                {{-- Username --}}
                <div class="col-md-6">

                    <div class="p-3 bg-light rounded-3 h-100">

                        <small class="text-muted d-block mb-2">
                            Username
                        </small>

                        <div class="fw-semibold">

                            <i class="bi bi-person-circle text-success me-2"></i>

                            {{ $owner->username }}

                        </div>

                    </div>

                </div>


                {{-- Address --}}
                <div class="col-md-6">

                    <div class="p-3 bg-light rounded-3 h-100">

                        <small class="text-muted d-block mb-2">
                            Address
                        </small>

                        <div class="fw-semibold">

                            <i class="bi bi-geo-alt-fill text-success me-2"></i>

                            {{ $owner->address }}

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ================= VERIFICATION DOCUMENTS ================= --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-header bg-white border-0 pt-4 px-4">

            <h5 class="fw-bold text-success mb-0">

                <i class="bi bi-file-earmark-check-fill me-2"></i>

                Verification Documents

            </h5>

        </div>


        <div class="card-body p-4">

            <div class="row g-4">


                {{-- GN Certificate --}}
                <div class="col-lg-4">

                    <div class="border rounded-4 p-4 text-center h-100">

                        <i class="bi bi-file-earmark-text-fill text-success fs-1"></i>

                        <h6 class="fw-bold mt-3">
                            GN Certificate
                        </h6>


                        @if($owner->gn_certificate)

                            <a href="{{ asset('storage/' . $owner->gn_certificate) }}"
                               target="_blank"
                               class="btn btn-outline-success btn-sm mt-2">

                                <i class="bi bi-eye-fill me-1"></i>

                                View Document

                            </a>

                        @else

                            <p class="text-muted mt-2 mb-0">
                                Not Available
                            </p>

                        @endif

                    </div>

                </div>


                {{-- Residence Certificate --}}
                <div class="col-lg-4">

                    <div class="border rounded-4 p-4 text-center h-100">

                        <i class="bi bi-file-earmark-check-fill text-success fs-1"></i>

                        <h6 class="fw-bold mt-3">
                            Residence Certificate
                        </h6>


                        @if($owner->residence_certificate)

                            <a href="{{ asset('storage/' . $owner->residence_certificate) }}"
                               target="_blank"
                               class="btn btn-outline-success btn-sm mt-2">

                                <i class="bi bi-eye-fill me-1"></i>

                                View Document

                            </a>

                        @else

                            <p class="text-muted mt-2 mb-0">
                                Not Available
                            </p>

                        @endif

                    </div>

                </div>


                {{-- Police Report --}}
                <div class="col-lg-4">

                    <div class="border rounded-4 p-4 text-center h-100">

                        <i class="bi bi-shield-check text-success fs-1"></i>

                        <h6 class="fw-bold mt-3">
                            Police Report
                        </h6>


                        @if($owner->police_report)

                            <a href="{{ asset('storage/' . $owner->police_report) }}"
                               target="_blank"
                               class="btn btn-outline-success btn-sm mt-2">

                                <i class="bi bi-eye-fill me-1"></i>

                                View Document

                            </a>

                        @else

                            <p class="text-muted mt-2 mb-0">
                                Not Available
                            </p>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection