@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold text-success mb-1">
            <i class="bi bi-calendar-check-fill me-2"></i>
            Bookings
        </h2>

        <p class="text-muted mb-0">
            View and monitor all student booking requests
        </p>
    </div>

</div>


<div class="card border-0 shadow rounded-4">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-success">

                    <tr>
                        <th>#</th>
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

                            <td>
                                {{ $loop->iteration }}
                            </td>


                            {{-- Student --}}
                            <td>

                                @if($booking->student)

                                    <div class="fw-semibold">

                                        <i class="bi bi-person-circle text-success me-1"></i>

                                        {{ $booking->student->full_name }}

                                    </div>

                                @else

                                    <span class="text-muted">
                                        Student Not Available
                                    </span>

                                @endif

                            </td>


                            {{-- Boarding --}}
                            <td>

                                @if($booking->boarding)

                                    <div class="fw-semibold">

                                        <i class="bi bi-house-fill text-success me-1"></i>

                                        {{ $booking->boarding->boarding_name }}

                                    </div>

                                @else

                                    <span class="text-muted">
                                        Boarding Not Available
                                    </span>

                                @endif

                            </td>


                            {{-- Booking Date --}}
                            <td>

                                <i class="bi bi-calendar-event text-success me-1"></i>

                                {{ $booking->booking_date }}

                            </td>


                            {{-- Status --}}
                            <td>

                                @if($booking->status == 'approved')

                                    <span class="badge bg-success px-3 py-2">

                                        <i class="bi bi-check-circle-fill me-1"></i>

                                        Approved

                                    </span>

                                @elseif($booking->status == 'rejected')

                                    <span class="badge bg-danger px-3 py-2">

                                        <i class="bi bi-x-circle-fill me-1"></i>

                                        Rejected

                                    </span>

                                @else

                                    <span class="badge bg-warning text-dark px-3 py-2">

                                        <i class="bi bi-clock-fill me-1"></i>

                                        Pending

                                    </span>

                                @endif

                            </td>


                            {{-- Action --}}
                            <td>

                                <a href="{{ route('admin.bookings.show', $booking->id) }}"
                                   class="btn btn-primary btn-sm">

                                    <i class="bi bi-eye-fill me-1"></i>

                                    View

                                </a>

                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td colspan="6"
                                class="text-center py-5">

                                <i class="bi bi-calendar-x fs-1 text-success"></i>

                                <p class="text-muted mt-3 mb-0">
                                    No Bookings Found
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection