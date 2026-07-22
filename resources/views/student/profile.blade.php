@extends('layouts.student')

@section('content')

<style>
/* ========================================
   PAGE
======================================== */

.profile-page {
    padding: 10px 0 30px;
}


/* ========================================
   PAGE HEADER
======================================== */

.profile-page-title {
    color: #087F7B;
    font-weight: 800;
}

.profile-page-title i {
    color: #0F9D98;
}


/* ========================================
   EDIT PROFILE BUTTON
======================================== */

.btn-edit-profile {
    background: linear-gradient(
        135deg,
        #0F9D98,
        #087F7B
    );

    color: #FFFFFF;

    border: none;
    border-radius: 10px;

    padding: 11px 24px;

    font-weight: 600;

    transition: all 0.3s ease;
}

.btn-edit-profile:hover {
    background: #066B68;
    color: #FFFFFF;

    transform: translateY(-2px);

    box-shadow:
        0 8px 20px rgba(8, 127, 123, 0.22);
}


/* ========================================
   MAIN PROFILE CARD
======================================== */

.profile-main-card {
    background: #FFFFFF;

    border: 1px solid #E2F1F0 !important;

    border-radius: 20px !important;

    box-shadow:
        0 12px 35px rgba(8, 127, 123, 0.10) !important;

    overflow: hidden;
}


/* ========================================
   PROFILE IMAGE
======================================== */

.profile-image {
    width: 170px;
    height: 170px;

    border-radius: 50%;

    object-fit: cover;

    border: 5px solid #0F9D98;

    padding: 4px;

    background: #FFFFFF;

    box-shadow:
        0 10px 30px rgba(8, 127, 123, 0.22);
}


/* ========================================
   STUDENT ROLE
======================================== */

.student-role {
    color: #64748B;
}

.student-role i {
    color: #0F9D98;
}


/* ========================================
   PROFILE DETAIL CARDS
======================================== */

.profile-detail-card {
    display: flex;
    align-items: center;

    gap: 15px;

    background: #F8FCFC;

    padding: 20px;

    border-radius: 15px;

    border: 1px solid #E2F1F0;

    height: 100%;

    transition: all 0.3s ease;
}

.profile-detail-card:hover {
    transform: translateY(-3px);

    border-color: #0F9D98;

    background: #FFFFFF;

    box-shadow:
        0 8px 22px rgba(8, 127, 123, 0.12);
}


/* ========================================
   DETAIL ICON
======================================== */

.detail-icon {
    width: 50px;
    height: 50px;

    min-width: 50px;

    border-radius: 14px;

    background: #D9F4F2;

    color: #087F7B;

    display: flex;
    justify-content: center;
    align-items: center;

    font-size: 21px;

    transition: all 0.3s ease;
}

.profile-detail-card:hover .detail-icon {
    background: linear-gradient(
        135deg,
        #0F9D98,
        #087F7B
    );

    color: #FFFFFF;

    transform: scale(1.05);
}


/* ========================================
   CHANGE PASSWORD BUTTON
======================================== */

.btn-change-password {
    color: #087F7B;

    border: 2px solid #087F7B;

    border-radius: 10px;

    padding: 10px 30px;

    font-weight: 600;

    background: #FFFFFF;

    transition: all 0.3s ease;
}

.btn-change-password:hover {
    background: #087F7B;

    color: #FFFFFF;

    border-color: #087F7B;

    transform: translateY(-2px);

    box-shadow:
        0 8px 20px rgba(8, 127, 123, 0.20);
}


/* ========================================
   RESPONSIVE
======================================== */

@media(max-width: 768px) {

    .profile-header {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 18px;
    }

    .btn-edit-profile {
        width: 100%;
        text-align: center;
    }

    .profile-main-card .card-body {
        padding: 30px 20px !important;
    }

    .profile-image {
        width: 140px;
        height: 140px;
    }
}

</style>


