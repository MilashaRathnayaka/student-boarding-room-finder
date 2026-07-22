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
    --muted: #64748B;
}


/* =========================================
                BODY
========================================= */

body {
    background: var(--page-bg);
    color: var(--navy);
}


/* =========================================
                HERO SECTION
========================================= */

.home-hero {
    position: relative;
    overflow: hidden;

    background:
        radial-gradient(
            circle at 10% 90%,
            rgba(15, 157, 152, 0.10),
            transparent 25%
        ),
        linear-gradient(
            120deg,
            #FFFFFF 0%,
            #F5FBFB 55%,
            #E8F8F7 100%
        );

    padding: 55px 0 75px;
}


.home-hero::before {
    content: "";

    position: absolute;

    width: 380px;
    height: 380px;

    border-radius: 50%;

    background: rgba(15, 157, 152, 0.06);

    left: -170px;
    bottom: -210px;
}


.home-hero::after {
    content: "";

    position: absolute;

    width: 420px;
    height: 420px;

    border-radius: 50%;

    background: rgba(15, 157, 152, 0.06);

    right: -180px;
    bottom: -260px;
}


.hero-content {
    position: relative;

    z-index: 2;

    padding-right: 20px;
}


/* =========================================
                TRUSTED BADGE
========================================= */

.trusted-badge {
    display: inline-flex;

    align-items: center;

    gap: 9px;

    background: var(--light-teal);

    color: var(--dark-teal);

    padding: 9px 15px;

    border-radius: 50px;

    font-size: 14px;

    font-weight: 600;

    margin-bottom: 24px;
}


.trusted-badge i {
    width: 27px;
    height: 27px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    background: var(--primary-teal);

    color: white;

    border-radius: 50%;
}


/* =========================================
                HERO TEXT
========================================= */

.hero-title {
    color: var(--navy);

    font-size: clamp(42px, 5vw, 66px);

    line-height: 1.12;

    font-weight: 800;

    letter-spacing: -1.5px;

    margin-bottom: 22px;
}


.hero-title .teal-text {
    color: var(--dark-teal);
}


.hero-description {
    color: #53627A;

    font-size: 17px;

    line-height: 1.9;

    max-width: 590px;

    margin-bottom: 28px;
}


/* =========================================
                HERO BUTTONS
========================================= */

.hero-buttons {
    display: flex;

    align-items: center;

    gap: 16px;

    flex-wrap: wrap;
}


.hero-primary-btn {
    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 10px;

    min-width: 190px;

    padding: 14px 24px;

    border-radius: 11px;

    background:
        linear-gradient(
            135deg,
            var(--primary-teal),
            var(--dark-teal)
        );

    color: white;

    font-size: 16px;

    font-weight: 600;

    border: 2px solid var(--dark-teal);

    transition: all 0.3s ease;
}


.hero-primary-btn:hover {
    color: white;

    background: var(--hover-teal);

    border-color: var(--hover-teal);

    transform: translateY(-3px);

    box-shadow:
        0 12px 25px rgba(8, 127, 123, 0.22);
}


.hero-outline-btn {
    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-width: 165px;

    padding: 14px 24px;

    border-radius: 11px;

    background: white;

    color: var(--dark-teal);

    border: 2px solid var(--dark-teal);

    font-size: 16px;

    font-weight: 600;

    transition: all 0.3s ease;
}


.hero-outline-btn:hover {
    background: var(--light-teal);

    color: var(--hover-teal);

    transform: translateY(-3px);
}


/* =========================================
                HERO IMAGE
========================================= */

.hero-image-area {
    position: relative;

    padding: 5px 0 35px 35px;

    z-index: 2;
}


.hero-image-shape {
    position: relative;

    border-radius:
        140px 35px 140px 35px;

    overflow: hidden;

    border-left:
        14px solid var(--primary-teal);

    border-bottom:
        12px solid var(--primary-teal);

    box-shadow:
        0 25px 55px rgba(11, 31, 58, 0.15);
}


.hero-image-shape img {
    width: 100%;

    height: 510px;

    object-fit: cover;

    display: block;
}


/* =========================================
                HERO STAT CARD
========================================= */

.hero-stat-card {
    position: absolute;

    left: -10px;

    bottom: 5px;

    width: 245px;

    background: rgba(255, 255, 255, 0.97);

    border-radius: 22px;

    padding: 20px;

    display: flex;

    align-items: center;

    gap: 15px;

    box-shadow:
        0 18px 45px rgba(11, 31, 58, 0.17);

    z-index: 5;
}


