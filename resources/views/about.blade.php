@extends('layouts.app')

@section('content')

<style>

/* ==================================================
   ABOUT HERO SECTION
================================================== */

.about-hero {
    background:
        radial-gradient(circle at 5% 20%, rgba(15, 157, 152, 0.08), transparent 20%),
        radial-gradient(circle at 95% 80%, rgba(15, 157, 152, 0.10), transparent 22%),
        linear-gradient(135deg, #FFFFFF 0%, #F5FBFB 60%, #D9F4F2 100%);

    padding: 80px 0;
    overflow: hidden;
}


/* LABEL */

.about-label {
    display: inline-block;

    color: #087F7B;

    font-size: 15px;
    font-weight: 700;

    letter-spacing: 1px;
    text-transform: uppercase;

    margin-bottom: 15px;
}


/* TITLE */

.about-title {
    color: #0B1F3A;

    font-size: 52px;
    font-weight: 800;

    line-height: 1.2;

    margin-bottom: 22px;
}


.about-title span {
    color: #0F9D98;
}


/* TITLE LINE */

.about-line {
    width: 65px;
    height: 4px;

    background: #0F9D98;

    border-radius: 10px;

    margin-bottom: 25px;
}


/* DESCRIPTION */

.about-description {
    color: #526176;

    font-size: 17px;
    line-height: 1.9;

    max-width: 600px;

    margin-bottom: 32px;
}


/* ==================================================
   TRUST ITEMS
================================================== */

.trust-items {
    display: flex;
    flex-wrap: wrap;

    gap: 25px;
}


.trust-item {
    display: flex;
    align-items: center;

    gap: 12px;
}


.trust-icon {
    width: 48px;
    height: 48px;

    border-radius: 14px;

    background: #D9F4F2;
    color: #087F7B;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 22px;

    transition: all 0.3s ease;
}


.trust-item:hover .trust-icon {
    background: #087F7B;
    color: #FFFFFF;

    transform: translateY(-3px);
}


.trust-text {
    color: #0B1F3A;

    font-size: 14px;
    font-weight: 700;

    line-height: 1.4;
}


/* ==================================================
   ABOUT IMAGE
================================================== */

.about-image-wrapper {
    position: relative;

    padding: 15px 15px 35px 25px;
}


.about-image-box {
    position: relative;

    border-radius: 30px;

    overflow: hidden;

    box-shadow:
        0 20px 50px rgba(8, 127, 123, 0.18);

    border-left: 8px solid #0F9D98;
}


.about-image-box img {
    width: 100%;
    height: 430px;

    object-fit: cover;

    display: block;
}


/* FLOATING CARD */

.student-trust-card {
    position: absolute;

    left: -10px;
    bottom: 0;

    background:
        linear-gradient(
            135deg,
            #087F7B,
            #0F9D98
        );

    color: #FFFFFF;

    border-radius: 18px;

    padding: 18px 25px;

    min-width: 280px;

    display: flex;
    align-items: center;

    gap: 15px;

    box-shadow:
        0 15px 35px rgba(8, 127, 123, 0.25);
}


.student-trust-card i {
    font-size: 35px;
}


.student-trust-card h6 {
    font-weight: 700;

    margin-bottom: 3px;
}


.student-trust-card p {
    font-size: 13px;

    margin: 0;

    opacity: 0.9;
}


/* ==================================================
   OUR STORY SECTION
================================================== */

.story-section {
    background: #FFFFFF;

    padding: 85px 0;
}


.story-header {
    max-width: 850px;

    margin: 0 auto;
}


.story-label {
    color: #087F7B;

    font-size: 14px;
    font-weight: 700;

    letter-spacing: 1.5px;

    text-transform: uppercase;
}


.story-header h2 {
    color: #0B1F3A;

    font-size: 38px;
    font-weight: 800;

    margin-top: 10px;
    margin-bottom: 15px;
}


.story-line {
    width: 60px;
    height: 4px;

    background: #0F9D98;

    border-radius: 10px;

    margin: 0 auto 22px;
}


.story-header p {
    color: #526176;

    font-size: 16px;
    line-height: 1.8;

    margin-bottom: 7px;
}


/* ==================================================
   STORY CARDS
================================================== */

.story-card {
    background: #FFFFFF;

    border: 1px solid #E2F1F0;

    border-radius: 18px;

    padding: 30px 22px;

    text-align: center;

    height: 100%;

    transition: all 0.3s ease;

    position: relative;

    overflow: hidden;
}


/* BOTTOM TEAL LINE */

.story-card::after {
    content: "";

    position: absolute;

    left: 50%;
    bottom: 0;

    width: 0;
    height: 4px;

    background: #0F9D98;

    transform: translateX(-50%);

    transition: width 0.3s ease;

    border-radius: 5px 5px 0 0;
}


.story-card:hover {
    transform: translateY(-8px);

    box-shadow:
        0 15px 35px rgba(8, 127, 123, 0.14);
}


.story-card:hover::after {
    width: 70%;
}


/* STORY ICON */

.story-icon {
    width: 70px;
    height: 70px;

    margin: 0 auto 20px;

    border-radius: 50%;

    background: #D9F4F2;
    color: #087F7B;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 30px;

    transition: all 0.3s ease;
}


.story-card:hover .story-icon {
    background: #087F7B;
    color: #FFFFFF;

    transform: scale(1.08);
}


/* STORY TEXT */

.story-card h5 {
    color: #087F7B;

    font-size: 18px;
    font-weight: 700;

    margin-bottom: 12px;
}


.story-card p {
    color: #64748B;

    font-size: 14px;
    line-height: 1.7;

    margin: 0;
}


/* ==================================================
   RESPONSIVE
================================================== */

@media (max-width: 991px) {

    .about-title {
        font-size: 42px;
    }


    .about-image-wrapper {
        margin-top: 45px;
    }


    .story-header h2 {
        font-size: 34px;
    }

}


@media (max-width: 768px) {

    .story-section {
        padding: 60px 0;
    }


    .story-header h2 {
        font-size: 30px;
    }

}


@media (max-width: 576px) {

    .about-hero {
        padding: 55px 0;
    }


    .about-title {
        font-size: 36px;
    }


    .about-image-box img {
        height: 320px;
    }


    .student-trust-card {
        position: relative;

        left: 0;
        bottom: auto;

        margin-top: 15px;

        min-width: 100%;
    }


    .trust-items {
        gap: 18px;
    }

}

</style>


<!-- ==================================================
     ABOUT HERO SECTION
================================================== -->

<section class="about-hero">

    <div class="container">

        <div class="row align-items-center g-5">


            <!-- LEFT CONTENT -->

            <div class="col-lg-6">


                <span class="about-label">

                    About Us

                </span>


                <h1 class="about-title">

                    Helping Students Find Their

                    <span>
                        Perfect Stay
                    </span>

                </h1>


                <div class="about-line"></div>


                <p class="about-description">

                    Student Boarding Finder is a platform designed
                    to make finding safe, comfortable, and affordable
                    boarding places easier for students.

                    We connect students with boarding owners and provide
                    useful and reliable information in one convenient place.

                </p>



                <!-- TRUST ITEMS -->

                <div class="trust-items">


                    <!-- ITEM 1 -->

                    <div class="trust-item">

                        <div class="trust-icon">

                            <i class="bi bi-shield-check"></i>

                        </div>


                        <div class="trust-text">

                            Approved
                            <br>
                            Listings

                        </div>

                    </div>



                    <!-- ITEM 2 -->

                    <div class="trust-item">

                        <div class="trust-icon">

                            <i class="bi bi-person-check"></i>

                        </div>


                        <div class="trust-text">

                            Reliable
                            <br>
                            Information

                        </div>

                    </div>



                    <!-- ITEM 3 -->

                    <div class="trust-item">

                        <div class="trust-icon">

                            <i class="bi bi-mortarboard"></i>

                        </div>


                        <div class="trust-text">

                            Student
                            <br>
                            Focused

                        </div>

                    </div>


                </div>

            </div>



            <!-- RIGHT IMAGE -->

            <div class="col-lg-6">


                <div class="about-image-wrapper">


                    <div class="about-image-box">
                    <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267"
     alt="Student Boarding Room">

                    </div>



                    <!-- FLOATING CARD -->

                    <div class="student-trust-card">


                        <i class="bi bi-people-fill"></i>


                        <div>

                            <h6>

                                Built for Students

                            </h6>


                            <p>

                                Find a better place for your
                                academic journey

                            </p>

                        </div>


                    </div>


                </div>

            </div>


        </div>

    </div>

</section>



<!-- ==================================================
     OUR STORY SECTION
================================================== -->

<section class="story-section">

    <div class="container">


        <!-- SECTION HEADER -->

        <div class="story-header text-center">


            <span class="story-label">

                Our Story

            </span>


            <h2>

                Why We Built Student Boarding Finder

            </h2>


            <div class="story-line"></div>


            <p>

                Finding the right boarding place is not easy.
                Students often face difficulties such as unreliable
                information, wasting time searching for places,
                and poor communication with boarding owners.

            </p>


            <p>

                Student Boarding Finder was created to solve these
                problems and make finding a suitable boarding place
                simple, safe, and reliable.

            </p>


        </div>



        <!-- PROBLEM CARDS -->

        <div class="row g-4 mt-4">


            <!-- CARD 1 -->

            <div class="col-lg-3 col-md-6">

                <div class="story-card">


                    <div class="story-icon">

                        <i class="bi bi-search"></i>

                    </div>


                    <h5>

                        Hard to Find

                    </h5>


                    <p>

                        Students struggle to find suitable and
                        trustworthy boarding places near their ATI.

                    </p>


                </div>

            </div>



            <!-- CARD 2 -->

            <div class="col-lg-3 col-md-6">

                <div class="story-card">


                    <div class="story-icon">

                        <i class="bi bi-clock"></i>

                    </div>


                    <h5>

                        Time Consuming

                    </h5>


                    <p>

                        Searching through different sources and
                        visiting multiple places takes a lot of time
                        and effort.

                    </p>


                </div>

            </div>



            <!-- CARD 3 -->

            <div class="col-lg-3 col-md-6">

                <div class="story-card">


                    <div class="story-icon">

                        <i class="bi bi-info-circle"></i>

                    </div>


                    <h5>

                        Unreliable Information

                    </h5>


                    <p>

                        Students may not receive accurate information
                        about prices, facilities, locations,
                        and room availability.

                    </p>


                </div>

            </div>



            <!-- CARD 4 -->

            <div class="col-lg-3 col-md-6">

                <div class="story-card">


                    <div class="story-icon">

                        <i class="bi bi-chat-dots"></i>

                    </div>


                    <h5>

                        Poor Communication

                    </h5>


                    <p>

                        Students and boarding owners may find it
                        difficult to communicate and manage
                        requests efficiently.

                    </p>


                </div>

            </div>


        </div>


    </div>

</section>


@endsection