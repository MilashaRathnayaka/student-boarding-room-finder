@extends('layouts.owner')

@section('content')

<style>
/* ==============================
   COMMON DASHBOARD CARDS
============================== */

.dashboard-card {
    border: 1px solid #E2F1F0 !important;
    border-radius: 18px !important;
    background: #FFFFFF;
    box-shadow: 0 10px 28px rgba(8, 127, 123, 0.08) !important;
}


/* ==============================
   WELCOME CARD
============================== */

.welcome-card {
    background: linear-gradient(
        135deg,
        #FFFFFF 0%,
        #F5FBFB 60%,
        #D9F4F2 100%
    );

    overflow: hidden;
}

.welcome-title {
    color: #0B1F3A;
}

.welcome-name {
    color: #087F7B;
}

.dashboard-avatar {
    width: 80px;
    height: 80px;

    object-fit: cover;

    border: 4px solid #FFFFFF;

    box-shadow:
        0 8px 22px rgba(8, 127, 123, 0.20);
}


/* ==============================
   STATISTIC CARDS
============================== */

.stat-card {
    border: 1px solid #E2F1F0 !important;

    border-radius: 18px !important;

    background: #FFFFFF;

    height: 100%;

    transition: all 0.3s ease;

    box-shadow:
        0 10px 28px rgba(8, 127, 123, 0.08) !important;
}

.stat-card:hover {
    transform: translateY(-6px);

    border-color: #0F9D98 !important;

    box-shadow:
        0 15px 35px rgba(8, 127, 123, 0.15) !important;
}


/* ==============================
   STATISTIC ICON
============================== */

.stat-icon {
    width: 65px;
    height: 65px;

    margin: 0 auto 15px;

    border-radius: 18px;

    background: #D9F4F2;

    color: #087F7B;

    display: flex;
    justify-content: center;
    align-items: center;

    font-size: 29px;

    transition: all 0.3s ease;
}

.stat-card:hover .stat-icon {
    background: linear-gradient(
        135deg,
        #0F9D98,
        #087F7B
    );

    color: #FFFFFF;

    transform: scale(1.07);
}

.stat-number {
    color: #087F7B;
    font-weight: 800;
}

.stat-label {
    color: #64748B;
}


/* ==============================
   BOARDING CARD
============================== */

.boarding-card {
    border: 1px solid #E2F1F0 !important;

    border-radius: 18px !important;

    background: #FFFFFF;

    box-shadow:
        0 10px 28px rgba(8, 127, 123, 0.08) !important;

    overflow: hidden;
}

.section-title {
    color: #0B1F3A;
}


/* ==============================
   VIEW ALL BUTTON
============================== */

.btn-view-all {
    border: 2px solid #087F7B;

    color: #087F7B;

    background: #FFFFFF;

    border-radius: 50px;

    padding: 7px 20px;

    font-weight: 600;

    text-decoration: none;

    transition: all 0.3s ease;
}

.btn-view-all:hover {
    background: #087F7B;

    color: #FFFFFF;

    border-color: #087F7B;
}


/* ==============================
   TABLE
============================== */

.boarding-table {
    margin-bottom: 0;
}

.boarding-table thead th {
    background: #D9F4F2;

    color: #0B1F3A;

    border-bottom: none;

    padding: 14px 15px;

    font-weight: 700;
}

.boarding-table tbody td {
    padding: 15px;

    vertical-align: middle;

    border-color: #EEF5F4;
}

.boarding-table tbody tr {
    transition: background 0.2s ease;
}

.boarding-table tbody tr:hover {
    background: #F8FCFC;
}


/* ==============================
   STATUS BADGES
============================== */

.status-badge {
    display: inline-block;

    padding: 7px 13px;

    border-radius: 50px;

    font-size: 12px;

    font-weight: 700;
}

.status-pending {
    background: #FFF3CD;
    color: #856404;
}

.status-approved {
    background: #D9F4F2;
    color: #087F7B;
}

.status-rejected {
    background: #F8D7DA;
    color: #842029;
}

.status-other {
    background: #E9ECEF;
    color: #495057;
}


/* ==============================
   EMPTY STATE
============================== */

.empty-icon {
    color: #0F9D98;
}


/* ==============================
   RESPONSIVE
============================== */

@media (max-width: 768px) {

    .welcome-content {
        flex-direction: column;

        align-items: flex-start !important;

        gap: 20px;
    }

    .dashboard-avatar {
        width: 70px;
        height: 70px;
    }

    .boarding-header {
        flex-direction: column;

        align-items: flex-start !important;

        gap: 15px;
    }
}

</style>


<!-- ==============================
     WELCOME CARD
============================== -->