.hero-stat-icon {
    width: 66px;

    height: 66px;

    flex-shrink: 0;

    border-radius: 50%;

    display: flex;

    align-items: center;

    justify-content: center;

    background:
        linear-gradient(
            135deg,
            var(--primary-teal),
            var(--dark-teal)
        );

    color: white;

    font-size: 29px;
}


.hero-stat-card h3 {
    color: var(--dark-teal);

    font-size: 28px;

    font-weight: 800;

    margin: 0;
}


.hero-stat-card p {
    color: #53627A;

    font-size: 13px;

    margin: 2px 0 0;
}


/* =========================================
                DOT PATTERN
========================================= */

.dot-pattern {
    position: absolute;

    display: grid;

    grid-template-columns: repeat(4, 7px);

    gap: 8px;

    opacity: 0.55;
}


.dot-pattern span {
    width: 7px;

    height: 7px;

    border-radius: 50%;

    background: var(--primary-teal);
}


.dots-one {
    top: 35px;

    right: 48%;
}


/* =========================================
                HOME SECTIONS
========================================= */

.home-section {
    padding: 80px 0;
}


/*
    IMPORTANT

    මේකෙන් cards group එක center වෙනවා.
    දෙපැත්තේ screenshot එක වගේ space තියෙනවා.
*/

.home-section .container {
    width: 100%;

    max-width: 1120px;

    margin-left: auto;

    margin-right: auto;

    padding-left: 24px;

    padding-right: 24px;
}


.white-section {
    background: var(--white);
}


.light-section {
    background: var(--page-bg);
}


/* =========================================
                SECTION HEADING
========================================= */

.section-heading {
    text-align: center;

    margin-bottom: 45px;
}


.small-section-badge {
    display: inline-block;

    background: var(--light-teal);

    color: var(--dark-teal);

    padding: 8px 16px;

    border-radius: 50px;

    font-size: 13px;

    font-weight: 600;

    margin-bottom: 12px;
}


.section-heading h2 {
    color: var(--navy);

    font-size: 37px;

    font-weight: 800;

    margin-bottom: 12px;
}


.section-heading p {
    color: var(--muted);

    font-size: 16px;

    margin: 0 auto;

    max-width: 680px;

    line-height: 1.7;
}


.heading-line {
    width: 45px;

    height: 4px;

    background: var(--primary-teal);

    border-radius: 10px;

    margin: 13px auto 0;
}


/* =========================================
            COMMON CARD SETTINGS
========================================= */

.feature-card,
.facility-card,
.step-card,
.service-card {
    position: relative;

    overflow: hidden;

    height: 100%;

    background: var(--white);

    border:
        1px solid rgba(15, 157, 152, 0.10);

    padding-left: 28px;

    padding-right: 28px;

    transition:
        transform 0.35s ease,
        box-shadow 0.35s ease,
        border-color 0.35s ease;
}


/* =========================================
        CARD BOTTOM TEAL STRIP
========================================= */

/*
    Normal state එකේ line එක hide වෙලා තියෙනවා.
*/

.feature-card::after,
.facility-card::after,
.step-card::after,
.service-card::after {
    content: "";

    position: absolute;

    left: 50%;

    bottom: 0;

    transform: translateX(-50%);

    width: 0;

    height: 5px;

    background:
        linear-gradient(
            90deg,
            var(--primary-teal),
            var(--dark-teal)
        );

    border-radius: 6px 6px 0 0;

    transition: width 0.4s ease;
}


/*
    Mouse card එක උඩට ගෙනාවම
    teal line එක center එකේ ඉඳලා
    දෙපැත්තට expand වෙනවා.
*/

.feature-card:hover::after,
.facility-card:hover::after,
.step-card:hover::after,
.service-card:hover::after {
    width: 100%;
}


/* =========================================
            COMMON CARD HOVER
========================================= */

.feature-card:hover,
.facility-card:hover,
.step-card:hover,
.service-card:hover {
    transform: translateY(-9px);

    border-color:
        rgba(15, 157, 152, 0.30);

    box-shadow:
        0 10px 18px rgba(15, 157, 152, 0.10),
        0 20px 35px rgba(15, 157, 152, 0.18),
        0 30px 50px rgba(8, 127, 123, 0.18);
}


