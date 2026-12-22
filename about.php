<?php

include('header.php');

?>

<style>

/* =========================================================
   UIU LIBRARY - PUBLIC ABOUT PAGE
   SAME NAVBAR AS HOME PAGE
========================================================= */


/* =========================================================
   GLOBAL
========================================================= */

html,
body {

    margin: 0 !important;

    padding: 0 !important;

    width: 100% !important;

    max-width: 100% !important;

}


body {

    background: #f4f7fb !important;

    color: #172033 !important;

    font-family:
        -apple-system,
        BlinkMacSystemFont,
        "Segoe UI",
        Roboto,
        Arial,
        sans-serif !important;

    overflow-x: hidden !important;

}


/* =========================================================
   NAVBAR
========================================================= */

.uiu-public-navbar {

    position: fixed !important;

    top: 0 !important;

    left: 0 !important;

    right: 0 !important;

    width: 100% !important;

    height: 64px !important;

    z-index: 99999 !important;

    margin: 0 !important;

    padding: 0 !important;

    background: #101828 !important;

    box-shadow:
        0 4px 18px
        rgba(15, 23, 42, 0.16);

}


.uiu-navbar-inner {

    width: 100%;

    max-width: 1200px;

    height: 64px;

    margin: 0 auto;

    padding: 0 10px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    box-sizing: border-box;

}


/* =========================================================
   BRAND
========================================================= */

.uiu-navbar-brand {

    position: relative;

    height: 64px;

    display: flex;

    align-items: center;

    gap: 9px;

    padding-left: 7px;

    color: #ffffff !important;

    font-size: 16px;

    font-weight: 750;

    text-decoration: none !important;

    white-space: nowrap;

}


.uiu-navbar-brand::before {

    content: "";

    width: 4px;

    height: 30px;

    margin-right: 2px;

    background: #f97316;

    border-radius: 4px;

}


.uiu-navbar-brand i {

    color: #f97316;

    font-size: 16px;

}


.uiu-navbar-brand:hover {

    color: #ffffff !important;

    text-decoration: none !important;

}


/* =========================================================
   NAVIGATION
========================================================= */

.uiu-public-nav {

    height: 64px;

    display: flex;

    align-items: center;

    gap: 3px;

    margin: 0;

    padding: 0;

    list-style: none;

}


.uiu-public-nav li {

    position: relative;

    height: 64px;

    margin: 0;

    padding: 0;

}


.uiu-public-nav a {

    position: relative;

    height: 64px;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    padding: 0 18px;

    color: #cbd5e1;

    background: transparent;

    border: none;

    font-size: 12px;

    font-weight: 650;

    line-height: 64px;

    text-decoration: none !important;

    transition:
        color .18s ease,
        background .18s ease;

}


.uiu-public-nav a i {

    color: #94a3b8;

    font-size: 13px;

    transition:
        color .18s ease;

}


.uiu-public-nav a:hover {

    color: #ffffff;

    background:
        rgba(255,255,255,.055);

}


.uiu-public-nav a:hover i {

    color: #fb923c;

}


/* =========================================================
   ACTIVE ABOUT
========================================================= */

.uiu-public-nav li.active a {

    color: #ffffff;

    background:
        rgba(249,115,22,.12);

}


.uiu-public-nav li.active a i {

    color: #f97316;

}


.uiu-public-nav li.active a::after {

    content: "";

    position: absolute;

    left: 15px;

    right: 15px;

    bottom: 0;

    height: 3px;

    background: #f97316;

    border-radius:
        3px 3px 0 0;

}


/* =========================================================
   PAGE
========================================================= */

.library-about-page {

    width: 92% !important;

    max-width: 1200px !important;

    margin: 0 auto 50px !important;

    padding-top: 88px !important;

    box-sizing: border-box;

}


/* =========================================================
   HERO
========================================================= */

.library-about-hero {

    position: relative;

    overflow: hidden;

    min-height: 240px;

    display: flex;

    align-items: center;

    margin: 0 0 20px;

    padding: 38px 42px;

    background:
        linear-gradient(
            135deg,
            #101828 0%,
            #172033 65%,
            #1e293b 100%
        );

    border-radius: 17px;

    box-shadow:
        0 12px 35px
        rgba(15, 23, 42, 0.16);

}


