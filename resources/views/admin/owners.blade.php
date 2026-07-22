@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold text-success mb-1">
            <i class="bi bi-person-badge-fill me-2"></i>
            Owners
        </h2>

        <p class="text-muted mb-0">
            View and manage registered boarding owners
        </p>
    </div>

</div>


@if(session('success'))

    <div class="alert alert-success alert-dismissible fade show">

        <i class="bi bi-check-circle-fill me-2"></i>

        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>

    </div>

@endif


<div class="card border-0 shadow rounded-4">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-success">

                    <tr>
                        <th>#</th>
                        <th>Owner Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>NIC</th>
                        <th>Address</th>
                        <th>Action</th>
                    </tr>

                </thead>


                <tbody>

                    @forelse($owners as $owner)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>


                            <td class="fw-semibold">

                                <i class="bi bi-person-circle text-success me-1"></i>

                                {{ $owner->full_name }}

                            </td>


                            <td>
                                {{ $owner->email }}
                            </td>


                            <td>
                                {{ $owner->phone }}
                            </td>


                            <td>
                                {{ $owner->nic }}
                            </td>


                            <td>
                                {{ $owner->address }}
                            </td>


                            <td>

                                <a href="{{ route('admin.owners.show', $owner->id) }}"
                                class="btn btn-primary btn-sm">

                                    <i class="bi bi-eye-fill me-1"></i>
                                    View

                                </a>

                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td colspan="7"
                                class="text-center py-5">

                                <i class="bi bi-person-badge fs-1 text-success"></i>

                                <p class="text-muted mt-3 mb-0">
                                    No Owners Found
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