/* =========================================
            WHY CHOOSE SECTION
========================================= */

.why-section {
    position: relative;

    margin-top: -15px;
}


.feature-card {
    border-radius: 20px;

    padding-top: 32px;

    padding-bottom: 35px;

    text-align: center;

    box-shadow:
        0 12px 35px rgba(11, 31, 58, 0.08);
}


.feature-icon {
    width: 78px;

    height: 78px;

    margin: 0 auto 20px;

    border-radius: 50%;

    background: var(--light-teal);

    color: var(--dark-teal);

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 34px;

    transition: all 0.35s ease;
}


.feature-card:hover .feature-icon {
    background: var(--primary-teal);

    color: white;

    transform: scale(1.08);
}


.feature-card h5 {
    color: var(--navy);

    font-size: 17px;

    font-weight: 700;

    margin-bottom: 10px;
}


.feature-card p {
    color: var(--muted);

    font-size: 14px;

    line-height: 1.7;

    margin: 0 auto 12px;
}


/* =========================================
                FACILITY CARDS
========================================= */

.facility-card {
    border-radius: 18px;

    padding-top: 30px;

    padding-bottom: 32px;

    text-align: center;

    box-shadow:
        0 8px 25px rgba(11, 31, 58, 0.06);
}


.facility-icon {
    width: 65px;

    height: 65px;

    margin: 0 auto 17px;

    border-radius: 18px;

    background: var(--light-teal);

    color: var(--dark-teal);

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 28px;

    transition: all 0.35s ease;
}


.facility-card:hover .facility-icon {
    background: var(--primary-teal);

    color: white;

    transform: scale(1.08);
}


.facility-card h5 {
    color: var(--navy);

    font-weight: 700;

    font-size: 16px;

    margin-bottom: 8px;
}


.facility-card p {
    color: var(--muted);

    font-size: 13px;

    line-height: 1.6;

    margin: 0 auto;
}


/* =========================================
                HOW IT WORKS
========================================= */

.step-card {
    border-radius: 20px;

    padding-top: 34px;

    padding-bottom: 35px;

    text-align: center;

    box-shadow:
        0 10px 30px rgba(11, 31, 58, 0.07);
}


.step-number {
    position: absolute;

    top: 15px;

    right: 18px;

    color:
        rgba(15, 157, 152, 0.14);

    font-size: 35px;

    font-weight: 800;
}


.step-icon {
    width: 76px;

    height: 76px;

    margin: 0 auto 20px;

    background: var(--light-teal);

    color: var(--dark-teal);

    border-radius: 50%;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 30px;

    transition: all 0.35s ease;
}


.step-card:hover .step-icon {
    background: var(--primary-teal);

    color: white;

    transform: scale(1.08);
}


.step-card h5 {
    color: var(--navy);

    font-weight: 700;

    margin-bottom: 10px;
}


.step-card p {
    color: var(--muted);

    font-size: 14px;

    line-height: 1.7;

    margin: 0 auto;
}


/* =========================================
                SERVICE CARDS
========================================= */

.service-card {
    border-radius: 20px;

    padding-top: 32px;

    padding-bottom: 35px;

    text-align: center;

    box-shadow:
        0 10px 30px rgba(11, 31, 58, 0.07);
}


.service-card-icon {
    width: 72px;

    height: 72px;

    margin: 0 auto 18px;

    border-radius: 20px;

    background: var(--light-teal);

    color: var(--dark-teal);

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 29px;

    transition: all 0.35s ease;
}


.service-card:hover .service-card-icon {
    background: var(--primary-teal);

    color: white;

    border-radius: 50%;

    transform: scale(1.08);
}


.service-card h5 {
    color: var(--navy);

    font-weight: 700;

    margin-bottom: 10px;
}


.service-card p {
    color: var(--muted);

    font-size: 14px;

    line-height: 1.7;

    margin: 0 auto;
}


/* =========================================
            CARD TITLE HOVER
========================================= */

.feature-card h5,
.facility-card h5,
.step-card h5,
.service-card h5 {
    transition: color 0.3s ease;
}


.feature-card:hover h5,
.facility-card:hover h5,
.step-card:hover h5,
.service-card:hover h5 {
    color: var(--dark-teal);
}


/* =========================================
                    CTA
========================================= */

