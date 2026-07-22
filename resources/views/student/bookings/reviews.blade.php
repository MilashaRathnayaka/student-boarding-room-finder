
@extends('layouts.student')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold text-success">
            <i class="bi bi-star-fill"></i>
            My Reviews
        </h2>

        <a href="{{ route('boardings.index') }}" class="btn btn-success">
            <i class="bi bi-search"></i>
            Find Boarding
        </a>

    </div>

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

    @if($reviews->count())

        <div class="row">

            @foreach($reviews as $review)

            <div class="col-lg-6 mb-4">

                <div class="card shadow border-0 rounded-4">

                    <div class="card-body">

                        <h5 class="fw-bold text-success">
                            {{ $review->boarding->boarding_name }}
                        </h5>

                        <p class="text-muted mb-2">
                            {{ $review->created_at->format('d M Y') }}
                        </p>

                        <h6 class="text-warning">

                            @for($i=1; $i <= $review->rating; $i++)
                                ⭐
                            @endfor

                        </h6>

                        <p class="mt-3">
                            {{ $review->comment }}
                        </p>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

    @else

        <div class="alert alert-info text-center">

            <h5>No Reviews Yet</h5>

            <p>You haven't submitted any reviews yet.</p>

        </div>

    @endif

</div>

@endsection

