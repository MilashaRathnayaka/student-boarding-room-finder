@extends('layouts.student')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h2 class="fw-bold text-success mb-1">
                <i class="bi bi-calendar-check-fill me-2"></i>
                Booking Details
            </h2>

            <p class="text-muted mb-0">
                View your booking request and boarding details
            </p>
        </div>

        <a href="{{ route('student.bookings') }}"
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

        {{-- Boarding Details --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-header bg-white border-0 pt-4 px-4">

                    <h5 class="fw-bold text-success mb-0">

                        <i class="bi bi-house-fill me-2"></i>
                        Boarding Information

                    </h5>

                </div>


                <div class="card-body p-4">

                    @if($booking->boarding)

                        <div class="row g-3">
                            @if($booking->boarding->image)
                                <div class="col-12 mb-3">
                                    <img src="{{ asset('storage/' . $booking->boarding->image) }}" class="img-fluid rounded-4 w-100" style="max-height: 400px; object-fit: cover;" alt="{{ $booking->boarding->boarding_name }}">
                                </div>
                            @endif

                            <div class="col-md-6 mb-3">
                                <small class="text-muted d-block">
                                    Boarding Name
                                </small>
                                <span class="fw-semibold fs-5">
                                    {{ $booking->boarding->boarding_name }}
                                </span>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted d-block">
                                    Location
                                </small>
                                <span class="fw-semibold fs-5">
                                    {{ $booking->boarding->location }}
                                </span>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted d-block">
                                    Monthly Price
                                </small>
                                <span class="fw-bold text-success fs-5">
                                    Rs. {{ number_format($booking->boarding->price, 2) }}
                                </span>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted d-block">
                                    Available Rooms
                                </small>
                                <span class="fw-semibold fs-5">
                                    {{ $booking->boarding->available_rooms }}
                                </span>
                            </div>

                            @if($booking->boarding->facilities)
                                <div class="col-12 mb-3">
                                    <small class="text-muted d-block">
                                        Facilities
                                    </small>
                                    <div class="mt-1">
                                        @foreach(explode(',', $booking->boarding->facilities) as $facility)
                                            <span class="badge bg-light text-dark border me-1 mb-1 px-3 py-2 rounded-pill">
                                                <i class="bi bi-check2 text-success me-1"></i>{{ trim($facility) }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($booking->boarding->description)
                                <div class="col-12">
                                    <small class="text-muted d-block">
                                        Description
                                    </small>
                                    <p class="mb-0 text-secondary mt-1" style="white-space: pre-line;">
                                        {{ $booking->boarding->description }}
                                    </p>
                                </div>
                            @endif
                        </div>

                    @else

                        <p class="text-muted mb-0">
                            Boarding information is not available.
                        </p>

                    @endif

                </div>

            </div>

        </div>

        {{-- Owner Contact Details --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-header bg-white border-0 pt-4 px-4">

                    <h5 class="fw-bold text-success mb-0">

                        <i class="bi bi-person-badge-fill me-2"></i>
                        Owner Details

                    </h5>

                </div>


                <div class="card-body p-4">

                    @if($booking->boarding)

                        <div class="mb-4 text-center">
                            <i class="bi bi-person-circle display-4 text-secondary mb-2"></i>
                            <h5 class="fw-bold mb-1">{{ $booking->boarding->owner_name }}</h5>
                            <span class="badge bg-outline-success border border-success text-success px-3 py-1 rounded-pill">Boarding Owner</span>
                        </div>

                        <hr>

                        <div class="mb-3 d-flex align-items-start gap-3">
                            <i class="bi bi-envelope-fill text-success fs-4 mt-1"></i>
                            <div>
                                <small class="text-muted d-block">Email Address</small>
                                <a href="mailto:{{ $booking->boarding->email }}" class="text-decoration-none text-dark fw-semibold text-break">
                                    {{ $booking->boarding->email }}
                                </a>
                            </div>
                        </div>

                        <div class="mb-3 d-flex align-items-start gap-3">
                            <i class="bi bi-telephone-fill text-success fs-4 mt-1"></i>
                            <div>
                                <small class="text-muted d-block">Phone Number</small>
                                <a href="tel:{{ $booking->boarding->phone }}" class="text-decoration-none text-dark fw-semibold">
                                    {{ $booking->boarding->phone }}
                                </a>
                            </div>
                        </div>

                    @else

                        <p class="text-muted mb-0">
                            Owner details are not available.
                        </p>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
