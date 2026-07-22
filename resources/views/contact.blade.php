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


    /* =========================================
       CONTACT HERO
    ========================================= */

    .contact-hero {
        background:
            radial-gradient(circle at 8% 20%, rgba(15,157,152,.10), transparent 22%),
            radial-gradient(circle at 92% 80%, rgba(8,127,123,.10), transparent 25%),
            linear-gradient(135deg, #FFFFFF, #F5FBFB 60%, #D9F4F2);

        padding: 85px 0;
        overflow: hidden;
    }


    .contact-label {
        display: inline-block;

        color: var(--dark-teal);

        font-size: 14px;
        font-weight: 700;

        letter-spacing: 1.5px;
        text-transform: uppercase;

        margin-bottom: 14px;
    }


    .contact-title {
        color: var(--navy);

        font-size: 52px;
        font-weight: 800;

        line-height: 1.18;

        margin-bottom: 20px;
    }


    .contact-title span {
        color: var(--primary-teal);
    }


    .title-line {
        width: 65px;
        height: 4px;

        background: var(--primary-teal);

        border-radius: 20px;

        margin-bottom: 24px;
    }


    .contact-description {
        max-width: 600px;

        color: var(--muted);

        font-size: 17px;
        line-height: 1.9;

        margin-bottom: 30px;
    }


    .contact-hero-image {
        border-radius: 28px;

        overflow: hidden;

        border-left: 8px solid var(--primary-teal);

        box-shadow:
            0 22px 50px rgba(8,127,123,.18);
    }


    .contact-hero-image img {
        width: 100%;
        height: 410px;

        object-fit: cover;

        display: block;
    }


    /* =========================================
       CONTACT MAIN SECTION
    ========================================= */

    .contact-section {
        padding: 90px 0;

        background: var(--white);
    }


    /* =========================================
       LEFT INFORMATION BOX
    ========================================= */

    .contact-info-box {
        height: 100%;

        padding: 40px;

        border-radius: 24px;

        color: var(--white);

        background:
            linear-gradient(
                145deg,
                var(--dark-teal),
                var(--primary-teal)
            );

        box-shadow:
            0 18px 40px rgba(8,127,123,.22);
    }


    .contact-info-box h2 {
        font-size: 32px;
        font-weight: 800;

        margin-bottom: 15px;
    }


    .contact-info-description {
        font-size: 15px;
        line-height: 1.8;

        opacity: .92;

        margin-bottom: 35px;
    }


    .contact-info-item {
        display: flex;

        gap: 16px;

        margin-bottom: 25px;

        padding: 17px;

        border-radius: 16px;

        background: rgba(255,255,255,.12);

        border: 1px solid rgba(255,255,255,.18);

        transition: .3s;
    }


    .contact-info-item:hover {
        transform: translateX(5px);

        background: rgba(255,255,255,.18);
    }


    .contact-info-icon {
        width: 48px;
        height: 48px;

        min-width: 48px;

        border-radius: 14px;

        background: rgba(255,255,255,.18);

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 22px;
    }


    .contact-info-item h6 {
        font-size: 16px;
        font-weight: 700;

        margin-bottom: 4px;
    }


    .contact-info-item p {
        font-size: 14px;

        margin: 0;

        opacity: .9;
    }


    /* =========================================
       CONTACT FORM
    ========================================= */

    .contact-form-box {
        height: 100%;

        background: var(--white);

        border: 1px solid #E2F1F0;

        border-radius: 24px;

        padding: 40px;

        box-shadow:
            0 15px 40px rgba(8,127,123,.10);
    }


    .contact-form-box h2 {
        color: var(--navy);

        font-size: 32px;
        font-weight: 800;

        margin-bottom: 10px;
    }


    .form-description {
        color: var(--muted);

        font-size: 15px;
        line-height: 1.7;

        margin-bottom: 30px;
    }


    .contact-form-box .form-label {
        color: var(--navy);

        font-size: 14px;
        font-weight: 700;

        margin-bottom: 8px;
    }


    .contact-form-box .form-control,
    .contact-form-box .form-select {
        min-height: 52px;

        border: 1px solid #DCE8E7;

        border-radius: 12px;

        padding: 12px 15px;

        color: var(--navy);

        box-shadow: none;

        transition: .3s;
    }


    .contact-form-box textarea.form-control {
        min-height: 150px;

        resize: vertical;
    }


    .contact-form-box .form-control:focus,
    .contact-form-box .form-select:focus {
        border-color: var(--primary-teal);

        box-shadow:
            0 0 0 .2rem rgba(15,157,152,.15);
    }


    .btn-contact {
        width: 100%;

        min-height: 52px;

        border: none;

        border-radius: 12px;

        background: var(--primary-teal);

        color: var(--white);

        font-size: 16px;
        font-weight: 700;

        transition: .3s;
    }


    .btn-contact:hover {
        background: var(--hover-teal);

        color: var(--white);

        transform: translateY(-2px);
    }


    /* =========================================
       QUICK HELP SECTION
    ========================================= */

    .help-section {
        padding: 85px 0;

        background: var(--page-bg);
    }


    .section-heading {
        max-width: 760px;

        margin: 0 auto 45px;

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
    }


    .center-line {
        width: 60px;
        height: 4px;

        background: var(--primary-teal);

        border-radius: 20px;

        margin: 18px auto;
    }


    .help-card {
        height: 100%;

        background: var(--white);

        border: 1px solid #E2F1F0;

        border-radius: 20px;

        padding: 30px 25px;

        text-align: center;

        position: relative;

        overflow: hidden;

        transition: .3s;
    }


    .help-card::after {
        content: "";

        position: absolute;

        left: 50%;
        bottom: 0;

        width: 0;
        height: 4px;

        background: var(--primary-teal);

        transform: translateX(-50%);

        transition: .3s;
    }


    .help-card:hover {
        transform: translateY(-8px);

        box-shadow:
            0 16px 38px rgba(8,127,123,.14);
    }


    .help-card:hover::after {
        width: 70%;
    }


    .help-icon {
        width: 70px;
        height: 70px;

        margin: 0 auto 20px;

        border-radius: 50%;

        background: var(--light-teal);

        color: var(--dark-teal);

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 29px;

        transition: .3s;
    }


    .help-card:hover .help-icon {
        background: var(--dark-teal);

        color: var(--white);

        transform: scale(1.08);
    }


    .help-card h5 {
        color: var(--navy);

        font-size: 19px;
        font-weight: 700;

        margin-bottom: 10px;
    }


    .help-card p {
        color: var(--muted);

        font-size: 14px;
        line-height: 1.7;

        margin: 0;
    }


    /* =========================================
       CTA SECTION
    ========================================= */

    .contact-cta {
        padding: 80px 0;

        background: var(--white);

        text-align: center;
    }


    .contact-cta-box {
        padding: 55px 30px;

        border-radius: 28px;

        background:
            linear-gradient(
                135deg,
                var(--dark-teal),
                var(--primary-teal)
            );

        color: var(--white);

        box-shadow:
            0 20px 45px rgba(8,127,123,.22);
    }


    .contact-cta-box h2 {
        font-size: 38px;
        font-weight: 800;

        margin-bottom: 15px;
    }


    .contact-cta-box p {
        font-size: 16px;

        opacity: .92;

        margin-bottom: 25px;
    }


    .cta-btn {
        display: inline-block;

        background: var(--white);

        color: var(--dark-teal);

        padding: 13px 25px;

        border-radius: 10px;

        font-weight: 700;

        text-decoration: none;

        transition: .3s;
    }


    .cta-btn:hover {
        color: var(--dark-teal);

        transform: translateY(-3px);

        box-shadow:
            0 10px 25px rgba(0,0,0,.15);
    }


    /* =========================================
       RESPONSIVE
    ========================================= */

    @media(max-width: 991px) {

        .contact-title {
            font-size: 42px;
        }


        .contact-hero-image {
            margin-top: 25px;
        }


        .contact-info-box {
            margin-bottom: 25px;
        }

    }


    @media(max-width: 576px) {

        .contact-hero,
        .contact-section,
        .help-section,
        .contact-cta {
            padding: 60px 0;
        }


        .contact-title {
            font-size: 36px;
        }


        .contact-hero-image img {
            height: 310px;
        }


        .contact-info-box,
        .contact-form-box {
            padding: 28px 22px;
        }


        .section-heading h2,
        .contact-cta-box h2 {
            font-size: 30px;
        }

    }

</style>


<!-- =========================================
     CONTACT HERO
========================================= -->

<section class="contact-hero">

    <div class="container">

        <div class="row align-items-center g-5">


            <!-- LEFT -->

            <div class="col-lg-6">

                <span class="contact-label">
                    Contact Us
                </span>


                <h1 class="contact-title">

                    We're Here to
                    <span>Help You</span>

                </h1>


                <div class="title-line"></div>


                <p class="contact-description">

                    Have a question about finding a boarding place,
                    managing a listing, or using our platform?

                    Contact us and let us know how we can help.

                </p>

            </div>


            <!-- RIGHT IMAGE -->

            <div class="col-lg-6">

                <div class="contact-hero-image">

                    <img
                        src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1200&q=85"
                        alt="Contact Student Boarding Finder"
                    >

                </div>

            </div>


        </div>

    </div>

</section>



<!-- =========================================
     CONTACT INFORMATION + FORM
========================================= -->

<section class="contact-section">

    <div class="container">

        <div class="row g-4 align-items-stretch">


            <!-- CONTACT INFO -->

            <div class="col-lg-5">

                <div class="contact-info-box">


                    <h2>
                        Get in Touch
                    </h2>


                    <p class="contact-info-description">

                        Whether you are a student looking for a boarding
                        place or an owner managing your listing,
                        our platform is here to support you.

                    </p>



                    <!-- EMAIL -->

                    <div class="contact-info-item">

                        <div class="contact-info-icon">
                            <i class="bi bi-envelope-fill"></i>
                        </div>

                        <div>

                            <h6>Email</h6>

                            <p>
                                milashamilasha26@gmail.com
                            </p>

                        </div>

                    </div>



                    <!-- PHONE -->

                    <div class="contact-info-item">

                        <div class="contact-info-icon">
                            <i class="bi bi-telephone-fill"></i>
                        </div>

                        <div>

                            <h6>Phone</h6>

                            <p>
                                +94 70 455 0013
                            </p>

                        </div>

                    </div>



                    <!-- LOCATION -->

                    <div class="contact-info-item">

                        <div class="contact-info-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>

                        <div>

                            <h6>Location</h6>

                            <p>
                               Anuradhapura, Sri Lanka
                            </p>

                        </div>

                    </div>



                    <!-- HOURS -->

                    <div class="contact-info-item">

                        <div class="contact-info-icon">
                            <i class="bi bi-clock-fill"></i>
                        </div>

                        <div>

                            <h6>Support Hours</h6>

                            <p>
                                Monday – Friday, 8:30 AM – 4:30 PM
                            </p>

                        </div>

                    </div>


                </div>

            </div>



            <!-- CONTACT FORM -->

            <div class="col-lg-7">

                <div class="contact-form-box">


                    <h2>
                        Send Us a Message
                    </h2>


                    <p class="form-description">

                        Complete the form below and send your question
                        or message to our support team.

                    </p>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert">
                        </button>
                    </div>
                @endif
                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf

                
                        <div class="row g-3">


                            <!-- NAME -->

                            <div class="col-md-6">

                                <label class="form-label">
                                    Full Name
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    placeholder="Enter your full name"
                                    required
                                >

                            </div>



                            <!-- EMAIL -->

                            <div class="col-md-6">

                                <label class="form-label">
                                    Email Address
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Enter your email"
                                    required
                                >

                            </div>



                            <!-- USER TYPE -->

                            <div class="col-md-6">

                                <label class="form-label">
                                    I am a
                                </label>

                                <select
                                    name="user_type"
                                    class="form-select"
                                    required
                                >

                                    <option value="">
                                        Select user type
                                    </option>

                                    <option value="student">
                                        Student
                                    </option>

                                    <option value="owner">
                                        Boarding Owner
                                    </option>

                                    <option value="other">
                                        Other
                                    </option>

                                </select>

                            </div>

                            <!-- MESSAGE -->

                            <div class="col-12">

                                <label class="form-label">
                                    Message
                                </label>

                                <textarea
                                    name="message"
                                    class="form-control"
                                    placeholder="Write your message here..."
                                    required
                                ></textarea>

                            </div>



                            <!-- BUTTON -->

                            <div class="col-12 mt-4">

                                <button
                                    type="submit"
                                    class="btn-contact"
                                >

                                    <i class="bi bi-send-fill me-2"></i>

                                    Send Message

                                </button>

                            </div>


                        </div>

                    </form>


                </div>

            </div>


        </div>

    </div>

</section>



<!-- =========================================
     QUICK HELP
========================================= -->

<section class="help-section">

    <div class="container">


        <div class="section-heading">

            <span class="contact-label">
                Quick Help
            </span>


            <h2>
                How Can We Help?
            </h2>


            <div class="center-line"></div>


            <p>

                Find the right support area based on how you use
                Student Boarding Finder.

            </p>

        </div>



        <div class="row g-4 justify-content-center">


            <!-- STUDENT HELP -->

            <div class="col-lg-4 col-md-6">

                <div class="help-card">

                    <div class="help-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>


                    <h5>
                        Student Support
                    </h5>


                    <p>

                        Get help with searching, viewing boarding details,
                        booking requests, saved places and reviews.

                    </p>

                </div>

            </div>



            <!-- OWNER HELP -->

            <div class="col-lg-4 col-md-6">

                <div class="help-card">

                    <div class="help-icon">
                        <i class="bi bi-house-door-fill"></i>
                    </div>


                    <h5>
                        Owner Support
                    </h5>


                    <p>

                        Get help with adding boardings, updating listings,
                        managing requests and using the owner dashboard.

                    </p>

                </div>

            </div>



            <!-- GENERAL HELP -->

            <div class="col-lg-4 col-md-6">

                <div class="help-card">

                    <div class="help-icon">
                        <i class="bi bi-question-circle-fill"></i>
                    </div>


                    <h5>
                        General Questions
                    </h5>


                    <p>

                        Contact us for general information about the
                        platform, account access or other questions.

                    </p>

                </div>

            </div>


        </div>

    </div>

</section>



<!-- =========================================
     CTA
========================================= -->

<section class="contact-cta">

    <div class="container">

        <div class="contact-cta-box">


            <h2>
                Start Your Boarding Journey Today
            </h2>


            <p>

                Discover approved boarding places and find a suitable
                place for your student life.

            </p>


                <a href="{{ route('login') }}"
                class="cta-btn">

                    <i class="bi bi-search me-2"></i>
                    Find Boarding

                </a>


        </div>

    </div>

</section>

@endsection