.home-cta {
    background:
        radial-gradient(
            circle at 90% 20%,
            rgba(255, 255, 255, 0.12),
            transparent 25%
        ),
        linear-gradient(
            135deg,
            var(--primary-teal),
            var(--hover-teal)
        );

    padding: 65px 0;

    position: relative;

    overflow: hidden;
}


.home-cta::after {
    content: "";

    position: absolute;

    width: 300px;

    height: 300px;

    border:
        45px solid rgba(255, 255, 255, 0.07);

    border-radius: 50%;

    right: -100px;

    top: -130px;
}


.cta-content {
    position: relative;

    z-index: 2;
}


.cta-badge {
    display: inline-block;

    background: white;

    color: var(--dark-teal);

    padding: 8px 16px;

    border-radius: 50px;

    font-size: 13px;

    font-weight: 700;

    margin-bottom: 15px;
}


.home-cta h2 {
    color: white;

    font-size: 34px;

    font-weight: 800;

    margin-bottom: 15px;
}


.home-cta p {
    color:
        rgba(255, 255, 255, 0.88);

    line-height: 1.8;

    font-size: 16px;

    margin: 0;
}


.cta-button {
    display: inline-flex;

    align-items: center;

    gap: 9px;

    background: white;

    color: var(--dark-teal);

    border-radius: 11px;

    padding: 14px 25px;

    font-weight: 700;

    transition: all 0.3s ease;
}


.cta-button:hover {
    color: var(--hover-teal);

    background: var(--light-teal);

    transform: translateY(-3px);
}


/* =========================================
                    FOOTER
========================================= */

.home-footer {
    background: #063F3D;

    color: white;

    padding: 60px 0 20px;
}


.footer-brand {
    font-size: 22px;

    font-weight: 700;

    margin-bottom: 17px;
}


.footer-brand i {
    color: #7FE0DC;

    margin-right: 8px;
}


.home-footer p {
    color:
        rgba(255, 255, 255, 0.72);

    font-size: 14px;

    line-height: 1.8;
}


.home-footer h5 {
    font-size: 16px;

    font-weight: 700;

    margin-bottom: 18px;
}


.footer-links {
    list-style: none;

    padding: 0;

    margin: 0;
}


.footer-links li {
    margin-bottom: 10px;

    color:
        rgba(255, 255, 255, 0.72);

    font-size: 14px;
}


.footer-links a {
    color:
        rgba(255, 255, 255, 0.72);

    transition: all 0.3s ease;
}


.footer-links a:hover {
    color: white;

    padding-left: 5px;
}


.footer-contact i {
    color: #7FE0DC;

    margin-right: 8px;
}


.footer-bottom {
    border-top:
        1px solid rgba(255, 255, 255, 0.14);

    margin-top: 30px;

    padding-top: 20px;

    text-align: center;
}


/* =========================================
                TABLET RESPONSIVE
========================================= */

@media (max-width: 991px) {

    .home-hero {
        padding: 45px 0 65px;
    }


    .hero-content {
        padding-right: 0;

        text-align: center;

        margin-bottom: 45px;
    }


    .hero-description {
        margin-left: auto;

        margin-right: auto;
    }


    .hero-buttons {
        justify-content: center;
    }


    .hero-image-area {
        padding-left: 0;
    }


    .hero-image-shape {
        border-radius:
            80px 25px 80px 25px;
    }


    .hero-image-shape img {
        height: 430px;
    }


    .hero-stat-card {
        left: 15px;
    }


    .home-section .container {
        max-width: 760px;

        padding-left: 20px;

        padding-right: 20px;
    }

}


/* =========================================
                MOBILE RESPONSIVE
========================================= */

@media (max-width: 576px) {

    .home-hero {
        padding-top: 35px;
    }


    .hero-title {
        font-size: 40px;
    }


    .hero-description {
        font-size: 15px;
    }


    .hero-buttons {
        flex-direction: column;
    }


    .hero-primary-btn,
    .hero-outline-btn {
        width: 100%;
    }


    .hero-image-shape img {
        height: 320px;
    }


    .hero-stat-card {
        width: 210px;

        padding: 15px;
    }


    .hero-stat-icon {
        width: 55px;

        height: 55px;

        font-size: 24px;
    }


    .hero-stat-card h3 {
        font-size: 23px;
    }


    .section-heading h2 {
        font-size: 29px;
    }


    .home-section {
        padding: 60px 0;
    }


    .home-section .container {
        width: 100%;

        padding-left: 18px;

        padding-right: 18px;
    }


    .feature-card,
    .facility-card,
    .step-card,
    .service-card {
        padding-left: 24px;

        padding-right: 24px;
    }


    .home-cta {
        text-align: center;
    }
}


