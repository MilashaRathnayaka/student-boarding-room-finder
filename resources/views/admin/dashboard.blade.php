@extends('layouts.admin')

@section('content')

<h2 class="fw-bold text-success mb-4">
    <i class="bi bi-speedometer2"></i>
    Admin Dashboard
</h2>

<div class="row g-4">


{{-- Total Students --}}
<div class="col-md-4">
    <div class="card border-0 shadow rounded-4 h-100">
        <div class="card-body text-center">

            <i class="bi bi-people-fill text-primary fs-1"></i>

            <h2 class="fw-bold mt-3">
                {{ $students }}
            </h2>

            <p class="mb-0 text-secondary">
                Total Students
            </p>

        </div>
    </div>
</div>


{{-- Total Owners --}}
<div class="col-md-4">
    <div class="card border-0 shadow rounded-4 h-100">
        <div class="card-body text-center">

            <i class="bi bi-person-badge-fill text-success fs-1"></i>

            <h2 class="fw-bold mt-3">
                {{ $owners }}
            </h2>

            <p class="mb-0 text-secondary">
                Total Owners
            </p>

        </div>
    </div>
</div>


{{-- Total Boardings --}}
<div class="col-md-4">
    <div class="card border-0 shadow rounded-4 h-100">
        <div class="card-body text-center">

            <i class="bi bi-house-fill text-warning fs-1"></i>

            <h2 class="fw-bold mt-3">
                {{ $boardings }}
            </h2>

            <p class="mb-0 text-secondary">
                Total Boardings
            </p>

        </div>
    </div>
</div>


{{-- Pending Boardings --}}
<div class="col-md-4">

    <a href="{{ route('admin.pending.boardings') }}"
       class="text-decoration-none text-dark">

        <div class="card border-0 shadow rounded-4 h-100">

            <div class="card-body text-center">

                <i class="bi bi-house-exclamation-fill text-danger fs-1"></i>

                <h2 class="fw-bold mt-3">
                    {{ $pendingBoardings }}
                </h2>

                <p class="mb-0 text-secondary">
                    Pending Boardings
                </p>

            </div>

        </div>

    </a>

</div>


{{-- Total Bookings --}}
<div class="col-md-4">
    <div class="card border-0 shadow rounded-4 h-100">
        <div class="card-body text-center">

            <i class="bi bi-calendar-check-fill text-info fs-1"></i>

            <h2 class="fw-bold mt-3">
                {{ $bookings }}
            </h2>

            <p class="mb-0 text-secondary">
                Total Bookings
            </p>

        </div>
    </div>
</div>


</div>

@endsection
