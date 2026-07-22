@extends('layouts.owner')

@section('content')

<style>

/* ========================================
   PAGE TITLE
======================================== */

.profile-page-title {
    color: #087F7B;
    font-weight: 800;
}

.profile-page-title i {
    color: #0F9D98;
}


/* ========================================
   MAIN PROFILE CARD
======================================== */

.profile-main-card {
    background: #FFFFFF;
    border: 1px solid #E2F1F0 !important;
    border-radius: 20px !important;
    overflow: hidden;

    box-shadow:
        0 12px 35px rgba(8, 127, 123, 0.10) !important;
}


/* ========================================
   PROFILE COVER
======================================== */

.profile-cover {
    height: 160px;

    background:
        linear-gradient(
            135deg,
            #0F9D98 0%,
            #087F7B 60%,
            #066B68 100%
        );

    position: relative;
}


/* COVER DECORATION */

.profile-cover::before {
    content: "";

    position: absolute;

    width: 220px;
    height: 220px;

    border-radius: 50%;

    background:
        rgba(255, 255, 255, 0.08);

    right: 80px;
    top: -100px;
}

.profile-cover::after {
    content: "";

    position: absolute;

    width: 130px;
    height: 130px;

    border-radius: 50%;

    background:
        rgba(255, 255, 255, 0.06);

    right: 250px;
    bottom: -70px;
}


/* ========================================
   PROFILE HEADER
======================================== */

.profile-header {
    display: flex;
    align-items: center;

    gap: 25px;

    margin-top: -95px;

    position: relative;
    z-index: 2;
}


/* ========================================
   PROFILE PHOTO
======================================== */

.profile-photo-wrapper {
    padding: 6px;

    background: #FFFFFF;

    border-radius: 50%;

    box-shadow:
        0 10px 30px rgba(8, 127, 123, 0.20);
}

.profile-photo {
    width: 160px;
    height: 160px;

    border-radius: 50%;

    object-fit: cover;

    display: block;

    border: 3px solid #D9F4F2;
}


/* ========================================
   PROFILE NAME
======================================== */

.profile-name {
    padding-top: 85px;
}

.profile-name h2 {
    color: #0B1F3A;
}


/* ========================================
   SECTION TITLE
======================================== */

.section-title {
    color: #087F7B;
    font-weight: 800;
}

.section-title i {
    color: #0F9D98;
}


/* ========================================
   INFORMATION BOX
======================================== */

.info-box {
    height: 100%;
    min-height: 88px;

    display: flex;
    align-items: center;

    gap: 15px;

    padding: 18px;

    background: #F8FCFC;

    border: 1px solid #E2F1F0;

    border-radius: 14px;

    transition: all 0.3s ease;
}

.info-box:hover {
    transform: translateY(-3px);

    border-color: #0F9D98;

    background: #FFFFFF;

    box-shadow:
        0 8px 22px rgba(8, 127, 123, 0.12);
}


/* ========================================
   INFORMATION ICON
======================================== */

.info-icon {
    width: 50px;
    height: 50px;

    min-width: 50px;

    display: flex;
    justify-content: center;
    align-items: center;

    background: #D9F4F2;

    color: #087F7B;

    border-radius: 14px;

    font-size: 21px;

    transition: all 0.3s ease;
}

.info-box:hover .info-icon {
    background:
        linear-gradient(
            135deg,
            #0F9D98,
            #087F7B
        );

    color: #FFFFFF;

    transform: scale(1.05);
}


/* ========================================
   INFORMATION TEXT
======================================== */

.info-box small {
    color: #64748B !important;
}

.info-box h6 {
    color: #0B1F3A;
}


/* ========================================
   STATUS BADGES
======================================== */

