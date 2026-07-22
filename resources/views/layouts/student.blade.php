<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard</title>


    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">


    <!-- Bootstrap Icons -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">


    <!-- Manrope Font -->

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">


    <style>

        /* =========================================
                    THEME COLORS
        ========================================= */

        :root {

            --dark-teal: #087F7B;

            --primary-teal: #0F9D98;

            --hover-teal: #066B68;

            --light-teal: #D9F4F2;

            --page-bg: #F5FBFB;

            --navy: #0B1F3A;

            --white: #FFFFFF;

            --muted: #64748B;

            --danger: #DC3545;

        }


        /* =========================================
                    GLOBAL
        ========================================= */

        * {

            margin: 0;

            padding: 0;

            box-sizing: border-box;

        }


        html {

            scroll-behavior: smooth;

        }


        body {

            background: var(--page-bg);

            color: var(--navy);

            font-family: 'Manrope', sans-serif;

            min-height: 100vh;

        }


        button,
        input,
        select,
        textarea {

            font-family: 'Manrope', sans-serif;

        }


        /* =========================================
                    NAVBAR
        ========================================= */

        .navbar {

            background: var(--dark-teal);

            padding: 18px 40px;

            box-shadow:
                0 4px 18px rgba(8, 127, 123, 0.22);

            position: relative;

            z-index: 1000;

        }


        .navbar .container {

            max-width: 1380px;

        }


        /* =========================================
                    NAVBAR BRAND
        ========================================= */

        .navbar-brand {

            display: flex;

            align-items: center;

            font-size: 25px;

            font-weight: 800;

            color: var(--white) !important;

            letter-spacing: -0.5px;

            transition: all 0.3s ease;

        }


        .navbar-brand:hover {

            color: var(--white) !important;

        }


        .navbar-brand i {

            width: 45px;

            height: 45px;

            margin-right: 12px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            background: var(--primary-teal);

            color: var(--white);

            border-radius: 50%;

            font-size: 22px;

            box-shadow:
                0 6px 16px rgba(0, 0, 0, 0.14);

        }


        /* =========================================
                    NAVIGATION
        ========================================= */

        .navbar-nav {

            align-items: center;

        }


        .navbar-nav .nav-item {

            margin: 0 12px;

        }


        .navbar-nav .nav-link {

            position: relative;

            padding: 10px 4px !important;

            font-size: 16px;

            font-weight: 700;

            color: rgba(255, 255, 255, 0.90) !important;

            transition: all 0.3s ease;

        }


        .navbar-nav .nav-link::after {

            content: "";

            position: absolute;

            left: 50%;

            bottom: 0;

            width: 0;

            height: 3px;

            transform: translateX(-50%);

            background: #7FE0DC;

            border-radius: 10px;

            transition: width 0.3s ease;

        }


        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {

            color: var(--white) !important;

        }


        .navbar-nav .nav-link:hover::after,
        .navbar-nav .nav-link.active::after {

            width: 100%;

        }


        /* =========================================
                    BACK HOME
        ========================================= */

        .back-home {

            text-decoration: none;

            color: var(--dark-teal);

            font-size: 17px;

            font-weight: 600;

            transition: 0.3s;

        }


        .back-home:hover {

            color: var(--primary-teal);

        }


        /* =========================================
                    MAIN LAYOUT
        ========================================= */

        .container-fluid {

            padding-left: 28px;

            padding-right: 28px;

        }


        /* =========================================
                    SIDEBAR
        ========================================= */

        .sidebar {

            position: relative;

            overflow: hidden;

            background: var(--dark-teal);

            border-radius: 22px;

            padding: 30px 22px;

            min-height: calc(100vh - 125px);

            box-shadow:
                0 14px 35px rgba(8, 127, 123, 0.20);

        }


        /* TOP DECORATION */

        .sidebar::before {

            content: "";

            position: absolute;

            width: 220px;

            height: 220px;

            border-radius: 50%;

            background:
                rgba(255, 255, 255, 0.04);

            top: -120px;

            right: -100px;

            pointer-events: none;

        }


        /* BOTTOM DECORATION */

        .sidebar::after {

            content: "";

            position: absolute;

            width: 180px;

            height: 180px;

            border-radius: 50%;

            background:
                rgba(255, 255, 255, 0.03);

            bottom: -100px;

            left: -100px;

            pointer-events: none;

        }


        /* =========================================
                    SIDEBAR TITLE
        ========================================= */

        .sidebar-title {

            position: relative;

            z-index: 2;

            text-align: center;

            font-size: 24px;

            font-weight: 800;

            color: var(--white);

            margin-bottom: 28px;

            padding-bottom: 22px;

            border-bottom:
                1px solid rgba(255, 255, 255, 0.20);

        }


        .sidebar-title i {

            width: 70px;

            height: 70px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            margin-bottom: 12px;

            border-radius: 50%;

            background: var(--primary-teal);

            color: var(--white);

            font-size: 36px;

            box-shadow:
                0 8px 22px rgba(0, 0, 0, 0.14);

        }


        /* =========================================
                    SIDEBAR MENU
        ========================================= */

        .sidebar .list-group {

            position: relative;

            z-index: 2;

        }


        .sidebar .list-group-item {

            position: relative;

            overflow: hidden;

            border: none;

            border-radius: 12px !important;

            padding: 14px 16px;

            margin-bottom: 9px;

            font-size: 15px;

            font-weight: 600;

            color:
                rgba(255, 255, 255, 0.88);

            background: transparent;

            transition:
                background 0.3s ease,
                color 0.3s ease,
                transform 0.3s ease,
                box-shadow 0.3s ease;

        }


        .sidebar .list-group-item i {

            width: 25px;

            display: inline-block;

            margin-right: 9px;

            color: #A9ECE9;

            font-size: 18px;

            transition: color 0.3s ease;

        }


        /* =========================================
                    MENU HOVER
        ========================================= */

        .sidebar .list-group-item:hover {

            background: var(--hover-teal);

            color: var(--white);

            transform: translateX(5px);

            box-shadow:
                0 6px 16px rgba(0, 0, 0, 0.10);

        }


        .sidebar .list-group-item:hover i {

            color: var(--white);

        }


        /* =========================================
                    ACTIVE MENU
        ========================================= */

        .sidebar .active-menu {

            background:
                var(--primary-teal) !important;

            color:
                var(--white) !important;

            box-shadow:
                0 7px 18px rgba(0, 0, 0, 0.14);

        }


        .sidebar .active-menu i {

            color:
                var(--white) !important;

        }


        .sidebar .active-menu::before {

            content: "";

            position: absolute;

            left: 0;

            top: 20%;

            width: 4px;

            height: 60%;

            background: var(--white);

            border-radius:
                0 5px 5px 0;

        }


        /* =========================================
                    LOGOUT
        ========================================= */

        .sidebar .list-group-item.text-danger {

            color:
                #FFD5D9 !important;

            margin-top: 10px;

        }


        .sidebar .list-group-item.text-danger i {

            color:
                #FFD5D9 !important;

        }


        .sidebar .list-group-item.text-danger:hover {

            background: #C83C49;

            color:
                var(--white) !important;

        }


        .sidebar .list-group-item.text-danger:hover i {

            color:
                var(--white) !important;

        }


        /* =========================================
                    CONTENT AREA
        ========================================= */

        .content-area {

            background: var(--white);

            border-radius: 22px;

            padding: 35px;

            min-height:
                calc(100vh - 125px);

            border:
                1px solid rgba(15, 157, 152, 0.08);

            box-shadow:
                0 10px 30px rgba(11, 31, 58, 0.07);

        }


        /* =========================================
                    ALL CARDS
        ========================================= */

        .card {

            position: relative;

            overflow: hidden;

            background: var(--white);

            border:
                1px solid rgba(15, 157, 152, 0.10) !important;

            border-radius:
                18px !important;

            box-shadow:
                0 8px 24px rgba(11, 31, 58, 0.08);

            transition:
                transform 0.35s ease,
                box-shadow 0.35s ease,
                border-color 0.35s ease;

        }


        /* =========================================
            CARD BOTTOM TEAL LINE
        ========================================= */

        .card::after {

            content: "";

            position: absolute;

            left: 50%;

            bottom: 0;

            width: 0;

            height: 5px;

            background:
                linear-gradient(
                    90deg,
                    var(--primary-teal),
                    var(--dark-teal)
                );

            transform:
                translateX(-50%);

            border-radius:
                6px 6px 0 0;

            transition:
                width 0.4s ease;

        }


        /* =========================================
                    CARD HOVER
        ========================================= */

        .card:hover {

            transform:
                translateY(-7px);

            border-color:
                rgba(15, 157, 152, 0.30) !important;

            box-shadow:
                0 10px 18px rgba(15, 157, 152, 0.08),
                0 20px 35px rgba(15, 157, 152, 0.15),
                0 28px 45px rgba(8, 127, 123, 0.17);

        }


        .card:hover::after {

            width: 100%;

        }


        /* =========================================
                    STAT CARDS
        ========================================= */

        .stat-card {

            text-align: center;

            padding: 30px;

        }


        .stat-card i {

            width: 68px;

            height: 68px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            font-size: 31px;

            color:
                var(--dark-teal);

            background:
                var(--light-teal);

            border-radius: 18px;

            margin-bottom: 17px;

            transition:
                transform 0.35s ease,
                background 0.35s ease,
                color 0.35s ease;

        }


        .stat-card:hover i {

            color: var(--white);

            background:
                var(--primary-teal);

            transform:
                scale(1.08);

        }


        .stat-card h2 {

            color: var(--navy);

            font-size: 36px;

            font-weight: 800;

            margin-bottom: 7px;

        }


        .stat-card p {

            margin: 0;

            color: var(--muted);

            font-size: 14px;

            font-weight: 500;

        }


        /* =========================================
                    PROFILE IMAGE
        ========================================= */

        .profile-wrapper {

            position: relative;

            width: 170px;

            height: 170px;

            margin: auto;

        }


        .profile-image {

            width:
                170px !important;

            height:
                170px !important;

            border-radius:
                50% !important;

            object-fit:
                cover !important;

            display: block;

            margin: auto;

            border:
                5px solid var(--primary-teal);

            box-shadow:
                0 8px 25px rgba(8, 127, 123, 0.20);

        }


        /* =========================================
                    CAMERA BUTTON
        ========================================= */

        .camera-btn {

            position: absolute;

            right: 5px;

            bottom: 5px;

            width: 42px;

            height: 42px;

            border-radius: 50%;

            background:
                var(--primary-teal);

            color: var(--white);

            display: flex;

            justify-content: center;

            align-items: center;

            cursor: pointer;

            border:
                3px solid var(--white);

            transition:
                transform 0.3s ease,
                background 0.3s ease;

        }


        .camera-btn:hover {

            background:
                var(--hover-teal);

            transform:
                scale(1.08);

        }


        .delete-btn {

            margin-top: 12px;

        }


        .btn-outline-danger {

            border-radius: 20px;

            padding: 8px 20px;

        }


        /* =========================================
                BOOTSTRAP TEAL OVERRIDES
        ========================================= */

        .text-success {

            color:
                var(--dark-teal) !important;

        }


        .bg-success {

            background-color:
                var(--primary-teal) !important;

        }


        .btn-success {

            background:
                var(--primary-teal) !important;

            border-color:
                var(--primary-teal) !important;

            color:
                var(--white) !important;

            font-weight: 600;

            border-radius: 9px;

        }


        .btn-success:hover {

            background:
                var(--hover-teal) !important;

            border-color:
                var(--hover-teal) !important;

        }


        .btn-outline-success {

            color:
                var(--dark-teal) !important;

            border-color:
                var(--dark-teal) !important;

        }


        .btn-outline-success:hover {

            color:
                var(--white) !important;

            background:
                var(--dark-teal) !important;

            border-color:
                var(--dark-teal) !important;

        }


        .text-primary {

            color:
                var(--primary-teal) !important;

        }


        .bg-primary {

            background:
                var(--primary-teal) !important;

        }


        /* =========================================
                    FORM DESIGN
        ========================================= */

        .form-control,
        .form-select {

            border:
                1px solid #D7E5E5;

            border-radius: 10px;

            transition:
                border-color 0.25s ease,
                box-shadow 0.25s ease;

        }


        .form-control:focus,
        .form-select:focus {

            border-color:
                var(--primary-teal);

            box-shadow:
                0 0 0 0.2rem rgba(15, 157, 152, 0.15);

        }


        .form-check-input:checked {

            background-color:
                var(--primary-teal);

            border-color:
                var(--primary-teal);

        }


        /* =========================================
                    LINKS
        ========================================= */

        a {

            text-decoration: none;

        }


        /* =========================================
                    NAVBAR TOGGLER
        ========================================= */

        .navbar-toggler {

            border:
                1px solid rgba(255, 255, 255, 0.80);

            box-shadow:
                none !important;

        }


        .navbar-toggler-icon {

            filter:
                brightness(0) invert(1);

        }


        /* =========================================
                    TABLET
        ========================================= */

        @media(max-width: 992px) {

            .navbar {

                padding:
                    14px 20px;

            }


            .navbar-brand {

                font-size:
                    20px;

            }


            .navbar-brand i {

                width:
                    40px;

                height:
                    40px;

                font-size:
                    19px;

            }


            .navbar-collapse {

                margin-top:
                    15px;

                padding:
                    15px;

                background:
                    var(--hover-teal);

                border-radius:
                    14px;

            }


            .navbar-nav {

                align-items:
                    stretch;

                text-align:
                    center;

            }


            .navbar-nav .nav-item {

                margin:
                    4px 0;

            }


            .navbar-nav .nav-link {

                padding:
                    10px !important;

            }


            .navbar-nav .nav-link:hover::after,
            .navbar-nav .nav-link.active::after {

                width:
                    45px;

            }


            .container-fluid {

                padding-left:
                    18px;

                padding-right:
                    18px;

            }


            .sidebar {

                min-height:
                    auto;

                margin-bottom:
                    5px;

            }


            .content-area {

                min-height:
                    auto;

            }

        }


        /* =========================================
                    MOBILE
        ========================================= */

        @media(max-width: 576px) {

            .navbar {

                padding:
                    12px 10px;

            }


            .navbar-brand {

                font-size:
                    16px;

            }


            .navbar-brand i {

                width:
                    36px;

                height:
                    36px;

                margin-right:
                    8px;

                font-size:
                    17px;

            }


            .container-fluid {

                padding-left:
                    12px;

                padding-right:
                    12px;

            }


            .sidebar {

                padding:
                    25px 18px;

                border-radius:
                    18px;

            }


            .sidebar-title {

                font-size:
                    21px;

            }


            .content-area {

                padding:
                    20px;

                border-radius:
                    18px;

            }


            .profile-wrapper {

                width:
                    145px;

                height:
                    145px;

            }


            .profile-image {

                width:
                    145px !important;

                height:
                    145px !important;

            }

        }

    </style>