<div class="container py-4 profile-page">


    <!-- ========================================
         HEADER
    ========================================= -->

    <div class="d-flex justify-content-between align-items-center mb-4 profile-header">

        <div>

            <h3 class="profile-page-title mb-1">

                <i class="bi bi-person-circle me-2"></i>

                My Profile

            </h3>

            <p class="text-muted mb-0">

                View your personal information and account details.

            </p>

        </div>


        <a href="{{ route('student.profile.edit') }}"
           class="btn btn-edit-profile">

            <i class="bi bi-pencil-square me-2"></i>

            Edit Profile

        </a>

    </div>



    <!-- ========================================
         SUCCESS MESSAGE
    ========================================= -->

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3">

            <i class="bi bi-check-circle-fill me-2"></i>

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif



    <!-- ========================================
         PROFILE CARD
    ========================================= -->

    <div class="card profile-main-card">

        <div class="card-body p-5">


            <!-- ========================================
                 PROFILE IMAGE
            ========================================= -->

            <div class="text-center mb-5">


                @if($student->profile_image)

                    <img src="{{ asset($student->profile_image) }}"
                         class="profile-image"
                         alt="Student Profile Image">

                @else

                    <img src="https://ui-avatars.com/api/?name={{ urlencode($student->full_name) }}&background=087F7B&color=ffffff&size=300"
                         class="profile-image"
                         alt="Student Profile Image">

                @endif


                <h3 class="fw-bold mt-4 mb-1">

                    {{ $student->full_name }}

                </h3>


                <p class="student-role mb-0">

                    <i class="bi bi-mortarboard-fill me-1"></i>

                    Student

                </p>


            </div>



            <!-- ========================================
                 PROFILE DETAILS
            ========================================= -->

            <div class="row g-4">


                <!-- FULL NAME -->

                <div class="col-md-6">

                    <div class="profile-detail-card">

                        <div class="detail-icon">

                            <i class="bi bi-person-fill"></i>

                        </div>

                        <div>

                            <small class="text-muted">

                                Full Name

                            </small>

                            <h6 class="fw-bold mb-0 mt-1">

                                {{ $student->full_name }}

                            </h6>

                        </div>

                    </div>

                </div>



                <!-- EMAIL -->

                <div class="col-md-6">

                    <div class="profile-detail-card">

                        <div class="detail-icon">

                            <i class="bi bi-envelope-fill"></i>

                        </div>

                        <div>

                            <small class="text-muted">

                                Email Address

                            </small>

                            <h6 class="fw-bold mb-0 mt-1">

                                {{ $student->email }}

                            </h6>

                        </div>

                    </div>

                </div>



                <!-- PHONE -->

                <div class="col-md-6">

                    <div class="profile-detail-card">

                        <div class="detail-icon">

                            <i class="bi bi-telephone-fill"></i>

                        </div>

                        <div>

                            <small class="text-muted">

                                Phone Number

                            </small>

                            <h6 class="fw-bold mb-0 mt-1">

                                {{ $student->phone }}

                            </h6>

                        </div>

                    </div>

                </div>



                <!-- UNIVERSITY -->

                <div class="col-md-6">

                    <div class="profile-detail-card">

                        <div class="detail-icon">

                            <i class="bi bi-building-fill"></i>

                        </div>

                        <div>

                            <small class="text-muted">

                                University / Institute

                            </small>

                            <h6 class="fw-bold mb-0 mt-1">

                                {{ $student->university }}

                            </h6>

                        </div>

                    </div>

                </div>



                <!-- COURSE -->

                <div class="col-md-6">

                    <div class="profile-detail-card">

                        <div class="detail-icon">

                            <i class="bi bi-book-fill"></i>

                        </div>

                        <div>

                            <small class="text-muted">

                                Course / Department

                            </small>

                            <h6 class="fw-bold mb-0 mt-1">

                                {{ $student->course }}

                            </h6>

                        </div>

                    </div>

                </div>



                <!-- ADDRESS -->

                <div class="col-md-6">

                    <div class="profile-detail-card">

                        <div class="detail-icon">

                            <i class="bi bi-geo-alt-fill"></i>

                        </div>

                        <div>

                            <small class="text-muted">

                                Current Address

                            </small>

                            <h6 class="fw-bold mb-0 mt-1">

                                {{ $student->address }}

                            </h6>

                        </div>

                    </div>

                </div>


            </div>



            <!-- ========================================
                 CHANGE PASSWORD BUTTON
            ========================================= -->

            <div class="text-center mt-5">

                <a href="{{ route('student.change.password') }}"
                   class="btn btn-change-password px-5">

                    <i class="bi bi-key-fill me-2"></i>

                    Change Password

                </a>

            </div>


        </div>

    </div>

</div>

@endsection