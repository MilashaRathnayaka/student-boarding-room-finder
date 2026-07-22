@extends('layouts.owner')

@section('content')

<div class="container-fluid">

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold text-success mb-0">
            <i class="bi bi-house-door-fill me-2"></i>
            Boarding Details
        </h2>

        <a href="{{ route('owner.boardings') }}"
           class="btn btn-outline-secondary rounded-pill px-4">

            <i class="bi bi-arrow-left me-1"></i>
            Back

        </a>

    </div>


    <!-- BOARDING DETAILS CARD -->
    <div class="card border-0 shadow rounded-4 overflow-hidden">

        <div class="row g-0">


            <!-- ================= IMAGE ================= -->
            <div class="col-lg-5">

                @if($boarding->image)

                    <img src="{{ asset('storage/' . $boarding->image) }}"
                         alt="{{ $boarding->boarding_name }}"
                         class="boarding-image">

                @else

                    <div class="no-image">

                        <i class="bi bi-house-door-fill"></i>

                    </div>

                @endif

            </div>


            <!-- ================= DETAILS ================= -->
            <div class="col-lg-7">

                <div class="card-body p-4 p-lg-5">


                    <!-- NAME + STATUS -->
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-4">

                        <div>

                            <h2 class="fw-bold text-success mb-2">

                                {{ $boarding->boarding_name }}

                            </h2>


                            <p class="text-muted mb-0">

                                <i class="bi bi-geo-alt-fill text-danger me-1"></i>

                                {{ $boarding->location }}

                            </p>

                        </div>


                        <div>

                            @if($boarding->status == 'approved')

                                <span class="badge bg-success rounded-pill px-3 py-2">

                                    <i class="bi bi-check-circle-fill me-1"></i>

                                    Approved

                                </span>


                            @elseif($boarding->status == 'rejected')

                                <span class="badge bg-danger rounded-pill px-3 py-2">

                                    <i class="bi bi-x-circle-fill me-1"></i>

                                    Rejected

                                </span>


                            @else

                                <span class="badge bg-warning text-dark rounded-pill px-3 py-2">

                                    <i class="bi bi-clock-history me-1"></i>

                                    Pending

                                </span>

                            @endif

                        </div>

                    </div>


                    <hr>


                    <!-- ================= INFORMATION ================= -->

                    <div class="row g-3 my-2">


                        <!-- OWNER -->
                        <div class="col-md-6">

                            <div class="detail-box">

                                <div class="detail-icon">

                                    <i class="bi bi-person-fill"></i>

                                </div>

                                <div>

                                    <small class="text-muted">
                                        Owner Name
                                    </small>

                                    <h6 class="fw-bold mb-0 mt-1">

                                        {{ $boarding->owner_name }}

                                    </h6>

                                </div>

                            </div>

                        </div>


                        <!-- PRICE -->
                        <div class="col-md-6">

                            <div class="detail-box">

                                <div class="detail-icon">

                                    <i class="bi bi-cash-stack"></i>

                                </div>

                                <div>

                                    <small class="text-muted">
                                        Monthly Price
                                    </small>

                                    <h6 class="fw-bold text-success mb-0 mt-1">

                                        Rs. {{ number_format($boarding->price, 2) }}

                                    </h6>

                                </div>

                            </div>

                        </div>


                        <!-- AVAILABLE ROOMS -->
                        <div class="col-md-6">

                            <div class="detail-box">

                                <div class="detail-icon">

                                    <i class="bi bi-door-open-fill"></i>

                                </div>

                                <div>

                                    <small class="text-muted">
                                        Available Rooms
                                    </small>

                                    <h6 class="fw-bold mb-0 mt-1">

                                        {{ $boarding->available_rooms }} Rooms

                                    </h6>

                                </div>

                            </div>

                        </div>


                        <!-- PHONE -->
                        <div class="col-md-6">

                            <div class="detail-box">

                                <div class="detail-icon">

                                    <i class="bi bi-telephone-fill"></i>

                                </div>

                                <div>

                                    <small class="text-muted">
                                        Phone Number
                                    </small>

                                    <h6 class="fw-bold mb-0 mt-1">

                                        {{ $boarding->phone }}

                                    </h6>

                                </div>

                            </div>

                        </div>


                        <!-- EMAIL -->
                        <div class="col-12">

                            <div class="detail-box">

                                <div class="detail-icon">

                                    <i class="bi bi-envelope-fill"></i>

                                </div>

                                <div>

                                    <small class="text-muted">
                                        Email Address
                                    </small>

                                    <h6 class="fw-bold mb-0 mt-1">

                                        {{ $boarding->email }}

                                    </h6>

                                </div>

                            </div>

                        </div>

                    </div>


                    <hr class="my-4">


                    <!-- ================= FACILITIES ================= -->

                    <h5 class="fw-bold text-success mb-3">

                        <i class="bi bi-stars me-1"></i>

                        Facilities

                    </h5>


                    <div class="facility-list mb-4">

                        @if($boarding->facilities)

                            @foreach(explode(',', $boarding->facilities) as $facility)

                                <span class="facility-badge">

                                    <i class="bi bi-check-circle-fill me-1"></i>

                                    {{ trim($facility) }}

                                </span>

                            @endforeach

                        @else

                            <span class="text-muted">

                                No facilities added.

                            </span>

                        @endif

                    </div>


                    <hr class="my-4">


                    <!-- ================= DESCRIPTION ================= -->

                    <h5 class="fw-bold text-success mb-3">

                        <i class="bi bi-card-text me-1"></i>

                        Description

                    </h5>


                    <div class="description-box">

                        <p class="text-muted mb-0">

                            {{ $boarding->description }}

                        </p>

                    </div>


                </div>

            </div>

        </div>

    </div>

</div>


<style>

/* BOARDING IMAGE */

.boarding-image {
    width: 100%;
    height: 100%;
    min-height: 580px;
    object-fit: cover;
}


/* NO IMAGE */

.no-image {
    width: 100%;
    height: 100%;
    min-height: 580px;

    background: #eaf7ef;
    color: #198754;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 90px;
}


/* DETAIL BOX */

.detail-box {
    height: 100%;

    display: flex;
    align-items: center;

    gap: 12px;

    padding: 15px;

    background: #f8faf9;

    border: 1px solid #e4ebe7;

    border-radius: 12px;
}


/* DETAIL ICON */

.detail-icon {
    width: 42px;
    height: 42px;

    min-width: 42px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: #e8f7ef;

    color: #198754;

    border-radius: 10px;

    font-size: 18px;
}


/* FACILITIES */

.facility-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}


.facility-badge {
    background: #e8f7ef;

    color: #198754;

    border: 1px solid #b9e4cc;

    border-radius: 20px;

    padding: 8px 12px;

    font-size: 13px;

    font-weight: 600;
}


/* DESCRIPTION */

.description-box {
    background: #f8faf9;

    border: 1px solid #e4ebe7;

    border-radius: 12px;

    padding: 18px;

    line-height: 1.8;
}


/* MOBILE */

@media(max-width: 991px) {

    .boarding-image,
    .no-image {
        min-height: 350px;
        max-height: 450px;
    }

}


@media(max-width: 576px) {

    .boarding-image,
    .no-image {
        min-height: 280px;
    }

}

</style>

@endsection