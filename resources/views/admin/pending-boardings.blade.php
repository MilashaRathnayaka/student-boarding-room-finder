@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">


<h2 class="fw-bold text-success">
    <i class="bi bi-house-fill"></i>
    Pending Boardings
</h2>


</div>

{{-- Success Message --}}
@if(session('success'))


<div class="alert alert-success alert-dismissible fade show" role="alert">

    <i class="bi bi-check-circle-fill me-2"></i>

    {{ session('success') }}

    <button type="button"
            class="btn-close"
            data-bs-dismiss="alert">
    </button>

</div>


@endif

<div class="card shadow border-0 rounded-4">

<div class="card-body">

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-success">

                <tr>

                    <th>Image</th>

                    <th>Boarding Name</th>

                    <th>Owner</th>

                    <th>Location</th>

                    <th>Price</th>

                    <th>Action</th>

                </tr>

            </thead>


            <tbody>

                @forelse($boardings as $boarding)

                    <tr>

                        {{-- Boarding Image --}}
                        <td>

                            @if($boarding->image)

                                <img src="{{ asset('storage/' . $boarding->image) }}"
                                     width="80"
                                     height="60"
                                     class="rounded object-fit-cover"
                                     alt="Boarding Image">

                            @else

                                <span class="text-muted">
                                    No Image
                                </span>

                            @endif

                        </td>


                        {{-- Boarding Name --}}
                        <td>

                            <span class="fw-semibold">

                                {{ $boarding->boarding_name }}

                            </span>

                        </td>


                        {{-- Owner Name --}}
                        <td>

                            {{ $boarding->owner_name }}

                        </td>


                        {{-- Location --}}
                        <td>

                            <i class="bi bi-geo-alt-fill text-danger me-1"></i>

                            {{ $boarding->location }}

                        </td>


                        {{-- Price --}}
                        <td>

                            <span class="fw-semibold">

                                Rs. {{ number_format($boarding->price, 2) }}

                            </span>

                        </td>


                        {{-- Actions --}}
                        <td>

                            <div class="d-flex gap-2 flex-wrap">


                                {{-- View Button --}}
                                <a href="{{ route('admin.boarding.show', $boarding->id) }}"
                                   class="btn btn-primary btn-sm">

                                    <i class="bi bi-eye-fill me-1"></i>

                                    View

                                </a>


                                {{-- Approve Button --}}
                                <a href="{{ route('admin.approve.boarding', $boarding->id) }}"
                                   class="btn btn-success btn-sm">

                                    <i class="bi bi-check-circle-fill me-1"></i>

                                    Approve

                                </a>


                                {{-- Reject Button --}}
                                <a href="{{ route('admin.reject.boarding', $boarding->id) }}"
                                   class="btn btn-danger btn-sm">

                                    <i class="bi bi-x-circle-fill me-1"></i>

                                    Reject

                                </a>


                            </div>

                        </td>

                    </tr>


                @empty

                    <tr>

                        <td colspan="6"
                            class="text-center py-5">

                            <i class="bi bi-house-check fs-1 text-success"></i>

                            <p class="text-muted mt-3 mb-0">

                                No Pending Boardings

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
