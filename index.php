<?php

include('header.php');

?>

<style>

/* =========================================================
   UIU LIBRARY - PUBLIC HOME PAGE
   SAME DESIGN LANGUAGE AS GALLERY
   NO HEAD.PHP
   NO LARGE HEADER IMAGE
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
   BRAND LEFT / LINKS RIGHT
========================================================= */

.uiu-public-navbar {

    position: fixed !important;

    top: 0 !important;

    left: 0 !important;

    right: 0 !important;

    width: 100% !important;

    height: 64px !important;

    margin: 0 !important;

    padding: 0 !important;

    z-index: 99999 !important;

    background: #101828 !important;

    box-shadow:
        0 4px 18px
        rgba(15, 23, 42, 0.16) !important;

}


.uiu-navbar-inner {

    width: 100% !important;

    max-width: 1200px !important;

    height: 64px !important;

    margin: 0 auto !important;

    padding: 0 12px !important;

    display: flex !important;

    align-items: center !important;

    justify-content: space-between !important;

    box-sizing: border-box !important;

}


/* =========================================================
   BRAND
========================================================= */

.uiu-navbar-brand {

    position: relative;

    flex: 0 0 auto;

    height: 64px;

    display: flex;

    align-items: center;

    gap: 9px;

    padding-left: 7px;

    padding-right: 20px;

    color: #ffffff !important;

    font-size: 16px;

    font-weight: 750;

    line-height: 64px;

    white-space: nowrap;

    text-decoration: none !important;

}


.uiu-navbar-brand::before {

    content: "";

    width: 4px;

    height: 30px;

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

    flex: 0 0 auto;

    height: 64px;

    display: flex;

    align-items: center;

    justify-content: flex-end;

    gap: 3px;

    margin: 0 !important;

    padding: 0 !important;

    list-style: none !important;

}


.uiu-public-nav li {

    position: relative;

    height: 64px;

    margin: 0 !important;

    padding: 0 !important;

}


.uiu-public-nav li a {

    position: relative;

    height: 64px;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    padding: 0 17px;

    color: #cbd5e1 !important;

    background: transparent !important;

    border: none !important;

    border-radius: 0 !important;

    font-size: 12px;

    font-weight: 650;

    line-height: 64px;

    text-decoration: none !important;

    text-shadow: none !important;

    white-space: nowrap;

    transition:
        color .18s ease,
        background .18s ease;

}


.uiu-public-nav li a i {

    color: #94a3b8 !important;

    font-size: 13px;

}


.uiu-public-nav li a:hover {

    color: #ffffff !important;

    background:
        rgba(255,255,255,.055) !important;

}


.uiu-public-nav li a:hover i {

    color: #fb923c !important;

}


/* ACTIVE HOME */

.uiu-public-nav li.active a,
.uiu-public-nav li.active a:hover,
.uiu-public-nav li.active a:focus {

    color: #ffffff !important;

    background:
        rgba(249,115,22,.12) !important;

}


.uiu-public-nav li.active a i {

    color: #f97316 !important;

}


.uiu-public-nav li.active a::after {

    content: "";

    position: absolute;

    left: 14px;

    right: 14px;

    bottom: 0;

    height: 3px;

    background: #f97316;

    border-radius:
        3px 3px 0 0;

}


/* =========================================================
   MAIN PAGE
========================================================= */

.uiu-home-page {

    width: 92% !important;

    max-width: 1200px !important;

    margin: 0 auto 50px !important;

    padding-top: 88px !important;

    box-sizing: border-box !important;

}


/* =========================================================
   HOME HERO
========================================================= */

.uiu-home-hero {

    position: relative;

    overflow: hidden;

    width: 100%;

    margin-bottom: 18px;

    padding: 30px 32px;

    background:
        linear-gradient(
            135deg,
            #101828 0%,
            #172033 65%,
            #1e293b 100%
        );

    border-radius: 15px;

    box-shadow:
        0 10px 30px
        rgba(15,23,42,.11);

}