.library-about-hero::before {

    content: "";

    position: absolute;

    left: 0;

    top: 0;

    bottom: 0;

    width: 6px;

    background: #f97316;

}


.library-about-hero::after {

    content: "";

    position: absolute;

    width: 280px;

    height: 280px;

    right: -100px;

    top: -120px;

    border-radius: 50%;

    background:
        rgba(249,115,22,.13);

    pointer-events: none;

}


.library-about-hero-content {

    position: relative;

    z-index: 2;

    max-width: 760px;

}


.library-about-eyebrow {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    margin-bottom: 13px;

    padding: 6px 11px;

    color: #fdba74;

    background:
        rgba(249,115,22,.13);

    border: 1px solid
        rgba(249,115,22,.28);

    border-radius: 20px;

    font-size: 10px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: .8px;

}


.library-about-eyebrow i {

    color: #f97316;

}


.library-about-hero h1 {

    margin: 0 0 12px;

    color: #ffffff;

    font-size: 34px;

    font-weight: 750;

    line-height: 1.2;

    letter-spacing: -.7px;

}


.library-about-hero p {

    margin: 0;

    color: #cbd5e1;

    font-size: 14px;

    line-height: 1.7;

}


/* =========================================================
   ABOUT CARD
========================================================= */

.library-about-card {

    width: 100% !important;

    margin: 0 0 18px 0 !important;

    padding: 28px 30px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 15px;

    box-shadow:
        0 7px 24px
        rgba(15,23,42,.055);

}


.library-about-card-title {

    margin: 0 0 16px;

    color: #182230;

    font-size: 21px;

    font-weight: 700;

    line-height: 1.3;

}


.library-about-card-title::before {

    content: "";

    display: inline-block;

    width: 4px;

    height: 21px;

    margin-right: 10px;

    vertical-align: -3px;

    background: #f97316;

    border-radius: 4px;

}


.library-about-description {

    margin: 0;

    color: #596579;

    font-size: 14px;

    line-height: 1.9;

    text-align: justify;

}


/* =========================================================
   SERVICES
========================================================= */

.library-services-card {

    width: 100% !important;

    margin: 0 0 18px 0 !important;

    padding: 27px 30px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 15px;

    box-shadow:
        0 7px 24px
        rgba(15,23,42,.055);

}


.library-services-title {

    margin: 0 0 20px;

    color: #182230;

    font-size: 21px;

    font-weight: 700;

}


.library-services-title i {

    color: #f97316;

    margin-right: 8px;

}


.library-services-grid {

    display: grid !important;

    grid-template-columns:
        repeat(2,minmax(0,1fr));

    gap: 11px;

    width: 100%;

    margin: 0;

    padding: 0;

}


.library-service-item {

    min-width: 0;

    min-height: 50px;

    display: flex;

    align-items: center;

    gap: 11px;

    padding: 10px 13px;

    color: #475569;

    background: #f8fafc;

    border: 1px solid #e5e7eb;

    border-radius: 9px;

    font-size: 12px;

    font-weight: 600;

    line-height: 1.4;

    transition:
        background .18s ease,
        border-color .18s ease,
        transform .18s ease;

}


.library-service-item:hover {

    background: #fff7ed;

    border-color: #fed7aa;

    transform: translateY(-1px);

}


.library-service-icon {

    width: 30px;

    height: 30px;

    min-width: 30px;

    flex: 0 0 30px;

    display: flex;

    align-items: center;

    justify-content: center;

    color: #f97316;

    background: #fff4e8;

    border-radius: 8px;

    font-size: 13px;

}


/* =========================================================
   INFORMATION GRID
========================================================= */

.library-info-grid {

    display: grid !important;

    grid-template-columns:
        minmax(0,1fr)
        minmax(0,1fr);

    gap: 20px;

    width: 100% !important;

    margin: 0 0 18px 0 !important;

    padding: 0 !important;

    clear: both !important;

}


.library-info-card {

    position: relative;

    display: block !important;

    float: none !important;

    width: 100% !important;

    max-width: 100% !important;

    min-width: 0 !important;

    height: auto !important;

    margin: 0 !important;

    padding: 25px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 15px;

    box-shadow:
        0 7px 24px
        rgba(15,23,42,.055);

    overflow: hidden;

}


