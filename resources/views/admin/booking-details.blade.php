@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h2 class="fw-bold text-success mb-1">
                <i class="bi bi-calendar-check-fill me-2"></i>
                Booking Details
            </h2>

            <p class="text-muted mb-0">
                View booking request information
            </p>
        </div>

        <a href="{{ route('admin.bookings') }}"
           class="btn btn-outline-success">

            <i class="bi bi-arrow-left me-1"></i>
            Back to Bookings

        </a>

    </div>


    {{-- Booking Summary --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <div class="row align-items-center g-3">

                <div class="col-md-8">

                    <h4 class="fw-bold mb-2">

                        @if($booking->boarding)
                            {{ $booking->boarding->boarding_name }}
                        @else
                            Boarding Not Available
                        @endif

                    </h4>

                    <p class="text-muted mb-0">

                        <i class="bi bi-calendar-event text-success me-2"></i>

                        Booking Date: {{ $booking->booking_date }}

                    </p>

                </div>


                <div class="col-md-4 text-md-end">

                    @if($booking->status == 'approved')

                        <span class="badge bg-success px-4 py-3 fs-6">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            Approved
                        </span>

                    @elseif($booking->status == 'rejected')

                        <span class="badge bg-danger px-4 py-3 fs-6">
                            <i class="bi bi-x-circle-fill me-1"></i>
                            Rejected
                        </span>

                    @else

                        <span class="badge bg-warning text-dark px-4 py-3 fs-6">
                            <i class="bi bi-clock-fill me-1"></i>
                            Pending
                        </span>

                    @endif

                </div>

            </div>

        </div>

    </div>


    <div class="row g-4">

        {{-- Student Details --}}
        <div class="col-lg-6">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-header bg-white border-0 pt-4 px-4">

                    <h5 class="fw-bold text-success mb-0">

                        <i class="bi bi-person-circle me-2"></i>
                        Student Information

                    </h5>

                </div>


                <div class="card-body p-4">

                    @if($booking->student)

                        <div class="mb-3">

                            <small class="text-muted d-block">
                                Student Name
                            </small>

                            <span class="fw-semibold">
                                {{ $booking->student->full_name }}
                            </span>

                        </div>


                        <div class="mb-3">

                            <small class="text-muted d-block">
                                Email
                            </small>

                            <span class="fw-semibold">
                                {{ $booking->student->email }}
                            </span>

                        </div>


                        <div class="mb-3">

                            <small class="text-muted d-block">
                                Phone
                            </small>

                            <span class="fw-semibold">
                                {{ $booking->student->phone }}
                            </span>

                        </div>


                        <div>

                            <small class="text-muted d-block">
                                University
                            </small>

                            <span class="fw-semibold">
                                {{ $booking->student->university }}
                            </span>

                        </div>

                    @else

                        <p class="text-muted mb-0">
                            Student information is not available.
                        </p>

                    @endif

                </div>

            </div>

        </div>


        {{-- Boarding Details --}}
        <div class="col-lg-6">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-header bg-white border-0 pt-4 px-4">

                    <h5 class="fw-bold text-success mb-0">

                        <i class="bi bi-house-fill me-2"></i>
                        Boarding Information

                    </h5>

                </div>


                <div class="card-body p-4">

                    @if($booking->boarding)

                        <div class="mb-3">

                            <small class="text-muted d-block">
                                Boarding Name
                            </small>

                            <span class="fw-semibold">
                                {{ $booking->boarding->boarding_name }}
                            </span>

                        </div>


                        <div class="mb-3">

                            <small class="text-muted d-block">
                                Owner Name
                            </small>

                            <span class="fw-semibold">
                                {{ $booking->boarding->owner_name }}
                            </span>

                        </div>


                        <div class="mb-3">

                            <small class="text-muted d-block">
                                Location
                            </small>

                            <span class="fw-semibold">
                                {{ $booking->boarding->location }}
                            </span>

                        </div>


                        <div>

                            <small class="text-muted d-block">
                                Price
                            </small>

                            <span class="fw-bold text-success">
                                Rs. {{ number_format($booking->boarding->price, 2) }}
                            </span>

                        </div>

                    @else

                        <p class="text-muted mb-0">
                            Boarding information is not available.
                        </p>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

@endsection