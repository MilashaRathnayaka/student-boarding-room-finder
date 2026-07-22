@extends('layouts.auth')

@section('content')

<style>
    body {
        background: #F5FBFB;
        min-height: 100vh;
    }

    /* ========================================
       PAGE SECTION
    ======================================== */

    .selection-section {
        padding: 70px 0;
    }

    .page-title {
        font-size: 38px;
        font-weight: 800;
        color: #0B1F3A;
    }

    .page-subtitle {
        color: #64748B;
        font-size: 17px;
        line-height: 1.7;
    }

    /* ========================================
       REGISTRATION CARD
    ======================================== */

    .register-card {
        background: #FFFFFF;

        border: 1px solid #E2F1F0;
        border-bottom: 4px solid transparent;

        border-radius: 20px;

        padding: 40px 30px;

        height: 100%;

        text-align: center;

        box-shadow:
            0 10px 30px rgba(8, 127, 123, 0.08);

        transition: all 0.3s ease;
    }

    .register-card:hover {
        transform: translateY(-8px);

        border-bottom-color: #0F9D98;

        box-shadow:
            0 18px 40px rgba(8, 127, 123, 0.16);
    }

    /* ========================================
       ICON
    ======================================== */

    .icon-circle {
        width: 85px;
        height: 85px;

        margin: 0 auto 25px;

        border-radius: 50%;

        background: #D9F4F2;

        display: flex;
        align-items: center;
        justify-content: center;

        transition: all 0.3s ease;
    }

    .icon-circle i {
        font-size: 38px;
        color: #087F7B;

        transition: all 0.3s ease;
    }

    .register-card:hover .icon-circle {
        background: linear-gradient(
            135deg,
            #0F9D98,
            #087F7B
        );

        transform: scale(1.08);

        box-shadow:
            0 10px 25px rgba(8, 127, 123, 0.25);
    }

    .register-card:hover .icon-circle i {
        color: #FFFFFF;
    }

    /* ========================================
       CARD CONTENT
    ======================================== */

    .register-card h3 {
        font-size: 24px;
        font-weight: 700;
        color: #0B1F3A;
        margin-bottom: 15px;
    }

    .register-card p {
        color: #64748B;
        line-height: 1.7;
        min-height: 82px;
        margin-bottom: 0;
    }

    /* ========================================
       REGISTER BUTTON
    ======================================== */

    .btn-register-select {
        display: block;
        width: 100%;

        background: linear-gradient(
            135deg,
            #0F9D98,
            #087F7B
        );

        color: #FFFFFF;

        border: none;
        border-radius: 10px;

        padding: 13px 20px;

        font-size: 16px;
        font-weight: 600;

        text-decoration: none;

        transition: all 0.3s ease;
    }

    .btn-register-select:hover {
        background: #066B68;

        color: #FFFFFF;

        transform: translateY(-2px);

        box-shadow:
            0 8px 20px rgba(8, 127, 123, 0.22);
    }

    /* ========================================
       LOGIN LINK
    ======================================== */

    .back-login {
        color: #087F7B;
        font-weight: 700;
        text-decoration: none;
        transition: 0.3s;
    }

    .back-login:hover {
        color: #066B68;
    }

    /* ========================================
       RESPONSIVE
    ======================================== */

    @media (max-width: 768px) {

        .selection-section {
            padding: 40px 0;
        }

        .page-title {
            font-size: 30px;
        }

        .register-card {
            padding: 35px 25px;
        }
    }
</style>


<section class="selection-section">

    <div class="container">


        <!-- ========================================
             PAGE HEADER
        ========================================= -->

        <div class="text-center mb-5">

            <h1 class="page-title">
                Create Your Account
            </h1>

            <p class="page-subtitle mt-2">

                Select your account type to join the
                Student Boarding Finder System

            </p>

        </div>


        <!-- ========================================
             REGISTRATION CARDS
        ========================================= -->

        <div class="row justify-content-center g-4">


            <!-- ========================================
                 STUDENT REGISTRATION
            ========================================= -->

            <div class="col-lg-4 col-md-6">

                <div class="register-card">

                    <div class="icon-circle">

                        <i class="bi bi-mortarboard-fill"></i>

                    </div>

                    <h3>
                        Student Registration
                    </h3>

                    <p>

                        Create a student account to search
                        boarding places, manage bookings,
                        save places, and leave reviews.

                    </p>

                    <a href="{{ route('student.register') }}"
                       class="btn-register-select mt-4">

                        <i class="bi bi-person-plus-fill me-2"></i>

                        Register as Student

                    </a>

                </div>

            </div>


            <!-- ========================================
                 OWNER REGISTRATION
            ========================================= -->

            <div class="col-lg-4 col-md-6">

                <div class="register-card">

                    <div class="icon-circle">

                        <i class="bi bi-house-add-fill"></i>

                    </div>

                    <h3>
                        Boarding Owner Registration
                    </h3>

                    <p>

                        Create an owner account to add
                        boarding places, manage listings,
                        and handle student booking requests.

                    </p>

                    <a href="{{ route('owner.register') }}"
                       class="btn-register-select mt-4">

                        <i class="bi bi-house-door-fill me-2"></i>

                        Register as Owner

                    </a>

                </div>

            </div>

        </div>


        <!-- ========================================
             LOGIN LINK
        ========================================= -->

        <div class="text-center mt-5">

            <span class="text-muted">
                Already have an account?
            </span>

            <a href="{{ route('login') }}"
               class="back-login ms-1">

                Login Here

            </a>

        </div>

    </div>

</section>

@endsection