.library-info-title {

    margin: 0 0 18px;

    color: #182230;

    font-size: 19px;

    font-weight: 700;

    line-height: 1.35;

}


.library-info-title i {

    color: #f97316;

    margin-right: 7px;

}


/* =========================================================
   HOURS
========================================================= */

.library-hours-list {

    width: 100% !important;

    margin: 0 !important;

    padding: 0 !important;

}


.library-hours-row {

    width: 100% !important;

    min-height: 49px;

    display: flex !important;

    align-items: center !important;

    justify-content: space-between !important;

    gap: 15px;

    padding: 12px 0;

    border-bottom: 1px solid #e5e7eb;

}


.library-hours-row:last-child {

    border-bottom: none;

}


.library-hours-day {

    color: #475569;

    font-size: 12px;

    font-weight: 650;

    line-height: 1.45;

}


.library-hours-time {

    color: #182230;

    font-size: 12px;

    font-weight: 700;

    line-height: 1.45;

    text-align: right;

}


/* =========================================================
   INFORMATION TABLE
========================================================= */

.library-information-table {

    display: table !important;

    width: 100% !important;

    max-width: 100% !important;

    margin: 0 !important;

    padding: 0 !important;

    border-collapse: collapse !important;

    border-spacing: 0 !important;

    table-layout: fixed !important;

    background: transparent !important;

}


.library-information-table tr {

    width: 100% !important;

    border-bottom: 1px solid #e5e7eb;

}


.library-information-table tr:last-child {

    border-bottom: none;

}


.library-information-table td {

    padding: 12px 4px !important;

    color: #596579;

    font-size: 12px;

    line-height: 1.5;

    vertical-align: top;

    word-break: normal;

    overflow-wrap: anywhere;

    background: transparent !important;

}


.library-information-table td:first-child {

    width: 30% !important;

    color: #182230;

    font-weight: 700;

}


.library-information-table td:last-child {

    width: 70% !important;

}


.library-information-table a {

    color: #2563eb;

    font-weight: 650;

    text-decoration: none;

}


.library-information-table a:hover {

    color: #1d4ed8;

    text-decoration: underline;

}


/* =========================================================
   CTA
========================================================= */

.library-about-cta {

    width: 100% !important;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    margin: 0 !important;

    padding: 22px 25px;

    background: #fff7ed;

    border: 1px solid #fed7aa;

    border-radius: 13px;

}


.library-about-cta-text {

    min-width: 0;

}


.library-about-cta h3 {

    margin: 0 0 5px;

    color: #182230;

    font-size: 17px;

    font-weight: 700;

}


.library-about-cta p {

    margin: 0;

    color: #667085;

    font-size: 11px;

    line-height: 1.5;

}


.library-about-cta-button {

    flex: 0 0 auto;

    min-height: 38px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    padding: 0 15px;

    color: #ffffff !important;

    background: #f97316 !important;

    border-radius: 8px;

    font-size: 11px;

    font-weight: 700;

    line-height: 38px;

    text-decoration: none !important;

}


.library-about-cta-button:hover {

    color: #ffffff !important;

    background: #ea580c !important;

}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1000px) {

    .uiu-navbar-brand {

        font-size: 14px;

    }


    .uiu-public-nav a {

        padding: 0 13px;

    }


    .library-about-page {

        width: 94% !important;

    }


    .library-about-hero {

        padding: 35px;

    }


    .library-about-hero h1 {

        font-size: 29px;

    }


    .library-info-grid {

        grid-template-columns:
            1fr !important;

        gap: 16px;

    }

}


/* =========================================================
   MOBILE NAVBAR
========================================================= */