/* =========================================
        LATEST BOARDING SECTION
========================================= */

#latest-boardings .row > div {
    display: flex;
}

.boarding-card {
    position: relative;
    overflow: hidden;
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    background: var(--white);
    border: 1px solid rgba(15, 157, 152, 0.12);
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(11, 31, 58, 0.08);
    transition:
        transform 0.35s ease,
        box-shadow 0.35s ease,
        border-color 0.35s ease;
}

.boarding-card::after {
    content: "";
    position: absolute;
    left: 50%;
    bottom: 0;
    width: 0;
    height: 5px;
    transform: translateX(-50%);
    background: linear-gradient(
        90deg,
        var(--primary-teal),
        var(--dark-teal)
    );
    border-radius: 6px 6px 0 0;
    transition: width 0.4s ease;
}

.boarding-card:hover {
    transform: translateY(-9px);
    border-color: rgba(15, 157, 152, 0.30);
    box-shadow:
        0 10px 18px rgba(15, 157, 152, 0.10),
        0 20px 35px rgba(15, 157, 152, 0.18),
        0 30px 50px rgba(8, 127, 123, 0.18);
}

.boarding-card:hover::after {
    width: 100%;
}

.boarding-image {
    position: relative;
    width: 100%;
    height: 220px;
    overflow: hidden;
    flex-shrink: 0;
    background: var(--light-teal);
}

.boarding-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.5s ease;
}

.boarding-card:hover .boarding-image img {
    transform: scale(1.06);
}

.boarding-status {
    position: absolute;
    top: 15px;
    right: 15px;
    background: #198754;
    color: white;
    padding: 7px 13px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 700;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
}

.boarding-card-body {
    padding: 24px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.boarding-card-body h4 {
    color: var(--navy);
    font-size: 20px;
    font-weight: 800;
    margin-bottom: 14px;
    transition: color 0.3s ease;
}

.boarding-card:hover .boarding-card-body h4 {
    color: var(--dark-teal);
}

.boarding-location {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--muted);
    font-size: 14px;
    margin-bottom: 18px;
}

.boarding-location i {
    color: var(--primary-teal);
    font-size: 17px;
}

.boarding-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding-top: 17px;
    margin-top: auto;
    border-top: 1px solid #E8F1F1;
}

.boarding-price small {
    display: block;
    color: var(--muted);
    font-size: 11px;
    margin-bottom: 2px;
}

.boarding-price strong {
    color: var(--dark-teal);
    font-size: 19px;
    font-weight: 800;
}

.boarding-details-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px 16px;
    background: var(--primary-teal);
    color: white;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    transition: all 0.3s ease;
}

.boarding-details-btn:hover {
    background: var(--hover-teal);
    color: white;
    transform: translateX(3px);
}

.no-boardings {
    background: var(--white);
    border: 1px dashed var(--primary-teal);
    border-radius: 18px;
    padding: 35px;
    text-align: center;
    color: var(--muted);
}

.no-boardings i {
    display: block;
    color: var(--primary-teal);
    font-size: 40px;
    margin-bottom: 12px;
}

@media (max-width: 576px) {
    .boarding-image {
        height: 210px;
    }

    .boarding-card-footer {
        align-items: flex-end;
    }

    .boarding-details-btn {
        padding: 9px 12px;
        font-size: 12px;
    }
}

</style>

<!-- ================= HERO SECTION ================= -->

