<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Student Boarding Finder System
    </title>


    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">


    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">


<style>



    :root {
        --dark-teal: #087F7B;
        --primary-teal: #0F9D98;
        --hover-teal: #066B68;
        --light-teal: #D9F4F2;
        --page-bg: #F5FBFB;
        --navy: #0B1F3A;
        --white: #FFFFFF;
        --muted: #64748B;
    }


    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family:Arial, Helvetica, sans-serif;
    }


    body {
        background: var(--page-bg);
        color: var(--navy);
    }


    /* ==================================
                    NAVBAR
    ================================== */

    .navbar {
        background: linear-gradient(
            135deg,
            var(--dark-teal),
            var(--hover-teal)
        );

        padding: 15px 40px;

        box-shadow:
            0 5px 20px rgba(8, 127, 123, 0.18);
    }


    .navbar .container {
        max-width: 1380px;
    }


    /* ==================================
                    BRAND
    ================================== */

    .navbar-brand {
        display: flex;
        align-items: center;

        font-size: 25px;
        font-weight: 700;

        color: var(--white) !important;

        transition: all 0.3s ease;
    }


    .navbar-brand:hover {
        color: var(--light-teal) !important;
    }


    .navbar-brand i {
        display: inline-flex;

        align-items: center;
        justify-content: center;

        width: 45px;
        height: 45px;

        margin-right: 12px;

        border-radius: 50%;

        background: var(--primary-teal);

        color: var(--white);

        font-size: 23px;

        box-shadow:
            0 6px 15px rgba(0, 0, 0, 0.12);
    }


    /* ==================================
                NAVIGATION LINKS
    ================================== */

    .navbar-nav {
        gap: 8px;
    }


    .navbar-nav .nav-link {
        color: rgba(255, 255, 255, 0.90) !important;

        font-size: 16px;
        font-weight: 600;

        margin: 0 8px;

        padding: 10px 8px !important;

        position: relative;

        transition: all 0.3s ease;
    }


    .navbar-nav .nav-link::after {
        content: "";

        position: absolute;

        left: 50%;
        bottom: 1px;

        width: 0;
        height: 3px;

        transform: translateX(-50%);

        background: #7FE0DC;

        border-radius: 10px;

        transition: width 0.3s ease;
    }


    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-link.active {
        color: #FFFFFF !important;
    }


    .navbar-nav .nav-link:hover::after,
    .navbar-nav .nav-link.active::after {
        width: 70%;
    }


    /* ==================================
                AUTH BUTTON AREA
    ================================== */

    .auth-buttons {
        gap: 10px;
    }


    .btn-login,
    .btn-register {
        display: inline-flex;

        align-items: center;
        justify-content: center;

        gap: 5px;

        min-height: 46px;

        padding: 10px 24px;

        border-radius: 10px;

        font-size: 15px;
        font-weight: 600;

        text-decoration: none;

        white-space: nowrap;

        transition: all 0.3s ease;
    }


    /* ==================================
                LOGIN BUTTON
    ================================== */

    .btn-login {
        min-width: 125px;

        border: 2px solid rgba(255, 255, 255, 0.90);

        color: var(--white);

        background: transparent;
    }


    .btn-login:hover {
        background: var(--white);

        color: var(--dark-teal);

        border-color: var(--white);

        transform: translateY(-2px);

        box-shadow:
            0 8px 20px rgba(0, 0, 0, 0.14);
    }


    /* ==================================
                SIGN UP BUTTON
    ================================== */

    .btn-register {
        min-width: 145px;

        background: var(--white);

        color: var(--dark-teal);

        border: 2px solid var(--white);
    }


    .btn-register:hover {
        background: var(--light-teal);

        color: var(--hover-teal);

        border-color: var(--light-teal);

        transform: translateY(-2px);

        box-shadow:
            0 8px 20px rgba(0, 0, 0, 0.14);
    }


    /* ==================================
                    DROPDOWN
    ================================== */

    .dropdown-menu {
        border: none;

        border-radius: 15px;

        box-shadow:
            0 12px 30px rgba(11, 31, 58, 0.15);

        padding: 8px;

        min-width: 220px;
    }


    .dropdown-item {
        padding: 12px 20px;

        border-radius: 10px;

        color: var(--navy);

        font-weight: 500;

        transition: all 0.3s ease;
    }


    .dropdown-item:hover {
        background: var(--light-teal);

        color: var(--dark-teal);

        padding-left: 24px;
    }


    .dropdown-item i {
        color: var(--primary-teal);

        margin-right: 8px;
    }


    /* ==================================
                SECTION TITLE
    ================================== */

    .section-title {
        text-align: center;

        margin-bottom: 50px;
    }


    .section-title h2 {
        font-size: 40px;

        font-weight: 700;

        color: var(--navy);
    }


    .section-title p {
        font-size: 18px;

        color: var(--muted);
    }


    /* ==================================
                ICON CIRCLES
    ================================== */

    .icon-circle,
    .service-icon {
        width: 80px;
        height: 80px;

        margin: auto;

        background: var(--light-teal);

        border-radius: 50%;

        display: flex;

        justify-content: center;
        align-items: center;

        transition: all 0.35s ease;
    }


    .icon-circle i,
    .service-icon i {
        font-size: 34px;

        color: var(--dark-teal);

        transition: all 0.35s ease;
    }


    /* ==================================
                    CARDS
    ================================== */

    .card {
        position: relative;

        overflow: hidden;

        border:
            1px solid rgba(15, 157, 152, 0.08) !important;

        border-radius: 20px;

        background: var(--white);

        transition:
            transform 0.35s ease,
            box-shadow 0.35s ease,
            border-color 0.35s ease;

        box-shadow:
            0 10px 25px rgba(11, 31, 58, 0.08);
    }


    /*
        Bottom teal line
        normal state = hidden
    */

    .card::after {
        content: "";

        position: absolute;

        left: 50%;
        bottom: 0;

        transform: translateX(-50%);

        width: 0;
        height: 4px;

        background: linear-gradient(
            90deg,
            var(--primary-teal),
            var(--dark-teal)
        );

        border-radius: 6px 6px 0 0;

        transition: width 0.4s ease;
    }


    /*
        Hover කළාම line එක
        center එකේ ඉඳලා දෙපැත්තට යනවා
    */

    .card:hover::after {
        width: 100%;
    }


    .card:hover {
        transform: translateY(-8px);

        border-color:
            rgba(15, 157, 152, 0.28) !important;

        box-shadow:
            0 10px 18px rgba(15, 157, 152, 0.08),
            0 20px 35px rgba(15, 157, 152, 0.16),
            0 28px 45px rgba(8, 127, 123, 0.18);
    }


    /* ==================================
        HOW IT WORKS + SERVICE ICONS
    ================================== */

    .card:hover .icon-circle,
    .card:hover .service-icon {
        background: var(--primary-teal) !important;

        transform: scale(1.08);
    }


    .card:hover .icon-circle i,
    .card:hover .service-icon i {
        color: var(--white) !important;
    }


    /* ==================================
        WHY CHOOSE INLINE ICON CIRCLE
    ================================== */

    .card .mx-auto.mb-3[style] {
        background: var(--light-teal) !important;

        transition: all 0.35s ease;
    }


    .card .mx-auto.mb-3[style] i {
        color: var(--dark-teal) !important;

        transition: all 0.35s ease;
    }


    .card:hover .mx-auto.mb-3[style] {
        background: var(--primary-teal) !important;

        transform: scale(1.08);
    }


    .card:hover .mx-auto.mb-3[style] i {
        color: var(--white) !important;
    }


    /* ==================================
            TOP FACILITY ICONS
    ================================== */

    .card > i {
        color: var(--primary-teal) !important;

        transition:
            transform 0.35s ease,
            color 0.35s ease;
    }


    .card:hover > i {
        transform: scale(1.15);

        color: var(--dark-teal) !important;
    }


    /* ==================================
            SIGN UP SELECTION
    ================================== */

    .select-option {
        position: relative;

        overflow: hidden;

        border:
            2px solid rgba(15, 157, 152, 0.12);

        border-radius: 16px;

        padding: 25px 15px;

        text-align: center;

        height: 100%;

        background: var(--white);

        cursor: pointer;

        transition:
            transform 0.35s ease,
            box-shadow 0.35s ease,
            border-color 0.35s ease,
            background 0.35s ease;
    }


    .select-option::after {
        content: "";

        position: absolute;

        left: 50%;
        bottom: 0;

        transform: translateX(-50%);

        width: 0;
        height: 4px;

        background: var(--primary-teal);

        transition: width 0.35s ease;
    }


    .select-option i {
        font-size: 42px;

        color: var(--primary-teal);

        transition: all 0.35s ease;
    }


    .select-option h5 {
        color: var(--navy);
    }


    .select-option p {
        font-size: 14px;

        color: var(--muted) !important;
    }


    .select-option:hover {
        border-color:
            rgba(15, 157, 152, 0.30);

        background: var(--page-bg);

        transform: translateY(-6px);

        box-shadow:
            0 12px 25px rgba(15, 157, 152, 0.12),
            0 20px 35px rgba(8, 127, 123, 0.15);
    }


    .select-option:hover::after {
        width: 100%;
    }


    .select-option:hover i {
        color: var(--dark-teal);

        transform: scale(1.10);
    }


    /* ==================================
                MODAL DESIGN
    ================================== */

    .modal-content {
        border-radius: 22px !important;

        overflow: hidden;

        box-shadow:
            0 25px 60px rgba(11, 31, 58, 0.20) !important;
    }


    .modal-header {
        background:
            linear-gradient(
                135deg,
                var(--dark-teal),
                var(--primary-teal)
            );

        padding: 20px 24px;
    }


    .modal-title {
        color: var(--white) !important;
    }


    .modal-header .btn-close {
        filter: brightness(0) invert(1);

        opacity: 1;
    }


    .modal-body {
        background: var(--page-bg);
    }


    /* ==================================
                NAVBAR TOGGLER
    ================================== */

    .navbar-toggler {
        border:
            1px solid rgba(255, 255, 255, 0.70);

        box-shadow: none !important;
    }


    .navbar-toggler-icon {
        filter:
            brightness(0) invert(1);
    }


    /* ==================================
                RESPONSIVE
    ================================== */

    @media (max-width: 992px) {

        .navbar {
            padding: 15px 20px;
        }


        .navbar-brand {
            font-size: 21px;
        }


        .navbar-brand i {
            width: 40px;
            height: 40px;

            font-size: 20px;
        }


        .navbar-nav {
            margin-top: 18px;

            text-align: center;
        }


        .navbar-nav .nav-link {
            margin: 5px 0;
        }


        .navbar-nav .nav-link:hover::after,
        .navbar-nav .nav-link.active::after {
            width: 45px;
        }


        .auth-buttons {
            margin-top: 15px;

            flex-direction: column;

            gap: 10px;

            width: 100%;

            padding-bottom: 15px;
        }


        .btn-login,
        .btn-register {
            display: flex;

            width: 100%;

            margin-bottom: 5px;

            text-align: center;
        }


        .section-title h2 {
            font-size: 32px;
        }

    }


    @media (max-width: 576px) {

        .navbar {
            padding: 12px 10px;
        }


        .navbar-brand {
            font-size: 17px;
        }


        .navbar-brand i {
            width: 36px;
            height: 36px;

            margin-right: 8px;

            font-size: 18px;
        }


        .section-title h2 {
            font-size: 28px;
        }


        .section-title p {
            font-size: 15px;
        }


        .modal-body {
            padding: 20px !important;
        }

    }