</head>


<body>


<!-- ================= NAVBAR ================= -->


<nav class="navbar navbar-expand-lg">

    <div class="container">


        <a class="navbar-brand" href="/">

            <i class="bi bi-house-door-fill"></i>

            Student Boarding Finder

        </a>


        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>


        <div class="collapse navbar-collapse"
             id="navbarNav">


            <ul class="navbar-nav ms-auto">


                <li class="nav-item">

                    <a class="nav-link active"
                       href="/">

                        Home

                    </a>

                </li>


                <li class="nav-item">

                    <a class="nav-link"
                       href="/#about">

                        About

                    </a>

                </li>


                <li class="nav-item">

                    <a class="nav-link"
                       href="/#services">

                        Services

                    </a>

                </li>


                <li class="nav-item">

                    <a class="nav-link"
                       href="/#contact">

                        Contact

                    </a>

                </li>


            </ul>


        </div>


    </div>

</nav>



<!-- ================= MAIN LAYOUT ================= -->


<div class="container-fluid mt-4">


    <div class="row g-4 align-items-stretch">


        <!-- ================= SIDEBAR ================= -->


        <div class="col-lg-3 col-md-4">


            <div class="sidebar">


                <div class="sidebar-title">

                    <i class="bi bi-person-circle"></i>

                    <br>

                    Student Panel

                </div>



                <div class="list-group">


                    <!-- Dashboard -->


                    <a href="{{ route('student.dashboard') }}"
                       class="list-group-item
                       {{ request()->routeIs('student.dashboard') ? 'active-menu' : '' }}">

                        <i class="bi bi-speedometer2"></i>

                        Dashboard

                    </a>



                    <!-- My Bookings -->


                    <a href="{{ route('student.bookings') }}"
                       class="list-group-item
                       {{ request()->routeIs('student.bookings') ? 'active-menu' : '' }}">

                        <i class="bi bi-calendar-check"></i>

                        My Bookings

                    </a>



                    <!-- Boarding Details -->


                    <a href="{{ route('student.boarding.details') }}"
                       class="list-group-item
                       {{ request()->routeIs('student.boarding.details') ? 'active-menu' : '' }}">

                        <i class="bi bi-house-door-fill"></i>

                        Boarding Details

                    </a>



                    <!-- Reviews -->


                    <a href="{{ route('student.bookings.reviews') }}"
                       class="list-group-item
                       {{ request()->routeIs('student.bookings.reviews') ? 'active-menu' : '' }}">

                        <i class="bi bi-star-fill"></i>

                        Reviews

                    </a>



                    <!-- Notifications -->


                    <a href="{{ route('student.notifications') }}"
                       class="list-group-item
                       {{ request()->routeIs('student.notifications') ? 'active-menu' : '' }}">

                        <i class="bi bi-bell"></i>

                        Notifications

                    </a>



                    <!-- My Profile -->


                    <a href="{{ route('student.profile') }}"
                       class="list-group-item
                       {{ request()->routeIs('student.profile') ? 'active-menu' : '' }}">

                        <i class="bi bi-person"></i>

                        My Profile

                    </a>



                    <!-- COMMON LOGOUT -->


                    <a href="{{ route('logout') }}"
                       class="list-group-item text-danger">

                        <i class="bi bi-box-arrow-right"></i>

                        Logout

                    </a>


                </div>


            </div>


        </div>



        <!-- ================= CONTENT ================= -->


        <div class="col-lg-9 col-md-8">


            <div class="content-area">


                @yield('content')


            </div>


        </div>


    </div>


</div>



<!-- ================= BOOTSTRAP JS ================= -->


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>