<section class="home-hero">

    <div class="dot-pattern dots-one">
        <span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span>
    </div>

    <div class="container">

        <div class="row align-items-center">

            <!-- LEFT SIDE -->

            <div class="col-lg-6">

                <div class="hero-content">

                    <div class="trusted-badge">
                        <i class="bi bi-shield-check"></i>
                        Trusted Student Boarding Platform
                    </div>

                    <h1 class="hero-title">
                        Find Your Perfect
                        Boarding Place
                        <span class="teal-text">
                            Near Your ATI
                        </span>
                    </h1>

                    <p class="hero-description">
                        Find the perfect boarding place to stay during your
                        academic journey. Easily search, compare, and choose
                        boarding places based on your preferred location,
                        budget, and available facilities.
                    </p>

                    <div class="hero-buttons">

                        <a href="{{ route('login') }}"
                           class="hero-primary-btn">

                            Get Started

                            <i class="bi bi-arrow-right"></i>

                        </a>

                        <a href="#why-choose"
                           class="hero-outline-btn">

                            Learn More

                        </a>

                    </div>

                </div>

            </div>


            <!-- RIGHT SIDE -->

            <div class="col-lg-6">

                <div class="hero-image-area">

                    <div class="hero-image-shape">

                        <img src="https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1200"
                             alt="Student Boarding Room">

                    </div>


                    <div class="hero-stat-card">

                        <div class="hero-stat-icon">
                            <i class="bi bi-house-door-fill"></i>
                        </div>

                        <div>
                            <h3>{{ $approvedBoardingsCount }}+</h3>
                            <p>
                                Boarding Places<br>
                                Listed
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- ================= LATEST BOARDINGS ================= -->

<section class="home-section white-section"
         id="latest-boardings">

    <div class="container">

        <div class="section-heading">

            <span class="small-section-badge">
                Latest Listings
            </span>

            <h2>
                Latest Boarding Places
            </h2>

            <p>
                Explore the latest approved boarding places
                available for students.
            </p>

            <div class="heading-line"></div>

        </div>


        @if($latestBoardings->count() > 0)

            <div class="row g-4 justify-content-center">


                @foreach($latestBoardings as $boarding)

                    <div class="col-lg-4 col-md-6">

                        <div class="boarding-card">


                            <!-- IMAGE -->

                            <div class="boarding-image">

                                @if($boarding->image)

                                    <img src="{{ asset('storage/' . $boarding->image) }}"
                                         alt="{{ $boarding->boarding_name }}">

                                @else

                                    <img src="https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800"
                                         alt="Boarding Place">

                                @endif


                                <span class="boarding-status">

                                    <i class="bi bi-check-circle-fill me-1"></i>

                                    Approved

                                </span>

                            </div>


                            <!-- CARD BODY -->

                            <div class="boarding-card-body">


                                <!-- BOARDING NAME -->

                                <h4>
                                    {{ $boarding->boarding_name }}
                                </h4>


                                <!-- LOCATION -->

                                <div class="boarding-location">

                                    <i class="bi bi-geo-alt-fill"></i>

                                    <span>
                                        {{ $boarding->location }}
                                    </span>

                                </div>


                                <!-- PRICE AND BUTTON -->

                                <div class="boarding-card-footer">


                                    <div class="boarding-price">

                                        <small>
                                            Monthly Price
                                        </small>

                                        <strong>
                                            Rs. {{ number_format($boarding->price, 2) }}
                                        </strong>

                                    </div>

                                        <a href="{{ route('login', ['boarding_id' => $boarding->id]) }}"
                                        class="boarding-details-btn">

                                            More Details

                                            <i class="bi bi-arrow-right"></i>

                                        </a>


                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach


            </div>

        @else


            <div class="no-boardings">

                <i class="bi bi-house-x"></i>

                <h5>
                    No Boarding Places Available
                </h5>

                <p class="mb-0">
                    New boarding places will be available soon.
                </p>

            </div>


        @endif

    </div>

</section>
<!-- ================= WHY CHOOSE ================= -->

<section class="home-section light-section why-section"
         id="why-choose">

    <div class="container">

        <div class="section-heading">

            <h2>
                Why Choose Our Platform?
            </h2>

            <p>
                We make finding a student boarding place simple,
                safe and reliable.
            </p>

            <div class="heading-line"></div>

        </div>


        <div class="row g-4">

            <div class="col-lg-3 col-md-6">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-patch-check-fill"></i>
                    </div>

                    <h5>
                        Verified Boarding Owners
                    </h5>

                    <p>
                        Find trusted boarding places with reliable
                        owner information.
                    </p>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-search"></i>
                    </div>

                    <h5>
                        Easy Search
                    </h5>

                    <p>
                        Find boarding places quickly and easily
                        according to your needs.
                    </p>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>

                    <h5>
                        Best Locations
                    </h5>

                    <p>
                        Discover boarding places close to your ATI
                        and preferred locations.
                    </p>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-stars"></i>
                    </div>

                    <h5>
                        Quality Living
                    </h5>

                    <p>
                        Choose comfortable boarding places with
                        useful facilities.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ================= TOP FACILITIES ================= -->

