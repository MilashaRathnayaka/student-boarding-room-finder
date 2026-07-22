@extends('layouts.student')

@section('content')

<style>
/* ==============================
   DASHBOARD COMMON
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
    border: 4px solid #FFFFFF;
    box-shadow: 0 8px 22px rgba(8, 127, 123, 0.20);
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
    box-shadow: 0 10px 28px rgba(8, 127, 123, 0.08) !important;
}

.stat-card:hover {
    transform: translateY(-6px);
    border-color: #0F9D98 !important;
    box-shadow: 0 15px 35px rgba(8, 127, 123, 0.15) !important;
}

.stat-link {
    text-decoration: none;
    color: inherit;
    display: block;
    height: 100%;
}

.stat-link:hover {
    color: inherit;
}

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
   RECENT BOOKING CARD
============================== */

.booking-card {
    border: 1px solid #E2F1F0 !important;
    border-radius: 18px !important;
    background: #FFFFFF;
    box-shadow: 0 10px 28px rgba(8, 127, 123, 0.08) !important;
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

.booking-table {
    margin-bottom: 0;
}

.booking-table thead th {
    background: #D9F4F2;
    color: #0B1F3A;
    border-bottom: none;
    padding: 14px 15px;
    font-weight: 700;
}

.booking-table tbody td {
    padding: 15px;
    vertical-align: middle;
    border-color: #EEF5F4;
}

.booking-table tbody tr {
    transition: background 0.2s ease;
}

.booking-table tbody tr:hover {
    background: #F8FCFC;
}


/* ==============================
   STATUS BADGES
============================== */

.status-badge {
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

    .booking-header {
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
                    {{ session('student_name') }}
                </span>

            </h2>

            <p class="text-muted mb-0">

                Welcome back to your Student Dashboard.
                Find boarding places, manage bookings and update your profile.

            </p>

        </div>


        <img src="https://ui-avatars.com/api/?name={{ urlencode(session('student_name')) }}&background=087F7B&color=ffffff&size=128"
             class="rounded-circle dashboard-avatar"
             width="80"
             height="80"
             alt="Student Profile">

    </div>

</div>



<!-- ==============================
     STATISTICS
============================== -->

<div class="row g-4 mb-4">


    <!-- MY BOOKINGS -->

    <div class="col-lg-3 col-md-6">

        <a href="{{ route('student.bookings') }}"
           class="stat-link">

            <div class="card stat-card">

                <div class="card-body text-center p-4">

                    <div class="stat-icon">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>

                    <h2 class="stat-number mt-2">
                        {{ $bookingCount }}
                    </h2>

                    <p class="stat-label mb-0">
                        My Bookings
                    </p>

                </div>

            </div>

        </a>

    </div>


    <!-- SAVED PLACES -->

    <div class="col-lg-3 col-md-6">

        <a href="{{ route('student.saved.boardings') }}"
           class="stat-link">

            <div class="card stat-card">

                <div class="card-body text-center p-4">

                    <div class="stat-icon">
                        <i class="bi bi-heart-fill"></i>
                    </div>

                    <h2 class="stat-number mt-2">
                        {{ $savedPlacesCount }}
                    </h2>

                    <p class="stat-label mb-0">
                        Saved Places
                    </p>

                </div>

            </div>

        </a>

    </div>


    <!-- REVIEWS -->

    <div class="col-lg-3 col-md-6">

        <a href="{{ route('student.bookings.reviews') }}"
           class="stat-link">

            <div class="card stat-card">

                <div class="card-body text-center p-4">

                    <div class="stat-icon">
                        <i class="bi bi-star-fill"></i>
                    </div>

                    <h2 class="stat-number mt-2">
                        {{ $reviewCount }}
                    </h2>

                    <p class="stat-label mb-0">
                        Reviews
                    </p>

                </div>

            </div>

        </a>

    </div>


    <!-- NOTIFICATIONS -->

    <div class="col-lg-3 col-md-6">

        <a href="{{ route('student.notifications') }}"
           class="stat-link">

            <div class="card stat-card">

                <div class="card-body text-center p-4">

                    <div class="stat-icon">
                        <i class="bi bi-bell-fill"></i>
                    </div>

                    <h2 class="stat-number mt-2">
                        {{ $notificationCount }}
                    </h2>

                    <p class="stat-label mb-0">
                        Notifications
                    </p>

                </div>

            </div>

        </a>

    </div>

</div>



<!-- ==============================
     RECENT BOOKING REQUESTS
============================== -->

<div class="card booking-card mb-4">

    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-4 booking-header">

            <h4 class="fw-bold mb-0 section-title">

                <i class="bi bi-clock-history me-2"
                   style="color:#0F9D98;"></i>

                Recent Booking Requests

            </h4>


            <a href="{{ route('student.bookings') }}"
               class="btn btn-view-all">

                View All

                <i class="bi bi-arrow-right ms-1"></i>

            </a>

        </div>


        <div class="table-responsive">

            <table class="table booking-table align-middle">

                <thead>

                    <tr>
                        <th>Boarding</th>
                        <th>Location</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>

                </thead>


                <tbody>

                    @forelse($recentBookings as $booking)

                        <tr>

                            <td class="fw-semibold">

                                {{ $booking->boarding->boarding_name ?? 'N/A' }}

                            </td>


                            <td>

                                <i class="bi bi-geo-alt-fill me-1"
                                   style="color:#0F9D98;"></i>

                                {{ $booking->boarding->location ?? 'N/A' }}

                            </td>


                            <td>

                                {{ $booking->booking_date }}

                            </td>


                            <td>

                                @if($booking->status == 'pending')

                                    <span class="status-badge status-pending">
                                        Pending
                                    </span>

                                @elseif($booking->status == 'approved')

                                    <span class="status-badge status-approved">
                                        Approved
                                    </span>

                                @elseif($booking->status == 'rejected')

                                    <span class="status-badge status-rejected">
                                        Rejected
                                    </span>

                                @else

                                    <span class="status-badge status-other">
                                        {{ ucfirst($booking->status) }}
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4"
                                class="text-center text-muted py-5">

                                <i class="bi bi-calendar-x fs-2 d-block mb-2"
                                   style="color:#0F9D98;"></i>

                                No booking requests found.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection