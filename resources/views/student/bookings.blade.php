
@extends('layouts.student')

@section('content')

<div class="container py-4">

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

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold text-success">
            <i class="bi bi-calendar-check-fill"></i>
            My Bookings
        </h2>

        <a href="{{ route('boardings.index') }}" class="btn btn-success">
            <i class="bi bi-search"></i>
            Search Boarding
        </a>

    </div>

    <div class="card border-0 shadow rounded-4">

        <div class="card-body">

            @if($bookings->count())

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-success">

                    <tr>
                        <th>Boarding</th>
                        <th>Location</th>
                        <th>Booking Date</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>

                    </thead>

                    <tbody>

                        @foreach($bookings as $booking)

                        <tr>

                            <td>
                                {{ $booking->boarding->boarding_name }}
                            </td>

                            <td>
                                {{ $booking->boarding->location }}
                            </td>

                            <td>
                                {{ $booking->booking_date }}
                            </td>

                            <td>

                                @if($booking->status=='pending')

                                    <span class="badge bg-warning">
                                        Pending
                                    </span>

                                @elseif($booking->status=='approved')

                                    <span class="badge bg-success">
                                        Approved
                                    </span>

                                @elseif($booking->status=='rejected')

                                    <span class="badge bg-danger">
                                        Rejected
                                    </span>

                                @else

                                    <span class="badge bg-secondary">
                                        Cancelled
                                    </span>

                                @endif

                            </td>
                        <td class="text-center">

                        <a href="{{ route('student.bookings.show', $booking->id) }}"
                        class="btn btn-outline-success btn-sm rounded-pill">

                            <i class="bi bi-eye-fill"></i>

                            View

                        </a>

                    </td>
                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            @else

                <div class="text-center py-5">

                    <i class="bi bi-calendar-x text-secondary"
                       style="font-size:70px;"></i>

                    <h4 class="mt-3">
                        No Bookings Found
                    </h4>

                    <p class="text-muted">
                        You haven't booked any boarding yet.
                    </p>

                    <a href="{{ route('boardings.index') }}"
                       class="btn btn-success">

                        Find Boarding

                    </a>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection

