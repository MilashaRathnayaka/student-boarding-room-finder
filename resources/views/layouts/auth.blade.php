<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Student Boarding & Room Finder System</title>


    <!-- Bootstrap 5 CSS -->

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

        }


        /* =========================================
                    GLOBAL STYLE
        ========================================= */

        * {

            box-sizing: border-box;

        }


        html {

            scroll-behavior: smooth;

        }


        body {

            margin: 0;

            background: var(--page-bg);

            color: var(--navy);

            font-family: 'Manrope', sans-serif;

            font-weight: 400;

            -webkit-font-smoothing: antialiased;

        }


        button,
        input,
        select,
        textarea {

            font-family: 'Manrope', sans-serif;

        }


        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {

            font-family: 'Manrope', sans-serif;

            color: var(--navy);

        }


        /* =========================================
                    NAVBAR
        ========================================= */

        .navbar {

            background: linear-gradient(
                135deg,
                #087F7B 0%,
                #066B68 100%
            );

            padding: 18px 40px;

            box-shadow:
                0 4px 18px rgba(8, 127, 123, 0.20);

        }


        .navbar .container {

            max-width: 1380px;

        }


        /* =========================================
                    BRAND
        ========================================= */

        .navbar-brand {

            display: flex;

            align-items: center;

            font-size: 25px;

            font-weight: 800;

            color: #FFFFFF !important;

            letter-spacing: -0.5px;

        }


        .navbar-brand:hover {

            color: #FFFFFF !important;

        }


        .navbar-brand i {

            width: 45px;

            height: 45px;

            margin-right: 12px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            background: #0F9D98;

            color: #FFFFFF;

            border-radius: 50%;

            font-size: 22px;

            box-shadow:
                0 6px 16px rgba(0, 0, 0, 0.12);

        }


        /* =========================================
                    NAVIGATION MENU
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

            color: #FFFFFF !important;

            transition: all 0.3s ease;

        }


        /* UNDERLINE */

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

            color: #FFFFFF !important;

        }


        .navbar-nav .nav-link:hover::after,
        .navbar-nav .nav-link.active::after {

            width: 100%;

        }


        /* =========================================
                    MOBILE TOGGLER
        ========================================= */

        .navbar-toggler {

            border:
                1px solid rgba(255, 255, 255, 0.8);

            border-radius: 9px;

            padding: 7px 9px;

            box-shadow: none !important;

        }


        .navbar-toggler:focus {

            box-shadow:
                0 0 0 0.2rem rgba(255, 255, 255, 0.15) !important;

        }


        .navbar-toggler-icon {

            filter: brightness(0) invert(1);

        }


        /* =========================================
                BOOTSTRAP PRIMARY BUTTON
        ========================================= */

        .btn-primary {

            background: linear-gradient(
                135deg,
                var(--primary-teal),
                var(--dark-teal)
            ) !important;

            border-color:
                var(--dark-teal) !important;

            color:
                var(--white) !important;

            font-weight: 600;

            border-radius: 10px;

            transition:
                transform 0.3s ease,
                box-shadow 0.3s ease,
                background 0.3s ease;

        }


        .btn-primary:hover {

            background:
                var(--hover-teal) !important;

            border-color:
                var(--hover-teal) !important;

            color:
                var(--white) !important;

            transform:
                translateY(-2px);

            box-shadow:
                0 9px 20px rgba(8, 127, 123, 0.20);

        }


        .btn-primary:focus,
        .btn-primary:active {

            background:
                var(--hover-teal) !important;

            border-color:
                var(--hover-teal) !important;

            box-shadow:
                0 0 0 0.25rem rgba(15, 157, 152, 0.20) !important;

        }


        /* =========================================
                BOOTSTRAP COLOR OVERRIDES
        ========================================= */

        .bg-primary {

            background:
                var(--primary-teal) !important;

        }


        .text-primary {

            color:
                var(--primary-teal) !important;

        }


        .border-primary {

            border-color:
                var(--primary-teal) !important;

        }


        /* =========================================
                        FORMS
        ========================================= */

        .form-control,
        .form-select {

            border:
                1px solid #D7E5E5;

            border-radius: 10px;

            color:
                var(--navy);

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


        .form-check-input:focus {

            border-color:
                var(--primary-teal);

            box-shadow:
                0 0 0 0.2rem rgba(15, 157, 152, 0.15);

        }


        /* =========================================
                        LINKS
        ========================================= */

        a {

            color: var(--primary-teal);

            text-decoration: none;

            transition: color 0.25s ease;

        }


        a:hover {

            color: var(--hover-teal);

        }


        /* =========================================
                    TABLET RESPONSIVE
        ========================================= */

        @media (max-width: 991px) {

            .navbar {

                padding: 14px 20px;

            }


            .navbar-brand {

                font-size: 20px;

            }


            .navbar-brand i {

                width: 40px;

                height: 40px;

                font-size: 19px;

            }


            .navbar-collapse {

                margin-top: 14px;

                padding: 15px;

                background: #087F7B;

                border-radius: 14px;

                border:
                    1px solid rgba(255, 255, 255, 0.15);

            }


            .navbar-nav {

                margin-top: 5px;

                align-items: stretch;

                text-align: center;

            }


            .navbar-nav .nav-item {

                margin: 4px 0;

            }


            .navbar-nav .nav-link {

                padding: 11px !important;

            }


            .navbar-nav .nav-link:hover {

                background:
                    rgba(255, 255, 255, 0.12);

                border-radius: 8px;

            }


            .navbar-nav .nav-link::after {

                display: none;

            }

        }


        /* =========================================
                    MOBILE RESPONSIVE
        ========================================= */

        @media (max-width: 576px) {

            .navbar {

                padding: 12px 10px;

            }


            .navbar-brand {

                font-size: 16px;

            }


            .navbar-brand i {

                width: 36px;

                height: 36px;

                margin-right: 8px;

                font-size: 17px;

            }

        }

    </style>

</head>


<body>


<!-- =========================================
                    NAVBAR
========================================= -->

<nav class="navbar navbar-expand-lg">

    <div class="container">


        <!-- BRAND -->

        <a class="navbar-brand"
           href="{{ url('/') }}">

            <i class="bi bi-house-door-fill"></i>

            Student Boarding Finder

        </a>


        <!-- MOBILE BUTTON -->

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>


        <!-- NAVIGATION -->

        <div class="collapse navbar-collapse"
             id="navbarNav">


            <ul class="navbar-nav ms-auto">


                <!-- HOME -->

                <li class="nav-item">

                    <a class="nav-link
                       {{ request()->is('/') ? 'active' : '' }}"

                       href="{{ url('/') }}">

                        Home

                    </a>

                </li>


                <!-- ABOUT -->

                <li class="nav-item">

                    <a class="nav-link
                       {{ request()->routeIs('about') ? 'active' : '' }}"

                       href="{{ route('about') }}">

                        About

                    </a>

                </li>


                <!-- SERVICES -->

                <li class="nav-item">

                    <a class="nav-link
                       {{ request()->routeIs('services') ? 'active' : '' }}"

                       href="{{ route('services') }}">

                        Services

                    </a>

                </li>


                <!-- CONTACT -->

                <li class="nav-item">

                    <a class="nav-link
                       {{ request()->routeIs('contact') ? 'active' : '' }}"

                       href="{{ route('contact') }}">

                        Contact

                    </a>

                </li>


            </ul>


        </div>

    </div>

</nav>


<!-- =========================================
                    PAGE CONTENT
========================================= -->

@yield('content')


<!-- =========================================
                    BOOTSTRAP JS
========================================= -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>