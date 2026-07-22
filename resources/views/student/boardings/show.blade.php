@extends('layouts.student')

@section('content')

<div class="container py-4">

    <div class="mb-4">

        <a href="{{ route('boardings.index') }}"
           class="btn btn-outline-success rounded-pill">

            <i class="bi bi-arrow-left"></i>
            Back

        </a>

    </div>


    <div class="card border-0 shadow rounded-4">

        <div class="row g-0">


            <!-- ================= BOARDING IMAGE ================= -->

            <div class="col-lg-5">

                @if($boarding->image)

                    <img src="{{ asset('storage/'.$boarding->image) }}"
                         class="img-fluid rounded-start h-100"
                         style="object-fit:cover; min-height:500px;">

                @else

                    <img src="https://picsum.photos/700/500"
                         class="img-fluid rounded-start h-100"
                         style="object-fit:cover; min-height:500px;">

                @endif

            </div>


            <!-- ================= BOARDING DETAILS ================= -->

            <div class="col-lg-7">

                <div class="card-body p-4">


                    <h2 class="fw-bold text-success">

                        {{ $boarding->boarding_name }}

                    </h2>


                    <hr>


                    <table class="table table-borderless">


                        <!-- OWNER -->

                        <tr>

                            <th width="180">

                                <i class="bi bi-person-fill text-success"></i>

                                Owner

                            </th>

                            <td>

                                {{ $boarding->owner_name }}

                            </td>

                        </tr>


                        <!-- PHONE -->

                        <tr>

                            <th>

                                <i class="bi bi-telephone-fill text-success"></i>

                                Phone

                            </th>

                            <td>

                                {{ $boarding->phone }}

                            </td>

                        </tr>


                        <!-- EMAIL -->

                        <tr>

                            <th>

                                <i class="bi bi-envelope-fill text-success"></i>

                                Email

                            </th>

                            <td>

                                {{ $boarding->email }}

                            </td>

                        </tr>


                        <!-- LOCATION -->

                        <tr>

                            <th>

                                <i class="bi bi-geo-alt-fill text-danger"></i>

                                Location

                            </th>

                            <td>

                                {{ $boarding->location }}

                            </td>

                        </tr>


                        <!-- PRICE -->

                        <tr>

                            <th>

                                <i class="bi bi-cash text-success"></i>

                                Monthly Price

                            </th>

                            <td class="fw-bold text-success">

                                Rs. {{ number_format($boarding->price, 2) }}

                            </td>

                        </tr>


                        <!-- AVAILABLE ROOMS -->

                        <tr>

                            <th>

                                <i class="bi bi-house-door-fill text-success"></i>

                                Available Rooms

                            </th>

                            <td>

                                {{ $boarding->available_rooms }}

                            </td>

                        </tr>

                    </table>


                    <hr>


                    <!-- ================= DESCRIPTION ================= -->

                    <h5 class="fw-bold text-success mb-3">

                        <i class="bi bi-card-text"></i>

                        Description

                    </h5>


                    <p class="text-muted">

                        {{ $boarding->description }}

                    </p>


                    <hr>


                    <!-- ================= FACILITIES ================= -->

                    <h5 class="fw-bold text-success mb-3">

                        <i class="bi bi-stars"></i>

                        Facilities

                    </h5>


                    <div class="mb-4">

                        @if($boarding->facilities)

                            @foreach(explode(',', $boarding->facilities) as $facility)

                                <span class="badge bg-success me-2 mb-2 p-2">

                                    <i class="bi bi-check-circle-fill"></i>

                                    {{ trim($facility) }}

                                </span>

                            @endforeach

                        @else

                            <span class="text-muted">

                                No facilities available.

                            </span>

                        @endif

                    </div>


                    <hr>


                    <!-- ================= BOOK + SAVE BUTTONS ================= -->

                    <div class="row g-3">


                        <!-- BOOK NOW -->

                        <div class="col-md-6">

                            <form action="{{ route('bookings.store', $boarding->id) }}"
                                  method="POST">

                                @csrf

                                <button type="submit"
                                        class="btn btn-success btn-lg rounded-pill w-100">

                                    <i class="bi bi-calendar-check-fill me-1"></i>

                                    Book Now

                                </button>

                            </form>

                        </div>


                        <!-- SAVE BOARDING -->

                        <div class="col-md-6">

                            <form action="{{ route('student.saved.boardings.store', $boarding->id) }}"
                                  method="POST">

                                @csrf

                                <button type="submit"
                                        class="btn btn-outline-danger btn-lg rounded-pill w-100">

                                    <i class="bi bi-heart-fill me-1"></i>

                                    Save Boarding

                                </button>

                            </form>

                        </div>


                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- ================= REVIEWS ================= -->

    <div class="card border-0 shadow rounded-4 mt-4">

        <div class="card-body">


            <!-- SUCCESS MESSAGE -->

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif


            <!-- ERROR MESSAGE -->

            @if(session('error'))

                <div class="alert alert-danger">

                    {{ session('error') }}

                </div>

            @endif


            <!-- VALIDATION ERRORS -->

            @if($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <h4 class="fw-bold text-success mb-4">

                <i class="bi bi-star-fill"></i>

                Reviews

            </h4>


            @forelse($boarding->reviews as $review)


                <div class="border rounded-3 p-3 mb-3">


                    <div class="d-flex justify-content-between">


                        <div>

                            <h6 class="fw-bold mb-1">

                                {{ $review->student->full_name }}

                            </h6>


                            <div class="mb-2">

                                @for($i = 1; $i <= 5; $i++)

                                    @if($i <= $review->rating)

                                        <i class="bi bi-star-fill text-warning"></i>

                                    @else

                                        <i class="bi bi-star text-warning"></i>

                                    @endif

                                @endfor

                            </div>

                        </div>


                        <small class="text-muted">

                            {{ $review->created_at->format('d M Y') }}

                        </small>


                    </div>


                    <p class="mb-0">

                        {{ $review->comment }}

                    </p>


                </div>


            @empty


                <div class="alert alert-light border text-center">

                    No Reviews Yet.

                </div>


            @endforelse


        </div>

    </div>


    <!-- ================= ADD REVIEW ================= -->

    <div class="card border-0 shadow rounded-4 mt-4">

        <div class="card-body">


            <h4 class="fw-bold text-success mb-4">

                <i class="bi bi-chat-square-text-fill"></i>

                Leave Your Review

            </h4>


            <form action="{{ route('student.bookings.reviews.store') }}"
                  method="POST">

                @csrf


                <input type="hidden"
                       name="boarding_id"
                       value="{{ $boarding->id }}">


                <!-- RATING -->

                <div class="mb-3">

                    <label class="form-label fw-bold">

                        Rating

                    </label>


                    <select name="rating"
                            class="form-select"
                            required>

                        <option value="">
                            Select Rating
                        </option>

                        <option value="5">
                            ⭐⭐⭐⭐⭐ Excellent
                        </option>

                        <option value="4">
                            ⭐⭐⭐⭐ Very Good
                        </option>

                        <option value="3">
                            ⭐⭐⭐ Good
                        </option>

                        <option value="2">
                            ⭐⭐ Fair
                        </option>

                        <option value="1">
                            ⭐ Poor
                        </option>

                    </select>

                </div>


                <!-- COMMENT -->

                <div class="mb-3">

                    <label class="form-label fw-bold">

                        Comment

                    </label>


                    <textarea name="comment"
                              rows="5"
                              class="form-control"
                              placeholder="Write your review..."
                              required></textarea>

                </div>


                <!-- SUBMIT REVIEW -->

                <button type="submit"
                        class="btn btn-success rounded-pill px-5">

                    <i class="bi bi-send-fill"></i>

                    Submit Review

                </button>


            </form>

        </div>

    </div>

</div>

@endsection