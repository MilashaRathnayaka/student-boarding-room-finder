@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="fw-bold text-success">
        <i class="bi bi-check-circle-fill me-2"></i>
        Approved Boardings
    </h2>

</div>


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
                        <th>Status</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($boardings as $boarding)

                        <tr>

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


                            <td class="fw-semibold">
                                {{ $boarding->boarding_name }}
                            </td>


                            <td>
                                {{ $boarding->owner_name }}
                            </td>


                            <td>
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                {{ $boarding->location }}
                            </td>


                            <td class="fw-semibold">
                                Rs. {{ number_format($boarding->price, 2) }}
                            </td>


                            <td>

                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle-fill me-1"></i>
                                    Approved
                                </span>

                            </td>


                            <td>

                                <a href="{{ route('admin.boarding.show', $boarding->id) }}"
                                   class="btn btn-primary btn-sm">

                                    <i class="bi bi-eye-fill me-1"></i>
                                    View Details

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7"
                                class="text-center py-5">

                                <i class="bi bi-house-check fs-1 text-success"></i>

                                <p class="text-muted mt-3 mb-0">
                                    No Approved Boardings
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