@media (max-width: 767px) {

    .uiu-public-navbar {

        height: auto !important;

        min-height: 60px;

    }


    .uiu-navbar-inner {

        height: auto !important;

        min-height: 60px;

        display: block;

        padding: 0 12px;

    }


    .uiu-navbar-brand {

        height: 60px;

    }


    .uiu-public-nav {

        height: 43px;

        width: 100%;

        overflow-x: auto;

        justify-content: space-between;

        border-top: 1px solid #263449;

    }


    .uiu-public-nav li {

        height: 43px;

        flex: 1 0 auto;

    }


    .uiu-public-nav a {

        height: 43px;

        padding: 0 13px;

        font-size: 10px;

        line-height: 43px;

    }


    .uiu-public-nav li.active a::after {

        left: 10px;

        right: 10px;

        bottom: 0;

    }


    .library-about-page {

        width: 92% !important;

        padding-top: 118px !important;

    }


    .library-about-hero {

        min-height: 0;

        display: block;

        padding: 30px 23px;

        border-radius: 14px;

    }


    .library-about-hero h1 {

        font-size: 25px;

    }


    .library-about-hero p {

        font-size: 12px;

    }


    .library-about-card,
    .library-services-card,
    .library-info-card {

        padding: 21px 18px;

    }


    .library-about-card-title,
    .library-services-title {

        font-size: 19px;

    }


    .library-about-description {

        font-size: 12px;

        line-height: 1.8;

    }


    .library-services-grid {

        grid-template-columns:
            1fr !important;

    }


    .library-service-item {

        min-height: 46px;

    }


    .library-info-grid {

        display: block !important;

    }


    .library-info-card {

        width: 100% !important;

        margin: 0 0 16px 0 !important;

    }


    .library-info-card:last-child {

        margin-bottom: 0 !important;

    }


    .library-hours-row {

        display: block !important;

        min-height: 0;

    }


    .library-hours-time {

        display: block;

        margin-top: 4px;

        text-align: left;

    }


    .library-information-table {

        table-layout: auto !important;

    }


    .library-information-table td {

        display: block !important;

        width: 100% !important;

        padding: 6px 4px !important;

    }


    .library-information-table tr {

        display: block !important;

        padding: 7px 0;

    }


    .library-about-cta {

        display: block !important;

        padding: 19px;

    }


    .library-about-cta-button {

        width: 100%;

        margin-top: 12px;

    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .library-about-page {

        width: 94% !important;

        padding-top: 116px !important;

    }


    .library-about-hero h1 {

        font-size: 22px;

    }


    .library-about-eyebrow {

        font-size: 9px;

    }

}

</style>


<!-- =========================================================
     PUBLIC NAVBAR
========================================================= -->

<nav class="uiu-public-navbar">


    <div class="uiu-navbar-inner">


        <!-- BRAND -->

        <a
            href="index.php"
            class="uiu-navbar-brand"
        >

            <i class="icon-book"></i>

            UIU Library

        </a>


        <!-- NAVIGATION -->

        <ul class="uiu-public-nav">


            <!-- HOME -->

            <li>

                <a href="index.php">

                    <i class="icon-home"></i>

                    Home

                </a>

            </li>


            <!-- ABOUT - ACTIVE -->

            <li class="active">

                <a href="about.php">

                    <i class="icon-info-sign"></i>

                    About

                </a>

            </li>


            <!-- GALLERY -->

            <li>

                <a href="photos.php">

                    <i class="icon-picture"></i>

                    Gallery

                </a>

            </li>


            <!-- LOGIN -->

            <li>

                <a href="login1.php">

                    <i class="icon-signin"></i>

                    Login

                </a>

            </li>


        </ul>


    </div>

</nav>


<!-- =========================================================
     ABOUT PAGE
========================================================= -->

<div class="library-about-page">


    <!-- =====================================================
         HERO
    ====================================================== -->

    <section class="library-about-hero">


        <div class="library-about-hero-content">


            <div class="library-about-eyebrow">

                <i class="icon-book"></i>

                United International University

            </div>


            <h1>

                UIU Central Library

            </h1>


            <p>

                A modern academic resource centre supporting
                education, research, innovation and lifelong learning.

            </p>


        </div>


    </section>



    <!-- =====================================================
         ABOUT
    ====================================================== -->

    <section class="library-about-card">


        <h2 class="library-about-card-title">

            About the Library

        </h2>


        <p class="library-about-description">

            The United International University (UIU) Central Library
            is a modern academic resource centre committed to
            supporting education, research, innovation and lifelong
            learning.

            The library provides a rich collection of printed books,
            reference materials, journals, theses, dissertations,
            e-books and online databases. Students, faculty members
            and researchers have access to a comfortable learning
            environment equipped with modern facilities including
            high-speed internet, digital resources and online library
            services.

            Through the Library Management System, users can search
            the catalogue, borrow books, manage library accounts and
            access important library information anytime.

        </p>


    </section>



    <!-- =====================================================
         SERVICES
    ====================================================== -->

    <section class="library-services-card">


        <h2 class="library-services-title">

            <i class="icon-th-large"></i>

            Library Services

        </h2>


        <div class="library-services-grid">


            <div class="library-service-item">

                <span class="library-service-icon">

                    <i class="icon-book"></i>

                </span>

                Printed Books & Reference Collection

            </div>


            <div class="library-service-item">

                <span class="library-service-icon">

                    <i class="icon-download-alt"></i>

                </span>

                Digital Library & E-books

            </div>


            <div class="library-service-item">

                <span class="library-service-icon">

                    <i class="icon-file"></i>

                </span>

                National & International Journals

            </div>


            <div class="library-service-item">

                <span class="library-service-icon">

                    <i class="icon-search"></i>

                </span>

                Online Public Access Catalogue (OPAC)

            </div>


            <div class="library-service-item">

                <span class="library-service-icon">

                    <i class="icon-globe"></i>

                </span>

                Internet & Wi-Fi Facilities

            </div>


            <div class="library-service-item">

                <span class="library-service-icon">

                    <i class="icon-eye-open"></i>

                </span>

                Quiet Reading & Study Areas

            </div>


            <div class="library-service-item">

                <span class="library-service-icon">

                    <i class="icon-bookmark"></i>

                </span>

                Research Support Services

            </div>


            <div class="library-service-item">

                <span class="library-service-icon">

                    <i class="icon-refresh"></i>

                </span>

                Borrowing & Returning Books

            </div>


        </div>


    </section>



    <!-- =====================================================
         INFORMATION
    ====================================================== -->

    <div class="library-info-grid">


        <!-- LIBRARY HOURS -->

        <section class="library-info-card">


            <h2 class="library-info-title">

                <i class="icon-time"></i>

                Library Hours

            </h2>


            <div class="library-hours-list">


                <div class="library-hours-row">


                    <span class="library-hours-day">

                        Sunday – Thursday

                    </span>


                    <span class="library-hours-time">

                        9:00 AM – 8:00 PM

                    </span>


                </div>


                <div class="library-hours-row">


                    <span class="library-hours-day">

                        Friday & Saturday

                    </span>


                    <span class="library-hours-time">

                        Closed / As Announced

                    </span>


                </div>


            </div>


        </section>



        <!-- LIBRARY INFORMATION -->

        <section class="library-info-card">


            <h2 class="library-info-title">

                <i class="icon-info-sign"></i>

                Library Information

            </h2>


            <table class="library-information-table">


                <tbody>


                    <tr>

                        <td>
                            Library
                        </td>

                        <td>
                            United International University Central Library
                        </td>

                    </tr>


                    <tr>

                        <td>
                            University
                        </td>

                        <td>
                            United International University (UIU)
                        </td>

                    </tr>


                    <tr>

                        <td>
                            Location
                        </td>

                        <td>
                            United City, Madani Avenue, Dhaka 1212, Bangladesh
                        </td>

                    </tr>


                    <tr>

                        <td>
                            Website
                        </td>

                        <td>

                            <a
                                href="https://www.uiu.ac.bd"
                                target="_blank"
                                rel="noopener noreferrer"
                            >

                                www.uiu.ac.bd

                            </a>

                        </td>

                    </tr>


                </tbody>


            </table>


        </section>


    </div>



    <!-- =====================================================
         CTA
    ====================================================== -->

    <section class="library-about-cta">


        <div class="library-about-cta-text">


            <h3>

                Explore the UIU Library

            </h3>


            <p>

                Discover library resources and information
                through the UIU online platform.

            </p>


        </div>


        <a
            href="https://www.uiu.ac.bd"
            target="_blank"
            rel="noopener noreferrer"
            class="library-about-cta-button"
        >

            <i class="icon-external-link"></i>

            Visit UIU Website

        </a>


    </section>


</div>


<?php

include('footer.php');

?>