.uiu-home-hero::before {

    content: "";

    position: absolute;

    top: 0;

    bottom: 0;

    left: 0;

    width: 6px;

    background: #f97316;

}


.uiu-home-hero::after {

    content: "";

    position: absolute;

    width: 230px;

    height: 230px;

    right: -85px;

    top: -100px;

    border-radius: 50%;

    background:
        rgba(249,115,22,.12);

    pointer-events: none;

}


.uiu-home-hero-content {

    position: relative;

    z-index: 2;

    max-width: 900px;

}


.uiu-home-eyebrow {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    margin-bottom: 11px;

    padding: 6px 11px;

    color: #fdba74;

    background:
        rgba(249,115,22,.12);

    border: 1px solid
        rgba(249,115,22,.25);

    border-radius: 20px;

    font-size: 9px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: .8px;

}


.uiu-home-eyebrow i {

    color: #f97316;

}


.uiu-home-title {

    margin: 0 0 9px;

    color: #ffffff;

    font-size: 29px;

    font-weight: 750;

    line-height: 1.25;

}


.uiu-home-title span {

    color: #fb923c;

}


.uiu-home-description {

    margin: 0;

    color: #cbd5e1;

    font-size: 12px;

    line-height: 1.75;

}


/* =========================================================
   QUICK INFORMATION
========================================================= */

.uiu-home-quick {

    display: grid;

    grid-template-columns:
        repeat(3, minmax(0,1fr));

    gap: 10px;

    margin-top: 18px;

}


.uiu-home-quick-item {

    min-width: 0;

    padding: 11px;

    background:
        rgba(255,255,255,.05);

    border: 1px solid
        rgba(255,255,255,.08);

    border-radius: 8px;

}


.uiu-home-quick-item i {

    color: #fb923c;

    margin-right: 5px;

}


.uiu-home-quick-item strong {

    display: block;

    margin-bottom: 3px;

    color: #ffffff;

    font-size: 10px;

}


.uiu-home-quick-item span {

    display: block;

    color: #94a3b8;

    font-size: 9px;

    line-height: 1.4;

}


/* =========================================================
   SLIDER
========================================================= */

.uiu-home-slider {

    width: 100%;

    margin-bottom: 18px;

    padding: 13px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 15px;

    box-shadow:
        0 7px 24px
        rgba(15,23,42,.055);

    overflow: hidden;

    box-sizing: border-box;

}


.uiu-home-slider .pix_diapo {

    width: 100% !important;

    max-width: 100% !important;

    margin: 0 auto !important;

}


.uiu-home-slider img {

    max-width: 100% !important;

}


/* =========================================================
   SERVICES / INFORMATION
========================================================= */

.uiu-home-info-card {

    width: 100%;

    margin-bottom: 18px;

    padding: 25px 28px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 15px;

    box-shadow:
        0 7px 24px
        rgba(15,23,42,.055);

}


.uiu-home-section-title {

    margin: 0 0 8px;

    color: #182230;

    font-size: 20px;

    font-weight: 700;

}


.uiu-home-section-title i {

    color: #f97316;

    margin-right: 7px;

}


.uiu-home-section-text {

    margin: 0;

    color: #667085;

    font-size: 12px;

    line-height: 1.75;

}


/* =========================================================
   SERVICE GRID
========================================================= */

.uiu-home-services {

    display: grid;

    grid-template-columns:
        repeat(4, minmax(0,1fr));

    gap: 10px;

    margin-top: 18px;

}


.uiu-home-service {

    padding: 13px;

    background: #f8fafc;

    border: 1px solid #e5e7eb;

    border-radius: 9px;

}


.uiu-home-service-icon {

    width: 30px;

    height: 30px;

    display: flex;

    align-items: center;

    justify-content: center;

    margin-bottom: 8px;

    color: #f97316;

    background: #fff4e8;

    border-radius: 8px;

}


.uiu-home-service strong {

    display: block;

    margin-bottom: 3px;

    color: #182230;

    font-size: 10px;

}


