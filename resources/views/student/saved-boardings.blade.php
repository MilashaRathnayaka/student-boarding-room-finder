@extends('layouts.student')

@section('content')

<div class="container py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold text-success mb-1">
                <i class="bi bi-heart-fill me-2"></i>
                Saved Places
            </h3>

            <p class="text-muted mb-0">
                View and manage your saved boarding places.
            </p>
        </div>

        <a href="{{ route('boardings.index') }}"
           class="btn btn-success">

            <i class="bi bi-search me-1"></i>
            Find Boarding

        </a>

    </div>


    <!-- SUCCESS MESSAGE -->
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    <!-- ERROR MESSAGE -->
    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show">

            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    @if($savedBoardings->count())


        <div class="row g-4">


            @foreach($savedBoardings as $saved)


                @if($saved->boarding)

                    <div class="col-lg-4 col-md-6">


                        <div class="card border-0 shadow rounded-4 h-100 saved-card">


                            @if($saved->boarding->image)

                                <img src="{{ asset('storage/' . $saved->boarding->image) }}"
                                     class="card-img-top boarding-image"
                                     alt="Boarding Image">

                            @else

                                <div class="no-image">

                                    <i class="bi bi-image"></i>

                                </div>

                            @endif


                            <div class="card-body p-4">


                                <!-- BOARDING NAME -->

                                <h5 class="fw-bold text-success mb-3">

                                    {{ $saved->boarding->boarding_name }}

                                </h5>


                                <!-- LOCATION -->

                                <p class="text-muted mb-2">

                                    <i class="bi bi-geo-alt-fill text-success me-2"></i>

                                    {{ $saved->boarding->location ?? 'Location not available' }}

                                </p>


                                <!-- PRICE -->

                                <p class="fw-bold mb-3">

                                    <i class="bi bi-cash-stack text-success me-2"></i>

                                    Rs. {{ number_format($saved->boarding->price ?? 0, 2) }}

                                </p>


                                <div class="d-flex gap-2">


                                    <!-- VIEW DETAILS -->

                                    <a href="{{ route('boardings.show', $saved->boarding->id) }}"
                                       class="btn btn-success flex-fill">

                                        <i class="bi bi-eye me-1"></i>
                                        View

                                    </a>


                                    <!-- REMOVE -->

                                    <form action="{{ route('student.saved.boardings.destroy', $saved->boarding->id) }}"
                                          method="POST"
                                          class="flex-fill">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-outline-danger w-100"
                                                onclick="return confirm('Remove this boarding from saved places?')">

                                            <i class="bi bi-trash me-1"></i>
                                            Remove

                                        </button>

                                    </form>


                                </div>


                            </div>


                        </div>


                    </div>

                @endif


            @endforeach


        </div>


    @else


        <!-- EMPTY STATE -->

        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-body text-center py-5">

                <i class="bi bi-heart text-muted"
                   style="font-size: 65px;"></i>

                <h4 class="fw-bold mt-3">
                    No Saved Places Yet
                </h4>

                <p class="text-muted">
                    Save your favorite boarding places and view them here.
                </p>

                <a href="{{ route('boardings.index') }}"
                   class="btn btn-success px-4">

                    <i class="bi bi-search me-1"></i>
                    Find Boarding

                </a>

            </div>

        </div>


    @endif


</div>


<style>

.saved-card {
    overflow: hidden;
    transition: .3s;
}

.saved-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, .12) !important;
}

.boarding-image {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.no-image {
    width: 100%;
    height: 220px;
    background: #e8f5e9;
    color: #198754;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 60px;
}

</style>

@endsection