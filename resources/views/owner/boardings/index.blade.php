@extends('layouts.owner')

@section('content')

<style>
/* ========================================
   PAGE HEADER
======================================== */

.boarding-page-title {
    color: #087F7B;
    font-weight: 800;
}

.boarding-page-title i {
    color: #0F9D98;
}


/* ========================================
   ADD BOARDING BUTTON
======================================== */

.btn-add-boarding {
    background: linear-gradient(
        135deg,
        #0F9D98,
        #087F7B
    );

    color: #FFFFFF;
    border: none;
    border-radius: 10px;
    padding: 10px 20px;
    font-weight: 600;

    transition: all 0.3s ease;
}

.btn-add-boarding:hover {
    background: #066B68;
    color: #FFFFFF;
    transform: translateY(-2px);

    box-shadow:
        0 8px 20px rgba(8, 127, 123, 0.22);
}


/* ========================================
   TABLE CARD
======================================== */

.boarding-table-card {
    background: #FFFFFF;

    border: 1px solid #E2F1F0 !important;

    border-radius: 20px !important;

    box-shadow:
        0 12px 35px rgba(8, 127, 123, 0.10) !important;

    overflow: hidden;
}


/* ========================================
   TABLE
======================================== */

.boarding-table {
    margin-bottom: 0;
}

.boarding-table thead th {
    background: #D9F4F2;
    color: #0B1F3A;

    border-bottom: none;

    padding: 16px 12px;

    font-size: 14px;
    font-weight: 700;

    white-space: nowrap;
}

.boarding-table tbody td {
    padding: 15px 12px;

    vertical-align: middle;

    font-size: 14px;

    border-color: #EEF5F4;
}

.boarding-table tbody tr {
    transition: all 0.2s ease;
}

.boarding-table tbody tr:hover {
    background: #F8FCFC;
}


/* ========================================
   BOARDING IMAGE
======================================== */

.boarding-thumbnail {
    width: 65px;
    height: 50px;

    object-fit: cover;

    border-radius: 10px;

    border: 2px solid #E2F1F0;

    box-shadow:
        0 5px 12px rgba(8, 127, 123, 0.12);
}

.no-image-thumbnail {
    width: 65px;
    height: 50px;

    background: #D9F4F2;

    color: #087F7B;

    border-radius: 10px;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 20px;
}


/* ========================================
   BOARDING NAME
======================================== */

.boarding-name {
    color: #0B1F3A;
    font-weight: 700;
}


/* ========================================
   LOCATION
======================================== */

.location-icon {
    color: #0F9D98;
}


/* ========================================
   PRICE
======================================== */

.boarding-price {
    color: #087F7B;
    font-weight: 700;
    white-space: nowrap;
}


/* ========================================
   ROOM BADGE
======================================== */

.room-badge {
    display: inline-block;

    background: #E8F6F5;

    color: #087F7B;

    border: 1px solid #B8E3E0;

    border-radius: 50px;

    padding: 7px 12px;

    font-size: 12px;
    font-weight: 700;

    white-space: nowrap;
}


/* ========================================
   FACILITIES
======================================== */

.facility-list {
    display: flex;
    flex-wrap: wrap;

    gap: 5px;

    min-width: 220px;
    max-width: 320px;
}

.facility-badge {
    background: #D9F4F2;

    color: #087F7B;

    border: 1px solid #B8E3E0;

    border-radius: 20px;

    padding: 6px 10px;

    font-size: 11px;
    font-weight: 600;

    white-space: nowrap;
}


/* ========================================
   STATUS BADGES
======================================== */

.status-badge {
    display: inline-block;

    border-radius: 50px;

    padding: 7px 12px;

    font-size: 12px;
    font-weight: 700;

    white-space: nowrap;
}

.status-approved {
    background: #D9F4F2;
    color: #087F7B;
}

.status-rejected {
    background: #F8D7DA;
    color: #842029;
}

.status-pending {
    background: #FFF3CD;
    color: #856404;
}


/* ========================================
   ACTION BUTTONS
======================================== */

.action-buttons {
    min-width: 250px;
}


/* VIEW */

.btn-view {
    color: #087F7B;

    border: 1px solid #087F7B;

    background: #FFFFFF;

    transition: all 0.3s ease;
}

.btn-view:hover {
    background: #087F7B;
    color: #FFFFFF;
    border-color: #087F7B;
}


/* EDIT */

.btn-edit {
    color: #2563EB;

    border: 1px solid #2563EB;

    background: #FFFFFF;

    transition: all 0.3s ease;
}

.btn-edit:hover {
    background: #2563EB;
    color: #FFFFFF;
    border-color: #2563EB;
}


/* DELETE */

.btn-delete {
    color: #DC3545;

    border: 1px solid #DC3545;

    background: #FFFFFF;

    transition: all 0.3s ease;
}

.btn-delete:hover {
    background: #DC3545;
    color: #FFFFFF;
    border-color: #DC3545;
}


/* ========================================
   EMPTY STATE
======================================== */

.empty-state-icon {
    color: #0F9D98;
}


/* ========================================
   RESPONSIVE
======================================== */

@media(max-width: 768px) {

    .boarding-page-header {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 15px;
    }

    .btn-add-boarding {
        width: 100%;
        text-align: center;
    }

    .facility-list {
        min-width: 180px;
    }

}

</style>


