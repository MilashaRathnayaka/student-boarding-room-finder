@extends('layouts.student')

@section('content')

<h2 class="fw-bold mb-4">
    My Bookings
</h2>

<div class="card shadow border-0 rounded-4">

    <div class="card-body text-center py-5">

        <i class="bi bi-calendar-check display-1 text-success"></i>

        <h3 class="mt-3">
            No Bookings Yet
        </h3>

        <p class="text-muted">
            You haven't booked any boarding places yet.
        </p>

        <a href="{{ route('boardings.index') }}" class="btn btn-success">
            Search Boarding
        </a>

    </div>

</div>

@endsection