.uiu-home-service span {

    display: block;

    color: #667085;

    font-size: 9px;

    line-height: 1.45;

}


/* =========================================================
   CTA
========================================================= */

.uiu-home-cta {

    width: 100%;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    padding: 18px 20px;

    background: #fff7ed;

    border: 1px solid #fed7aa;

    border-radius: 11px;

    box-sizing: border-box;

}


.uiu-home-cta-content {

    min-width: 0;

}


.uiu-home-cta h3 {

    margin: 0 0 4px;

    color: #182230;

    font-size: 16px;

    font-weight: 700;

}


.uiu-home-cta p {

    margin: 0;

    color: #667085;

    font-size: 10px;

    line-height: 1.5;

}


.uiu-home-cta-button {

    flex: 0 0 auto;

    min-height: 36px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    padding: 0 14px;

    color: #ffffff !important;

    background: #f97316 !important;

    border-radius: 7px;

    font-size: 10px;

    font-weight: 700;

    line-height: 36px;

    text-decoration: none !important;

}


.uiu-home-cta-button:hover {

    color: #ffffff !important;

    background: #ea580c !important;

}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1000px) {

    .uiu-navbar-inner {

        padding: 0 8px;

    }


    .uiu-navbar-brand {

        font-size: 14px;

    }


    .uiu-public-nav li a {

        padding: 0 13px;

    }


    .uiu-home-page {

        width: 94% !important;

    }


    .uiu-home-services {

        grid-template-columns:
            repeat(2,minmax(0,1fr));

    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 767px) {

    .uiu-public-navbar {

        height: auto !important;

        min-height: 60px;

    }


    .uiu-navbar-inner {

        height: auto !important;

        min-height: 60px;

        display: flex !important;

        flex-direction: column !important;

        align-items: stretch !important;

        padding: 0 10px !important;

    }


    .uiu-navbar-brand {

        height: 60px;

        min-height: 60px;

    }


    .uiu-public-nav {

        width: 100%;

        height: 44px;

        min-height: 44px;

        justify-content: space-between;

        overflow-x: auto;

        border-top: 1px solid #263449;

    }


    .uiu-public-nav li {

        height: 44px;

        flex: 1 0 auto;

    }


    .uiu-public-nav li a {

        height: 44px;

        padding: 0 13px;

        font-size: 10px;

        line-height: 44px;

    }


    .uiu-public-nav li.active a::after {

        left: 10px;

        right: 10px;

    }


    .uiu-home-page {

        width: 92% !important;

        padding-top: 118px !important;

    }


    .uiu-home-hero {

        padding: 25px 20px;

        border-radius: 13px;

    }


    .uiu-home-title {

        font-size: 23px;

    }


    .uiu-home-description {

        font-size: 11px;

    }


    .uiu-home-quick {

        grid-template-columns: 1fr;

    }


    .uiu-home-slider {

        padding: 9px;

    }


    .uiu-home-info-card {

        padding: 21px 18px;

    }


    .uiu-home-services {

        grid-template-columns: 1fr;

    }


    .uiu-home-cta {

        display: block;

        padding: 17px;

    }


    .uiu-home-cta-button {

        width: 100%;

        margin-top: 11px;

    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .uiu-home-page {

        width: 94% !important;

        padding-top: 116px !important;

    }


    .uiu-home-title {

        font-size: 21px;

    }

}

</style>


<!-- =========================================================
     PUBLIC NAVBAR
========================================================= -->

<nav class="uiu-public-navbar">


    <div class="uiu-navbar-inner">


        <!-- LEFT -->

        <a
            href="index.php"
            class="uiu-navbar-brand"
        >

            <i class="icon-book"></i>

            UIU Library

        </a>



        <!-- RIGHT -->

        <ul class="uiu-public-nav">


            <li class="active">

                <a href="index.php">

                    <i class="icon-home"></i>

                    Home

                </a>

            </li>


            <li>

                <a href="about.php">

                    <i class="icon-info-sign"></i>

                    About

                </a>

            </li>


            <li>

                <a href="photos.php">

                    <i class="icon-picture"></i>

                    Gallery

                </a>

            </li>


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
     HOME PAGE
========================================================= -->

<div class="uiu-home-page">


    <!-- =====================================================
         HERO
    ====================================================== -->

    <section class="uiu-home-hero">


        <div class="uiu-home-hero-content">


            <div class="uiu-home-eyebrow">

                <i class="icon-book"></i>

                United International University

            </div>


            <h1 class="uiu-home-title">

                UIU Central Library

                <span>
                    Management System
                </span>

            </h1>


            <p class="uiu-home-description">

                Welcome to the United International University
                Central Library. Explore library resources,
                discover books and access the library system
                through a modern online platform.

            </p>



            <!-- QUICK INFO -->

            <div class="uiu-home-quick">


                <div class="uiu-home-quick-item">

                    <strong>

                        <i class="icon-book"></i>

                        Library Collection

                    </strong>

                    <span>

                        Books, journals, theses and
                        digital resources.

                    </span>

                </div>


                <div class="uiu-home-quick-item">

                    <strong>

                        <i class="icon-search"></i>

                        Online Catalogue

                    </strong>

                    <span>

                        Search and explore available
                        library resources.

                    </span>

                </div>


                <div class="uiu-home-quick-item">

                    <strong>

                        <i class="icon-user"></i>

                        Library Accounts

                    </strong>

                    <span>

                        Manage borrowing, requests
                        and library services.

                    </span>

                </div>


            </div>


        </div>


    </section>



    <!-- =====================================================
         SLIDER
    ====================================================== -->

    <section class="uiu-home-slider">


        <?php

        include('slider.php');

        ?>


    </section>



    <!-- =====================================================
         LIBRARY INFORMATION
    ====================================================== -->

    <section class="uiu-home-info-card">


        <h2 class="uiu-home-section-title">

            <i class="icon-info-sign"></i>

            About the UIU Central Library

        </h2>


        <p class="uiu-home-section-text">

            The United International University (UIU) Central
            Library is a modern academic resource centre
            dedicated to supporting education, research and
            innovation.

            Located at United City, Madani Avenue, Dhaka,
            the library provides textbooks, journals,
            research papers, theses, e-books and digital
            resources for students and faculty members.

        </p>



        <!-- SERVICES -->

        <div class="uiu-home-services">


            <div class="uiu-home-service">


                <div class="uiu-home-service-icon">

                    <i class="icon-book"></i>

                </div>


                <strong>

                    Books & References

                </strong>


                <span>

                    Extensive academic book
                    and reference collections.

                </span>


            </div>



            <div class="uiu-home-service">


                <div class="uiu-home-service-icon">

                    <i class="icon-globe"></i>

                </div>


                <strong>

                    Digital Resources

                </strong>


                <span>

                    Access digital materials
                    and online resources.

                </span>


            </div>



            <div class="uiu-home-service">


                <div class="uiu-home-service-icon">

                    <i class="icon-search"></i>

                </div>


                <strong>

                    Online Catalogue

                </strong>


                <span>

                    Find available books and
                    library resources quickly.

                </span>


            </div>



            <div class="uiu-home-service">


                <div class="uiu-home-service-icon">

                    <i class="icon-user"></i>

                </div>


                <strong>

                    Member Services

                </strong>


                <span>

                    Manage borrowing and
                    library account activities.

                </span>


            </div>


        </div>


    </section>



    <!-- =====================================================
         CTA
    ====================================================== -->

    <section class="uiu-home-cta">


        <div class="uiu-home-cta-content">


            <h3>

                Ready to explore the library?

            </h3>


            <p>

                Sign in to access your library account
                and manage your books and requests.

            </p>


        </div>


        <a
            href="login1.php"
            class="uiu-home-cta-button"
        >

            <i class="icon-signin"></i>

            Login to Library

        </a>


    </section>


</div>


<?php

include('footer.php');

?>