<div class="card dashboard-card welcome-card mb-4">

    <div class="card-body p-4 d-flex justify-content-between align-items-center welcome-content">

        <div>

            <h2 class="fw-bold mb-2 welcome-title">

                Welcome,

                <span class="welcome-name">

                    {{ session('owner_name') }}

                </span>

            </h2>


            <p class="text-muted mb-0">

                Welcome back to your Owner Dashboard.
                Manage your boarding places, view requests
                and update your profile.

            </p>

        </div>


        <img
            src="https://ui-avatars.com/api/?name={{ urlencode(session('owner_name')) }}&background=087F7B&color=ffffff&size=128"
            class="rounded-circle dashboard-avatar"
            width="80"
            height="80"
            alt="Owner Profile">

    </div>

</div>



<!-- ==============================
     STATISTICS
============================== -->

<div class="row g-4 mb-4">


    <!-- TOTAL BOARDINGS -->

    <div class="col-lg-3 col-md-6">

        <div class="card stat-card">

            <div class="card-body text-center p-4">

                <div class="stat-icon">

                    <i class="bi bi-house-fill"></i>

                </div>


                <h2 class="stat-number mt-2">

                    {{ $totalBoardings }}

                </h2>


                <p class="stat-label mb-0">

                    Total Boardings

                </p>

            </div>

        </div>

    </div>



    <!-- PENDING BOARDINGS -->

    <div class="col-lg-3 col-md-6">

        <div class="card stat-card">

            <div class="card-body text-center p-4">

                <div class="stat-icon">

                    <i class="bi bi-hourglass-split"></i>

                </div>


                <h2 class="stat-number mt-2">

                    {{ $pendingBoardings }}

                </h2>


                <p class="stat-label mb-0">

                    Pending Boardings

                </p>

            </div>

        </div>

    </div>



    <!-- APPROVED BOARDINGS -->

    <div class="col-lg-3 col-md-6">

        <div class="card stat-card">

            <div class="card-body text-center p-4">

                <div class="stat-icon">

                    <i class="bi bi-check-circle-fill"></i>

                </div>


                <h2 class="stat-number mt-2">

                    {{ $approvedBoardings }}

                </h2>


                <p class="stat-label mb-0">

                    Approved Boardings

                </p>

            </div>

        </div>

    </div>



    <!-- REJECTED BOARDINGS -->

    <div class="col-lg-3 col-md-6">

        <div class="card stat-card">

            <div class="card-body text-center p-4">

                <div class="stat-icon">

                    <i class="bi bi-x-circle-fill"></i>

                </div>


                <h2 class="stat-number mt-2">

                    {{ $rejectedBoardings }}

                </h2>


                <p class="stat-label mb-0">

                    Rejected Boardings

                </p>

            </div>

        </div>

    </div>

</div>



<!-- ==============================
     RECENT BOARDINGS
============================== -->

<div class="card boarding-card mb-4">

    <div class="card-body p-4">


        <!-- HEADER -->

        <div class="d-flex justify-content-between align-items-center mb-4 boarding-header">

            <h4 class="fw-bold mb-0 section-title">

                <i class="bi bi-house-check-fill me-2"
                   style="color:#0F9D98;"></i>

                Recent Boardings

            </h4>


            <a href="{{ route('owner.boardings') }}"
               class="btn btn-view-all">

                View All

                <i class="bi bi-arrow-right ms-1"></i>

            </a>

        </div>



        <!-- TABLE -->

        <div class="table-responsive">

            <table class="table boarding-table align-middle">

                <thead>

                    <tr>

                        <th>
                            Boarding Name
                        </th>

                        <th>
                            Location
                        </th>

                        <th>
                            Price
                        </th>

                        <th>
                            Status
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($recentBoardings as $boarding)

                        <tr>


                            <!-- BOARDING NAME -->

                            <td class="fw-semibold">

                                <i class="bi bi-house-door me-1"
                                   style="color:#0F9D98;"></i>

                                {{ $boarding->boarding_name }}

                            </td>


                            <!-- LOCATION -->

                            <td>

                                <i class="bi bi-geo-alt-fill me-1"
                                   style="color:#0F9D98;"></i>

                                {{ $boarding->location }}

                            </td>


                            <!-- PRICE -->

                            <td class="fw-semibold">

                                Rs. {{ number_format($boarding->price, 2) }}

                            </td>


                            <!-- STATUS -->

                            <td>

                                @if($boarding->status == 'pending')

                                    <span class="status-badge status-pending">

                                        Pending

                                    </span>


                                @elseif($boarding->status == 'approved')

                                    <span class="status-badge status-approved">

                                        Approved

                                    </span>


                                @elseif($boarding->status == 'rejected')

                                    <span class="status-badge status-rejected">

                                        Rejected

                                    </span>


                                @else

                                    <span class="status-badge status-other">

                                        {{ ucfirst($boarding->status) }}

                                    </span>

                                @endif

                            </td>

                        </tr>


                    @empty


                        <tr>

                            <td colspan="4"
                                class="text-center text-muted py-5">

                                <i class="bi bi-house-x fs-1 d-block mb-2 empty-icon"></i>

                                No boardings added yet.

                            </td>

                        </tr>


                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection