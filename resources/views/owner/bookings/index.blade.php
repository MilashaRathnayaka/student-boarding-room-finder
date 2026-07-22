
@extends('layouts.owner')

@section('content')

<div class="container-fluid">

    <h2 class="fw-bold text-success mb-4">
        <i class="bi bi-calendar-check-fill"></i>
        Booking Requests
    </h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow border-0 rounded-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-success">

                        <tr>
                            <th>Student</th>
                            <th>Boarding</th>
                            <th>Booking Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>

                    </thead>

                    <tbody>

                    @forelse($bookings as $booking)

                        <tr>

                            <td>{{ $booking->student->full_name }}</td>

                            <td>{{ $booking->boarding->boarding_name }}</td>

                            <td>{{ $booking->booking_date }}</td>

                            <td>

                                @if($booking->status == 'pending')

                                    <span class="badge bg-warning">
                                        Pending
                                    </span>

                                @elseif($booking->status == 'approved')

                                    <span class="badge bg-success">
                                        Approved
                                    </span>

                                @elseif($booking->status == 'rejected')

                                    <span class="badge bg-danger">
                                        Rejected
                                    </span>

                                @endif

                            </td>

                            <td>

                                @if($booking->status == 'pending')

                                    <a href="{{ route('owner.booking.approve',$booking->id) }}"
                                       class="btn btn-success btn-sm">

                                        Approve

                                    </a>

                                    <a href="{{ route('owner.booking.reject',$booking->id) }}"
                                       class="btn btn-danger btn-sm">

                                        Reject

                                    </a>

                                @else

                                    <span class="text-muted">
                                        Completed
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="text-center">

                                No Booking Requests

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection

