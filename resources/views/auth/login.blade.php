@extends('layouts.auth')

@section('content')

<style>

body {
    background: #F5FBFB;
    min-height: 100vh;
}


/* ========================================
   PORTAL CONTAINER
======================================== */

.portal-container {
    padding-top: 5rem;
    padding-bottom: 5rem;
}


.portal-title-area {
    margin-bottom: 4rem;
}


.portal-title-area h1 {
    color: #0B1F3A !important;
}


.portal-title-area p {
    color: #64748B !important;
}


/* ========================================
   PORTAL CARD
======================================== */

.portal-card {
    border: 1px solid #E2F1F0;

    border-radius: 20px;

    box-shadow:
        0 10px 30px rgba(8, 127, 123, 0.08);

    background: #FFFFFF;

    transition: all 0.3s ease;

    cursor: pointer;

    overflow: hidden;

    height: 100%;

    position: relative;
}


.portal-card::after {
    content: "";

    position: absolute;

    left: 50%;
    bottom: 0;

    width: 0;
    height: 4px;

    background: #0F9D98;

    transform: translateX(-50%);

    transition: width 0.3s ease;
}


.portal-card:hover {
    transform: translateY(-8px);

    box-shadow:
        0 16px 38px rgba(8, 127, 123, 0.16);
}


.portal-card:hover::after {
    width: 75%;
}


/* ========================================
   PORTAL ICON
======================================== */

.portal-icon {
    width: 80px;
    height: 80px;

    background: #D9F4F2;

    color: #087F7B;

    border-radius: 50%;

    display: flex;
    align-items: center;
    justify-content: center;

    margin: 2rem auto 1.5rem;

    transition: all 0.3s ease;
}


.portal-card:hover .portal-icon {
    background: linear-gradient(
        135deg,
        #0F9D98,
        #087F7B
    );

    color: #FFFFFF;

    transform: scale(1.1);

    box-shadow:
        0 10px 25px rgba(8, 127, 123, 0.25);
}


.portal-icon i {
    font-size: 36px;
}


/* ========================================
   CARD CONTENT
======================================== */

.portal-card h4 {
    color: #0B1F3A !important;
}


.portal-card p {
    color: #64748B !important;

    line-height: 1.7;
}


/* ========================================
   PORTAL BUTTON
======================================== */

.btn-portal {
    background: linear-gradient(
        135deg,
        #0F9D98,
        #087F7B
    );

    color: #FFFFFF;

    border: none;

    border-radius: 10px;

    font-weight: 600;

    padding: 11px 20px;

    transition: all 0.3s ease;
}


.btn-portal:hover {
    background: #066B68;

    color: #FFFFFF;

    transform: translateY(-2px);

    box-shadow:
        0 8px 20px rgba(8, 127, 123, 0.22);
}


/* ========================================
   PORTAL LINK
======================================== */

.portal-link {
    text-decoration: none;

    color: inherit;

    display: block;

    height: 100%;
}


.portal-link:hover {
    color: inherit;
}


/* ========================================
   RESPONSIVE
======================================== */

@media(max-width: 991px) {

    .portal-container {
        padding-top: 4rem;
        padding-bottom: 4rem;
    }


    .portal-title-area {
        margin-bottom: 3rem;
    }

}


@media(max-width: 576px) {

    .portal-container {
        padding-top: 3rem;
        padding-bottom: 3rem;
    }


    .portal-title-area {
        margin-bottom: 2.5rem;
    }


    .portal-title-area h1 {
        font-size: 30px;
    }


    .portal-icon {
        width: 72px;
        height: 72px;
    }


    .portal-icon i {
        font-size: 31px;
    }

}

</style>


<div class="container portal-container">


    <!-- ========================================
         PAGE TITLE
    ========================================= -->

    <div class="row justify-content-center portal-title-area">

        <div class="col-md-8 text-center">

            <h1 class="fw-bold mb-2">

                Welcome to Student Boarding Portal

            </h1>


            <p class="fs-5">

                Select your role to access your personalized
                dashboard and portal services

            </p>

        </div>

    </div>



    <!-- ========================================
         NOTIFICATIONS
    ========================================= -->

    <div class="row justify-content-center mb-4">

        <div class="col-md-10 col-lg-8">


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


            @if(session('error'))

                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3">

                    <i class="bi bi-exclamation-triangle-fill me-2"></i>

                    {{ session('error') }}


                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>

                </div>

            @endif


        </div>

    </div>



    <!-- ========================================
         PORTAL CARDS
    ========================================= -->

    <div class="row justify-content-center g-4">


        <!-- ========================================
             STUDENT CARD
        ========================================= -->

        <div class="col-lg-4 col-md-6">


            <a href="{{ route(
                    'student.login',
                    request()->filled('boarding_id')
                        ? ['boarding_id' => request('boarding_id')]
                        : []
                ) }}"
               class="portal-link">


                <div class="card portal-card text-center p-4">


                    <div class="portal-icon">

                        <i class="bi bi-mortarboard-fill"></i>

                    </div>


                    <div class="card-body p-0">


                        <h4 class="fw-bold mb-3">

                            Student Portal

                        </h4>


                        <p class="mb-4 px-2">

                            Find and book suitable boarding places,
                            manage your booking requests, save places,
                            and share reviews.

                        </p>


                        <span class="btn btn-portal w-100">

                            <i class="bi bi-box-arrow-in-right me-2"></i>

                            Login as Student

                        </span>


                    </div>

                </div>


            </a>

        </div>



        <!-- ========================================
             OWNER CARD
        ========================================= -->

        <div class="col-lg-4 col-md-6">


            <a href="{{ route('owner.login') }}"
               class="portal-link">


                <div class="card portal-card text-center p-4">


                    <div class="portal-icon">

                        <i class="bi bi-house-door-fill"></i>

                    </div>


                    <div class="card-body p-0">


                        <h4 class="fw-bold mb-3">

                            Boarding Owner

                        </h4>


                        <p class="mb-4 px-2">

                            Add boarding properties,
                            manage your listings,
                            and handle booking requests
                            from students.

                        </p>


                        <span class="btn btn-portal w-100">

                            <i class="bi bi-box-arrow-in-right me-2"></i>

                            Login as Owner

                        </span>


                    </div>

                </div>


            </a>

        </div>



        <!-- ========================================
             ADMIN CARD
        ========================================= -->

        <div class="col-lg-4 col-md-6">


            <a href="{{ route('admin.login') }}"
               class="portal-link">


                <div class="card portal-card text-center p-4">


                    <div class="portal-icon">

                        <i class="bi bi-shield-lock-fill"></i>

                    </div>


                    <div class="card-body p-0">


                        <h4 class="fw-bold mb-3">

                            Admin Portal

                        </h4>


                        <p class="mb-4 px-2">

                            Manage students and owners,
                            approve boarding listings,
                            manage bookings and contact messages.

                        </p>


                        <span class="btn btn-portal w-100">

                            <i class="bi bi-box-arrow-in-right me-2"></i>

                            Login as Admin

                        </span>


                    </div>

                </div>


            </a>

        </div>


    </div>

</div>



<script>

/* ========================================
   AUTO HIDE ALERTS
======================================== */

setTimeout(function() {

    document
        .querySelectorAll('.alert')
        .forEach(function(alert) {

            let bsAlert =
                bootstrap.Alert.getOrCreateInstance(alert);

            bsAlert.close();

        });

}, 4000);

</script>

@endsection