<section class="home-section white-section">

    <div class="container">

        <div class="section-heading">

            <span class="small-section-badge">
                Comfortable Living
            </span>

            <h2>
                Top Facilities
            </h2>

            <p>
                Explore useful facilities available in student
                boarding places.
            </p>

            <div class="heading-line"></div>

        </div>


        <div class="row g-4 justify-content-center">

            <div class="col-lg-3 col-md-6">

                <div class="facility-card">

                    <div class="facility-icon">
                        <i class="bi bi-cup-hot-fill"></i>
                    </div>

                    <h5>Meals / Food</h5>

                    <p>
                        Convenient meal facilities for students.
                    </p>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="facility-card">

                    <div class="facility-icon">
                        <i class="bi bi-car-front-fill"></i>
                    </div>

                    <h5>Parking</h5>

                    <p>
                        Parking facilities for available vehicles.
                    </p>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="facility-card">

                    <div class="facility-icon">
                        <i class="bi bi-door-closed-fill"></i>
                    </div>

                    <h5>Attached Bathroom</h5>

                    <p>
                        Comfortable bathroom facilities.
                    </p>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="facility-card">

                    <div class="facility-icon">
                        <i class="bi bi-fan"></i>
                    </div>

                    <h5>Fan</h5>

                    <p>
                        Comfortable rooms with fan facilities.
                    </p>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="facility-card">

                    <div class="facility-icon">
                        <i class="bi bi-lamp-fill"></i>
                    </div>

                    <h5>Study Table</h5>

                    <p>
                        Dedicated space for study activities.
                    </p>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="facility-card">

                    <div class="facility-icon">
                        <i class="bi bi-house-heart-fill"></i>
                    </div>

                    <h5>Bed & Furniture</h5>

                    <p>
                        Essential furniture for comfortable living.
                    </p>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="facility-card">

                    <div class="facility-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <h5>CCTV / Security</h5>

                    <p>
                        Security facilities for a safer environment.
                    </p>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="facility-card">

                    <div class="facility-icon">
                        <i class="bi bi-droplet-fill"></i>
                    </div>

                    <h5>Water Supply</h5>

                    <p>
                        Reliable water facilities for daily needs.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= HOW IT WORKS ================= -->

<section class="home-section light-section"
         id="how-it-works">

    <div class="container">

        <div class="section-heading">

            <span class="small-section-badge">
                Simple Process
            </span>

            <h2>
                How It Works
            </h2>

            <p>
                Follow these simple steps to access the
                Student Boarding Finder System.
            </p>

            <div class="heading-line"></div>

        </div>


        <div class="row g-4">

            <div class="col-lg-3 col-md-6">

                <div class="step-card">

                    <span class="step-number">01</span>

                    <div class="step-icon">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>

                    <h5>Register</h5>

                    <p>
                        Create an account as a Student or Boarding Owner
                        to access the platform.
                    </p>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="step-card">

                    <span class="step-number">02</span>

                    <div class="step-icon">
                        <i class="bi bi-box-arrow-in-right"></i>
                    </div>

                    <h5>Login</h5>

                    <p>
                        Login securely using your registered email
                        and password.
                    </p>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="step-card">

                    <span class="step-number">03</span>

                    <div class="step-icon">
                        <i class="bi bi-speedometer2"></i>
                    </div>

                    <h5>Access Dashboard</h5>

                    <p>
                        Access the dashboard designed for your
                        specific user role.
                    </p>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="step-card">

                    <span class="step-number">04</span>

                    <div class="step-icon">
                        <i class="bi bi-grid-fill"></i>
                    </div>

                    <h5>Use Features</h5>

                    <p>
                        Search boardings, manage listings and use
                        the features available for your role.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= SERVICES ================= -->