<div class="container-fluid">


    <!-- ========================================
         PAGE HEADER
    ========================================= -->

    <div class="d-flex justify-content-between align-items-center mb-4 boarding-page-header">

        <h2 class="boarding-page-title mb-0">

            <i class="bi bi-buildings-fill me-2"></i>

            My Boarding Places

        </h2>


        <a href="{{ route('owner.boarding.create') }}"
           class="btn btn-add-boarding">

            <i class="bi bi-house-add me-1"></i>

            Add New Boarding

        </a>

    </div>



    <!-- ========================================
         SUCCESS MESSAGE
    ========================================= -->

    @if (session('success'))

        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3"
             role="alert">

            <i class="bi bi-check-circle-fill me-2"></i>

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>

        </div>

    @endif



    <!-- ========================================
         BOARDINGS TABLE
    ========================================= -->

    <div class="card boarding-table-card">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table boarding-table align-middle">

                    <thead>

                        <tr>

                            <th class="ps-4">
                                Image
                            </th>

                            <th>
                                Boarding Name
                            </th>

                            <th>
                                Location
                            </th>

                            <th>
                                Monthly Price
                            </th>

                            <th>
                                Rooms
                            </th>

                            <th>
                                Facilities
                            </th>

                            <th>
                                Status
                            </th>

                            <th class="pe-4 text-end">
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($boardings as $boarding)

                            <tr>


                                <!-- IMAGE -->

                                <td class="ps-4">

                                    @if($boarding->image)

                                        <img src="{{ asset('storage/' . $boarding->image) }}"
                                             class="boarding-thumbnail"
                                             alt="{{ $boarding->boarding_name }}">

                                    @else

                                        <div class="no-image-thumbnail">

                                            <i class="bi bi-image"></i>

                                        </div>

                                    @endif

                                </td>



                                <!-- BOARDING NAME -->

                                <td>

                                    <span class="boarding-name">

                                        {{ $boarding->boarding_name }}

                                    </span>

                                </td>



                                <!-- LOCATION -->

                                <td>

                                    <i class="bi bi-geo-alt-fill location-icon me-1"></i>

                                    {{ $boarding->location }}

                                </td>



                                <!-- PRICE -->

                                <td>

                                    <span class="boarding-price">

                                        Rs. {{ number_format($boarding->price, 2) }}

                                    </span>

                                </td>



                                <!-- AVAILABLE ROOMS -->

                                <td>

                                    <span class="room-badge">

                                        <i class="bi bi-door-open-fill me-1"></i>

                                        {{ $boarding->available_rooms }}
                                        Rooms

                                    </span>

                                </td>



                                <!-- FACILITIES -->

                                <td>

                                    @if($boarding->facilities)

                                        <div class="facility-list">

                                            @foreach(explode(',', $boarding->facilities) as $facility)

                                                <span class="badge facility-badge">

                                                    <i class="bi bi-check-circle-fill me-1"></i>

                                                    {{ trim($facility) }}

                                                </span>

                                            @endforeach

                                        </div>

                                    @else

                                        <span class="text-muted small">

                                            No facilities

                                        </span>

                                    @endif

                                </td>



                                <!-- STATUS -->

                                <td>

                                    @if($boarding->status == 'approved')

                                        <span class="status-badge status-approved">

                                            <i class="bi bi-check-circle-fill me-1"></i>

                                            Approved

                                        </span>


                                    @elseif($boarding->status == 'rejected')

                                        <span class="status-badge status-rejected">

                                            <i class="bi bi-x-circle-fill me-1"></i>

                                            Rejected

                                        </span>


                                    @else

                                        <span class="status-badge status-pending">

                                            <i class="bi bi-clock-history me-1"></i>

                                            Pending

                                        </span>

                                    @endif

                                </td>



                                <!-- ACTION -->

                                <td class="pe-4 text-end">

                                    <div class="d-flex justify-content-end align-items-center gap-2 flex-wrap action-buttons">


                                        <!-- VIEW -->

                                        <a href="{{ route('owner.boarding.show', $boarding->id) }}"
                                           class="btn btn-view btn-sm rounded-pill px-3">

                                            <i class="bi bi-eye-fill me-1"></i>

                                            View

                                        </a>



                                      <!-- MANAGE BOARDING -->

                                        <a href="{{ route('owner.boarding.manage', $boarding->id) }}"
                                        class="btn btn-warning btn-sm rounded-pill px-3">

                                            <i class="bi bi-gear-fill me-1"></i>

                                            Manage Boarding

                                        </a>



                                        <!-- DELETE -->

                                        <form action="{{ route('owner.boarding.delete', $boarding->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this boarding place?');">

                                            @csrf
                                            @method('DELETE')


                                            <button type="submit"
                                                    class="btn btn-delete btn-sm rounded-pill px-3">

                                                <i class="bi bi-trash-fill me-1"></i>

                                                Delete

                                            </button>

                                        </form>


                                    </div>

                                </td>

                            </tr>


                        @empty


                            <!-- EMPTY STATE -->

                            <tr>

                                <td colspan="8"
                                    class="text-center py-5">

                                    <div class="text-muted">

                                        <i class="bi bi-buildings empty-state-icon"
                                           style="font-size:48px;">
                                        </i>


                                        <h5 class="mt-3 fw-bold">

                                            No Boarding Places Added Yet

                                        </h5>


                                        <p class="mb-0">

                                            You have not added any boarding places under your account.

                                        </p>


                                        <a href="{{ route('owner.boarding.create') }}"
                                           class="btn btn-add-boarding mt-3 px-4">

                                            <i class="bi bi-plus-circle me-1"></i>

                                            Add Your First Boarding

                                        </a>

                                    </div>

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