.status-badge {
    display: inline-block;

    padding: 8px 15px;

    border-radius: 50px;

    font-size: 13px;
    font-weight: 700;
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
   EDIT PROFILE BUTTON
======================================== */

.btn-edit-profile {
    background:
        linear-gradient(
            135deg,
            #0F9D98,
            #087F7B
        );

    color: #FFFFFF;

    border: none;

    border-radius: 50px;

    padding: 11px 35px;

    font-weight: 600;

    text-decoration: none;

    transition: all 0.3s ease;
}

.btn-edit-profile:hover {
    background: #066B68;

    color: #FFFFFF;

    transform: translateY(-2px);

    box-shadow:
        0 8px 20px rgba(8, 127, 123, 0.25);
}


/* ========================================
   DIVIDER
======================================== */

.profile-divider {
    border-color: #DCEBEA;
    opacity: 1;
}


/* ========================================
   MOBILE RESPONSIVE
======================================== */

@media(max-width: 768px) {

    .profile-cover {
        height: 120px;
    }

    .profile-header {
        flex-direction: column;

        text-align: center;

        margin-top: -70px;

        gap: 10px;
    }

    .profile-photo {
        width: 130px;
        height: 130px;
    }

    .profile-name {
        padding-top: 0;
    }

    .info-box {
        min-height: 78px;
    }

    .btn-edit-profile {
        width: 100%;
    }
}

</style>


<div class="container-fluid">


    <!-- ========================================
         PAGE TITLE
    ========================================= -->

    <div class="mb-4">

        <h2 class="profile-page-title mb-1">

            <i class="bi bi-person-circle me-2"></i>

            My Profile

        </h2>


        <p class="text-muted mb-0">

            View and manage your personal information.

        </p>

    </div>



    <!-- ========================================
         SUCCESS MESSAGE
    ========================================= -->

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3 border-0"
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
         PROFILE CARD
    ========================================= -->

    <div class="card profile-main-card">


        <!-- PROFILE COVER -->

        <div class="profile-cover"></div>



        <div class="card-body p-4 p-lg-5">


            <!-- ========================================
                 PROFILE HEADER
            ========================================= -->

            <div class="profile-header">


                <!-- PROFILE PHOTO -->

                <div class="profile-photo-wrapper">

                    @if($owner->profile_image)

                        <img src="{{ asset('storage/' . $owner->profile_image) }}"
                             class="profile-photo"
                             alt="{{ $owner->full_name }}">

                    @else

                        <img src="https://ui-avatars.com/api/?name={{ urlencode($owner->full_name) }}&background=087F7B&color=ffffff&size=300"
                             class="profile-photo"
                             alt="{{ $owner->full_name }}">

                    @endif

                </div>



                <!-- OWNER DETAILS -->

                <div class="profile-name">

                    <h2 class="fw-bold mb-1">

                        {{ $owner->full_name }}

                    </h2>


                    <p class="text-muted mb-2">

                        <i class="bi bi-house-door-fill me-1"
                           style="color:#0F9D98;"></i>

                        Boarding Owner

                    </p>



                    <!-- STATUS -->

                    @if($owner->status == 'approved')

                        <span class="status-badge status-approved">

                            <i class="bi bi-patch-check-fill me-1"></i>

                            Approved Owner

                        </span>


                    @elseif($owner->status == 'rejected')

                        <span class="status-badge status-rejected">

                            <i class="bi bi-x-circle-fill me-1"></i>

                            Rejected

                        </span>


                    @else

                        <span class="status-badge status-pending">

                            <i class="bi bi-clock-history me-1"></i>

                            Pending Approval

                        </span>

                    @endif

                </div>

            </div>



            <hr class="my-5 profile-divider">



            <!-- ========================================
                 PERSONAL INFORMATION
            ========================================= -->

            <div class="mb-4">


                <h4 class="section-title mb-4">

                    <i class="bi bi-person-vcard-fill me-2"></i>

                    Personal Information

                </h4>



                <div class="row g-4">


                    <!-- FULL NAME -->

                    <div class="col-md-6">

                        <div class="info-box">

                            <div class="info-icon">

                                <i class="bi bi-person-fill"></i>

                            </div>


                            <div>

                                <small>
                                    Full Name
                                </small>

                                <h6 class="fw-bold mb-0 mt-1">

                                    {{ $owner->full_name }}

                                </h6>

                            </div>

                        </div>

                    </div>



                    <!-- EMAIL -->

                    <div class="col-md-6">

                        <div class="info-box">

                            <div class="info-icon">

                                <i class="bi bi-envelope-fill"></i>

                            </div>


                            <div>

                                <small>
                                    Email Address
                                </small>

                                <h6 class="fw-bold mb-0 mt-1">

                                    {{ $owner->email }}

                                </h6>

                            </div>

                        </div>

                    </div>



                    <!-- PHONE -->

                    <div class="col-md-6">

                        <div class="info-box">

                            <div class="info-icon">

                                <i class="bi bi-telephone-fill"></i>

                            </div>


                            <div>

                                <small>
                                    Phone Number
                                </small>

                                <h6 class="fw-bold mb-0 mt-1">

                                    {{ $owner->phone }}

                                </h6>

                            </div>

                        </div>

                    </div>



                    <!-- NIC -->

                    <div class="col-md-6">

                        <div class="info-box">

                            <div class="info-icon">

                                <i class="bi bi-card-heading"></i>

                            </div>


                            <div>

                                <small>
                                    NIC Number
                                </small>

                                <h6 class="fw-bold mb-0 mt-1">

                                    {{ $owner->nic }}

                                </h6>

                            </div>

                        </div>

                    </div>



                    <!-- USERNAME -->

                    <div class="col-md-6">

                        <div class="info-box">

                            <div class="info-icon">

                                <i class="bi bi-person-badge-fill"></i>

                            </div>


                            <div>

                                <small>
                                    Username
                                </small>

                                <h6 class="fw-bold mb-0 mt-1">

                                    {{ $owner->username }}

                                </h6>

                            </div>

                        </div>

                    </div>



                    <!-- ACCOUNT STATUS -->

                    <div class="col-md-6">

                        <div class="info-box">

                            <div class="info-icon">

                                <i class="bi bi-shield-check"></i>

                            </div>


                            <div>

                                <small>
                                    Account Status
                                </small>

                                <h6 class="fw-bold mb-0 mt-1 text-capitalize">

                                    {{ $owner->status }}

                                </h6>

                            </div>

                        </div>

                    </div>



                    <!-- ADDRESS -->

                    <div class="col-12">

                        <div class="info-box">

                            <div class="info-icon">

                                <i class="bi bi-geo-alt-fill"></i>

                            </div>


                            <div>

                                <small>
                                    Address
                                </small>

                                <h6 class="fw-bold mb-0 mt-1">

                                    {{ $owner->address }}

                                </h6>

                            </div>

                        </div>

                    </div>


                </div>

            </div>



            <hr class="my-5 profile-divider">



            <!-- ========================================
                 EDIT PROFILE BUTTON
            ========================================= -->

            <div class="text-center">

                <a href="{{ route('owner.profile.edit') }}"
                   class="btn btn-edit-profile">

                    <i class="bi bi-pencil-square me-2"></i>

                    Edit Profile

                </a>

            </div>


        </div>

    </div>

</div>

@endsection