<section class="home-section white-section"
         id="services">

    <div class="container">

        <div class="section-heading">

            <span class="small-section-badge">
                Platform Services
            </span>

            <h2>
                What You Can Do
            </h2>

            <p>
                Our platform provides everything you need to find
                and manage student boarding places.
            </p>

            <div class="heading-line"></div>

        </div>


        <div class="row g-4">

            <div class="col-lg-4 col-md-6">

                <div class="service-card">

                    <div class="service-card-icon">
                        <i class="bi bi-search"></i>
                    </div>

                    <h5>Find Boarding</h5>

                    <p>
                        Search boarding places near your ATI
                        quickly and easily.
                    </p>

                </div>

            </div>


            <div class="col-lg-4 col-md-6">

                <div class="service-card">

                    <div class="service-card-icon">
                        <i class="bi bi-house-add-fill"></i>
                    </div>

                    <h5>List Your Boarding</h5>

                    <p>
                        Boarding owners can add and manage their
                        boarding listings.
                    </p>

                </div>

            </div>


            <div class="col-lg-4 col-md-6">

                <div class="service-card">

                    <div class="service-card-icon">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>

                    <h5>Booking Requests</h5>

                    <p>
                        Students can send and manage booking requests
                        through the platform.
                    </p>

                </div>

            </div>


            <div class="col-lg-4 col-md-6">

                <div class="service-card">

                    <div class="service-card-icon">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>

                    <h5>Location Search</h5>

                    <p>
                        Find boarding places based on your
                        preferred location.
                    </p>

                </div>

            </div>


            <div class="col-lg-4 col-md-6">

                <div class="service-card">

                    <div class="service-card-icon">
                        <i class="bi bi-star-fill"></i>
                    </div>

                    <h5>Reviews & Ratings</h5>

                    <p>
                        Read student reviews and ratings before
                        choosing a boarding place.
                    </p>

                </div>

            </div>


            <div class="col-lg-4 col-md-6">

                <div class="service-card">

                    <div class="service-card-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <h5>Admin Approved Listings</h5>

                    <p>
                        Boarding listings are reviewed before being
                        available on the platform.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= CTA ================= -->

<section class="home-cta">

    <div class="container">

        <div class="row align-items-center cta-content">

            <div class="col-lg-8">

                <span class="cta-badge">
                    Join Our Platform
                </span>

                <h2>
                    Start Your Student Boarding Journey Today
                </h2>

                <p>
                    Whether you are a student searching for a comfortable
                    boarding place or a boarding owner looking to reach more
                    students, our platform makes the process simple,
                    secure and reliable.
                </p>

            </div>


            <div class="col-lg-4 text-center text-lg-end mt-4 mt-lg-0">

                <a href="#"
                   class="cta-button"
                   data-bs-toggle="modal"
                   data-bs-target="#signupModal">

                    Sign Up Now

                    <i class="bi bi-person-plus-fill"></i>

                </a>

            </div>

        </div>

    </div>

</section>


<!-- ================= FOOTER ================= -->

<footer class="home-footer"
        id="contact">

    <div class="container">

        <div class="row">

            <div class="col-lg-4 mb-4">

                <div class="footer-brand">

                    <i class="bi bi-house-door-fill"></i>

                    Student Boarding Finder

                </div>

                <p>
                    A secure platform that helps students find trusted
                    boarding places and helps boarding owners connect
                    with students easily.
                </p>

            </div>


            <div class="col-lg-2 col-md-6 mb-4">

                <h5>Quick Links</h5>

                <ul class="footer-links">

                    <li>
                        <a href="/">Home</a>
                    </li>

                    <li>
                        <a href="#why-choose">About</a>
                    </li>

                    <li>
                        <a href="#services">Services</a>
                    </li>

                    <li>
                        <a href="#contact">Contact</a>
                    </li>

                </ul>

            </div>


            <div class="col-lg-3 col-md-6 mb-4">

                <h5>Platform</h5>

                <ul class="footer-links">

                    <li>
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Boarding Listings
                    </li>

                    <li>
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Safe & Secure
                    </li>

                    <li>
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Easy Registration
                    </li>

                    <li>
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Reviews & Ratings
                    </li>

                </ul>

            </div>


            <div class="col-lg-3 mb-4 footer-contact">

                <h5>Contact</h5>

                <p>
                    <i class="bi bi-envelope-fill"></i>
                    milashamilasha26@gmail.com
                </p>

                <p>
                    <i class="bi bi-telephone-fill"></i>
                    +94 70 455 0013
                </p>

                <p>
                    <i class="bi bi-geo-alt-fill"></i>
                    Advanced Technological Institute
                </p>

            </div>

        </div>


        <div class="footer-bottom">

            <p class="mb-0">
                © 2026 Student Boarding Finder System |
                All Rights Reserved
            </p>

        </div>

    </div>

</footer>

@endsection