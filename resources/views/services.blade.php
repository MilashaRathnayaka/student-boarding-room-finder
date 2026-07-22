@extends('layouts.app')

@section('content')

<style>
    :root {
        --dark-teal: #087F7B;
        --primary-teal: #0F9D98;
        --hover-teal: #066B68;
        --light-teal: #D9F4F2;
        --page-bg: #F5FBFB;
        --navy: #0B1F3A;
        --white: #FFFFFF;
        --muted: #607086;
    }

    /* HERO */

    .services-hero {
        background:
            radial-gradient(circle at 8% 20%, rgba(15,157,152,.10), transparent 22%),
            radial-gradient(circle at 92% 80%, rgba(8,127,123,.10), transparent 25%),
            linear-gradient(135deg, #FFFFFF, #F5FBFB 60%, #D9F4F2);

        padding: 85px 0;
        overflow: hidden;
    }

    .service-label {
        display: inline-block;
        color: var(--dark-teal);
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin-bottom: 14px;
    }

    .services-title {
        color: var(--navy);
        font-size: 52px;
        font-weight: 800;
        line-height: 1.18;
        margin-bottom: 20px;
    }

    .services-title span {
        color: var(--primary-teal);
    }

    .title-line {
        width: 65px;
        height: 4px;
        background: var(--primary-teal);
        border-radius: 20px;
        margin-bottom: 24px;
    }

    .services-description {
        max-width: 610px;
        color: var(--muted);
        font-size: 17px;
        line-height: 1.9;
        margin-bottom: 30px;
    }

    .hero-points {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
    }

    .hero-point {
        display: flex;
        align-items: center;
        gap: 8px;
        background: var(--white);
        padding: 10px 15px;
        border-radius: 30px;
        color: var(--navy);
        font-size: 14px;
        font-weight: 600;
        box-shadow: 0 8px 20px rgba(8,127,123,.08);
    }

    .hero-point i {
        color: var(--primary-teal);
        font-size: 18px;
    }

    .services-image-box {
        position: relative;
        border-radius: 28px;
        overflow: hidden;
        border-left: 8px solid var(--primary-teal);
        box-shadow: 0 22px 50px rgba(8,127,123,.18);
    }

    .services-image-box img {
        width: 100%;
        height: 430px;
        object-fit: cover;
        display: block;
    }

    /* COMMON SECTION */

    .service-section {
        padding: 85px 0;
    }

    .student-section {
        background: var(--white);
    }

    .owner-section {
        background: var(--page-bg);
    }

    .section-heading {
        max-width: 760px;
        margin: 0 auto 48px;
        text-align: center;
    }

    .section-heading h2 {
        color: var(--navy);
        font-size: 38px;
        font-weight: 800;
        margin: 8px 0 15px;
    }

    .section-heading p {
        color: var(--muted);
        font-size: 16px;
        line-height: 1.8;
        margin: 0;
    }

    .center-line {
        width: 60px;
        height: 4px;
        background: var(--primary-teal);
        border-radius: 20px;
        margin: 18px auto;
    }

    /* SERVICE CARDS */

    .service-card {
        position: relative;
        height: 100%;
        background: var(--white);
        border: 1px solid #E2F1F0;
        border-radius: 20px;
        padding: 30px 25px;
        overflow: hidden;
        transition: all .3s ease;
    }

    .service-card::after {
        content: "";
        position: absolute;
        left: 50%;
        bottom: 0;
        width: 0;
        height: 4px;
        background: var(--primary-teal);
        transform: translateX(-50%);
        transition: width .3s ease;
    }

    .service-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 16px 38px rgba(8,127,123,.14);
    }

    .service-card:hover::after {
        width: 72%;
    }

    .service-card-icon {
        width: 68px;
        height: 68px;
        border-radius: 18px;
        background: var(--light-teal);
        color: var(--dark-teal);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 29px;
        margin-bottom: 20px;
        transition: .3s;
    }

    .service-card:hover .service-card-icon {
        background: var(--dark-teal);
        color: var(--white);
        transform: scale(1.06);
    }

    .service-card h5 {
        color: var(--navy);
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .service-card p {
        color: var(--muted);
        font-size: 14px;
        line-height: 1.75;
        margin: 0;
    }

    /* CONNECTION SECTION */

    .connection-section {
        padding: 85px 0;
        background: var(--white);
    }

    .connection-box {
        background: linear-gradient(135deg, var(--dark-teal), var(--primary-teal));
        border-radius: 28px;
        padding: 55px;
        color: var(--white);
        box-shadow: 0 20px 45px rgba(8,127,123,.22);
    }

    .connection-box h2 {
        font-size: 36px;
        font-weight: 800;
        margin-bottom: 18px;
    }

    .connection-box > p {
        max-width: 720px;
        line-height: 1.8;
        opacity: .92;
    }

    .connection-item {
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.20);
        border-radius: 16px;
        padding: 18px;
        height: 100%;
    }

    .connection-item i {
        font-size: 26px;
        margin-bottom: 10px;
        display: block;
    }

    .connection-item h6 {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .connection-item p {
        font-size: 13px;
        margin: 0;
        opacity: .9;
    }

    /* CTA */

    .services-cta {
        padding: 80px 0;
        background: var(--page-bg);
        text-align: center;
    }

    .services-cta h2 {
        color: var(--navy);
        font-size: 38px;
        font-weight: 800;
        margin-bottom: 15px;
    }

    .services-cta p {
        color: var(--muted);
        font-size: 16px;
        margin-bottom: 28px;
    }

    .btn-teal {
        background: var(--primary-teal);
        color: var(--white);
        border: none;
        border-radius: 10px;
        padding: 13px 25px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        transition: .3s;
    }

    .btn-teal:hover {
        background: var(--hover-teal);
        color: var(--white);
        transform: translateY(-2px);
    }

    .btn-teal-outline {
        background: transparent;
        color: var(--dark-teal);
        border: 2px solid var(--dark-teal);
        border-radius: 10px;
        padding: 11px 25px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        transition: .3s;
    }

    .btn-teal-outline:hover {
        background: var(--dark-teal);
        color: var(--white);
    }

    @media(max-width: 991px) {
        .services-title {
            font-size: 42px;
        }

        .services-image-box {
            margin-top: 30px;
        }

        .connection-box {
            padding: 40px 28px;
        }
    }

    @media(max-width: 576px) {
        .services-hero,
        .service-section,
        .connection-section,
        .services-cta {
            padding: 60px 0;
        }

        .services-title {
            font-size: 36px;
        }

        .services-image-box img {
            height: 320px;
        }

        .section-heading h2,
        .services-cta h2 {
            font-size: 30px;
        }

        .connection-box h2 {
            font-size: 29px;
        }
    }
</style>


<!-- HERO -->

<section class="services-hero">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <span class="service-label">
                    Our Services
                </span>

                <h1 class="services-title">
                    One Platform for
                    <span>Students & Boarding Owners</span>
                </h1>

                <div class="title-line"></div>

                <p class="services-description">
                    Student Boarding Finder provides useful services for both
                    students and boarding owners. Students can discover suitable
                    boarding places, while owners can publish and manage their
                    boarding listings through one simple platform.
                </p>

                <div class="hero-points">

                    <div class="hero-point">
                        <i class="bi bi-search"></i>
                        Easy Search
                    </div>

                    <div class="hero-point">
                        <i class="bi bi-house-check"></i>
                        Boarding Management
                    </div>

                    <div class="hero-point">
                        <i class="bi bi-calendar-check"></i>
                        Booking Requests
                    </div>

                </div>

            </div>


            <div class="col-lg-6">

                <div class="services-image-box">

                    <img
                        src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1200&q=85"
                        alt="Student Boarding Services"
                    >

                </div>

            </div>

        </div>
    </div>
</section>


<!-- STUDENT SERVICES -->

<section class="service-section student-section">

    <div class="container">

        <div class="section-heading">

            <span class="service-label">
                For Students
            </span>

            <h2>
                Find and Manage Your Boarding Journey
            </h2>

            <div class="center-line"></div>

            <p>
                Students can search, compare, save, book and review boarding
                places using simple and useful features.
            </p>

        </div>


        <div class="row g-4">

            <div class="col-lg-4 col-md-6">
                <div class="service-card">

                    <div class="service-card-icon">
                        <i class="bi bi-search"></i>
                    </div>

                    <h5>Search & Filter</h5>

                    <p>
                        Search approved boarding places and filter results
                        according to location, price and available facilities.
                    </p>

                </div>
            </div>


            <div class="col-lg-4 col-md-6">
                <div class="service-card">

                    <div class="service-card-icon">
                        <i class="bi bi-house-door"></i>
                    </div>

                    <h5>View Boarding Details</h5>

                    <p>
                        View boarding images, location, price, room availability,
                        description, facilities and owner information.
                    </p>

                </div>
            </div>


            <div class="col-lg-4 col-md-6">
                <div class="service-card">

                    <div class="service-card-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>

                    <h5>Booking Requests</h5>

                    <p>
                        Send booking requests for suitable boarding places
                        and view the current status of each request.
                    </p>

                </div>
            </div>


            <div class="col-lg-4 col-md-6">
                <div class="service-card">

                    <div class="service-card-icon">
                        <i class="bi bi-star"></i>
                    </div>

                    <h5>Reviews & Ratings</h5>

                    <p>
                        Share boarding experiences through reviews and ratings
                        to help other students make better decisions.
                    </p>

                </div>
            </div>


            <div class="col-lg-4 col-md-6">
                <div class="service-card">

                    <div class="service-card-icon">
                        <i class="bi bi-heart"></i>
                    </div>

                    <h5>Saved Places</h5>

                    <p>
                        Save interesting boarding places and access them later
                        without searching for the same listing again.
                    </p>

                </div>
            </div>


            <div class="col-lg-4 col-md-6">
                <div class="service-card">

                    <div class="service-card-icon">
                        <i class="bi bi-bell"></i>
                    </div>

                    <h5>Notifications</h5>

                    <p>
                        Receive useful updates about booking requests and
                        important activity related to your boarding journey.
                    </p>

                </div>
            </div>

        </div>

    </div>

</section>


<!-- OWNER SERVICES -->

<section class="service-section owner-section">

    <div class="container">

        <div class="section-heading">

            <span class="service-label">
                For Boarding Owners
            </span>

            <h2>
                List and Manage Your Boarding Place
            </h2>

            <div class="center-line"></div>

            <p>
                Boarding owners can publish listings, manage boarding
                information and handle student booking requests efficiently.
            </p>

        </div>


        <div class="row g-4 justify-content-center">

            <div class="col-lg-4 col-md-6">
                <div class="service-card">

                    <div class="service-card-icon">
                        <i class="bi bi-house-add"></i>
                    </div>

                    <h5>Add Boarding Listings</h5>

                    <p>
                        Add boarding information including name, location,
                        price, available rooms, facilities, description and image.
                    </p>

                </div>
            </div>


            <div class="col-lg-4 col-md-6">
                <div class="service-card">

                    <div class="service-card-icon">
                        <i class="bi bi-buildings"></i>
                    </div>

                    <h5>Manage Boardings</h5>

                    <p>
                        View and manage boarding listings through a simple
                        owner dashboard.
                    </p>

                </div>
            </div>


            <div class="col-lg-4 col-md-6">
                <div class="service-card">

                    <div class="service-card-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>

                    <h5>Update Listing Details</h5>

                    <p>
                        Update boarding details when information changes.
                        Updated listings are submitted for admin re-approval.
                    </p>

                </div>
            </div>


            <div class="col-lg-4 col-md-6">
                <div class="service-card">

                    <div class="service-card-icon">
                        <i class="bi bi-calendar2-check"></i>
                    </div>

                    <h5>Receive Booking Requests</h5>

                    <p>
                        View booking requests sent by students for the
                        owner's boarding places.
                    </p>

                </div>
            </div>


            <div class="col-lg-4 col-md-6">
                <div class="service-card">

                    <div class="service-card-icon">
                        <i class="bi bi-check2-circle"></i>
                    </div>

                    <h5>Manage Requests</h5>

                    <p>
                        Approve or reject student booking requests according
                        to availability and owner decisions.
                    </p>

                </div>
            </div>


            <div class="col-lg-4 col-md-6">
                <div class="service-card">

                    <div class="service-card-icon">
                        <i class="bi bi-person-gear"></i>
                    </div>

                    <h5>Profile Management</h5>

                    <p>
                        View and update owner profile information and manage
                        the profile image from the owner portal.
                    </p>

                </div>
            </div>

        </div>

    </div>

</section>


<!-- CONNECTION SECTION -->

<section class="connection-section">

    <div class="container">

        <div class="connection-box">

            <h2>
                Connecting Students and Boarding Owners
            </h2>

            <p>
                Our platform creates a simple connection between students
                looking for accommodation and boarding owners who want to
                present their available places to students.
            </p>


            <div class="row g-3 mt-4">

                <div class="col-lg-4">

                    <div class="connection-item">

                        <i class="bi bi-mortarboard-fill"></i>

                        <h6>Students Discover</h6>

                        <p>
                            Students search and compare suitable approved
                            boarding places.
                        </p>

                    </div>

                </div>


                <div class="col-lg-4">

                    <div class="connection-item">

                        <i class="bi bi-arrow-left-right"></i>

                        <h6>Platform Connects</h6>

                        <p>
                            Booking requests create a simple connection
                            between both parties.
                        </p>

                    </div>

                </div>


                <div class="col-lg-4">

                    <div class="connection-item">

                        <i class="bi bi-house-fill"></i>

                        <h6>Owners Manage</h6>

                        <p>
                            Owners manage listings and respond to student
                            booking requests.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- CTA -->

<section class="services-cta">

    <div class="container">

        <h2>
            Ready to Get Started?
        </h2>

        <p>
            Find your next boarding place or list your property for students.
        </p>



    </div>

</section>

@endsection