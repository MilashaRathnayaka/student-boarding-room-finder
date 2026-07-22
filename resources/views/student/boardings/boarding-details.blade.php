@extends('layouts.student')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold text-success">
            <i class="bi bi-house-door-fill"></i>
            Boarding Details
        </h2>

        <a href="{{ route('boardings.index') }}" class="btn btn-success">
            <i class="bi bi-search"></i>
            Search Boarding
        </a>

    </div>

    <div class="row">

        @forelse($boardings as $boarding)

        <div class="col-lg-4 col-md-6 mb-4">

            <div class="card border-0 shadow rounded-4 h-100">

                @if($boarding->image)

                    <img src="{{ asset('storage/'.$boarding->image) }}"
                         class="card-img-top"
                         style="height:220px;object-fit:cover;">

                @else

                    <img src="https://picsum.photos/400/250"
                         class="card-img-top"
                         style="height:220px;object-fit:cover;">

                @endif

                <div class="card-body">

                    <h5 class="fw-bold">
                        {{ $boarding->boarding_name }}
                    </h5>

                    <p class="mb-2 text-muted">
                        <i class="bi bi-geo-alt-fill text-danger"></i>
                        {{ $boarding->location }}
                    </p>

                    <p class="mb-2">
                        <strong>Owner:</strong>
                        {{ $boarding->owner_name }}
                    </p>

                    <p class="mb-2">
                        <strong>Available Rooms:</strong>
                        {{ $boarding->available_rooms }}
                    </p>

                    <h5 class="text-success">
                        Rs. {{ number_format($boarding->price,2) }}
                    </h5>

                </div>

                <div class="card-footer bg-white border-0">

                    <a href="{{ route('boardings.show',$boarding->id) }}"
                       class="btn btn-success w-100">

                        <i class="bi bi-eye-fill"></i>
                        View Details

                    </a>

                </div>

            </div>

        </div>

        @empty

        <div class="col-12">

            <div class="alert alert-warning text-center">

                No Boarding Details Available.

            </div>

        </div>

        @endforelse

    </div>

</div>

@endsection