</style>



</head>


<body>


    <!-- ==================================
                    NAVBAR
    =================================== -->

    <nav class="navbar navbar-expand-lg">

        <div class="container">


            <!-- BRAND -->

            <a class="navbar-brand" href="/">

                <i class="bi bi-house-door-fill"></i>

                Student Boarding Finder

            </a>



            <!-- MOBILE BUTTON -->

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>

            </button>



            <div class="collapse navbar-collapse"
                 id="navbarNav">


                <!-- NAVIGATION LINKS -->

                <ul class="navbar-nav mx-auto">


                    <li class="nav-item">

                        <a class="nav-link active"
                           href="/">

                            Home

                        </a>

                    </li>


                    <li class="nav-item">

                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                    href="{{ route('about') }}">
                        About
                    </a>

                    </li>


                    <li class="nav-item">

                        <a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}"
                        href="{{ route('services') }}">
                            Services
                        </a>
                    </li>


                    <li class="nav-item">

                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                        href="{{ route('contact') }}">
                            Contact
                        </a>

                    </li>


                </ul>



                <!-- ==================================
                    ALWAYS SHOW LOGIN + SIGN UP
                =================================== -->

                <div class="d-flex align-items-center auth-buttons">


                    <!-- COMMON LOGIN -->

                    <a href="{{ route('login') }}"
                       class="btn-login me-lg-2 w-100 w-lg-auto text-center">

                        <i class="bi bi-box-arrow-in-right me-1"></i>

                        Login

                    </a>



                    <!-- SIGN UP BUTTON -->

                    <a href="{{ route('register.selection') }}"
                       class="btn-register w-100 w-lg-auto text-center">

                        <i class="bi bi-person-plus-fill me-1"></i>

                        Sign Up

                    </a>


                </div>


            </div>


        </div>

    </nav>



    <!-- ==================================
                    PAGE CONTENT
    =================================== -->

    @yield('content')



    <!-- ==================================
                    SIGN UP MODAL
    =================================== -->

    <div class="modal fade"
         id="signupModal"
         tabindex="-1"
         aria-hidden="true">


        <div class="modal-dialog modal-dialog-centered">


            <div class="modal-content border-0 rounded-4 shadow">


                <!-- MODAL HEADER -->

                <div class="modal-header border-0">


                    <h5 class="modal-title fw-bold text-success">

                        <i class="bi bi-person-plus-fill me-2"></i>

                        Create Your Account

                    </h5>


                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close">

                    </button>


                </div>



                <!-- MODAL BODY -->

                <div class="modal-body p-4">


                    <p class="text-muted text-center mb-4">

                        Select your account type to register

                    </p>



                    <div class="row g-3">


                        <!-- STUDENT SIGN UP -->

                        <div class="col-md-6">


                            <a href="{{ route('student.register') }}"
                               class="text-decoration-none">


                                <div class="select-option">


                                    <i class="bi bi-mortarboard-fill"></i>


                                    <h5 class="fw-bold mt-3">

                                        Student

                                    </h5>


                                    <p class="text-muted mb-0">

                                        Find and book boarding places

                                    </p>


                                </div>


                            </a>


                        </div>



                        <!-- OWNER SIGN UP -->

                        <div class="col-md-6">


                            <a href="{{ route('owner.register') }}"
                               class="text-decoration-none">


                                <div class="select-option">


                                    <i class="bi bi-house-door-fill"></i>


                                    <h5 class="fw-bold mt-3">

                                        Boarding Owner

                                    </h5>


                                    <p class="text-muted mb-0">

                                        Add and manage boarding places

                                    </p>


                                </div>


                            </a>


                        </div>


                    </div>


                </div>


            </div>


        </div>


    </div>



    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>