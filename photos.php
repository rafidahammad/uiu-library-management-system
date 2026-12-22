<?php

include('header.php');

?>

<style>

/* =========================================================
   UIU LIBRARY - PUBLIC GALLERY PAGE
   NAVY + ORANGE
   BRAND LEFT / NAVIGATION RIGHT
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
   BRAND - LEFT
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
   NAVIGATION - RIGHT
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

    transition:
        color .18s ease;

}


.uiu-public-nav li a:hover {

    color: #ffffff !important;

    background:
        rgba(255,255,255,.055) !important;

}


.uiu-public-nav li a:hover i {

    color: #fb923c !important;

}


/* =========================================================
   ACTIVE GALLERY
========================================================= */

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
   PAGE
========================================================= */

.uiu-gallery-page {

    width: 92% !important;

    max-width: 1200px !important;

    margin: 0 auto 50px !important;

    padding-top: 88px !important;

    box-sizing: border-box !important;

}


/* =========================================================
   GALLERY HEADER
========================================================= */

.uiu-gallery-header {

    position: relative;

    overflow: hidden;

    width: 100%;

    margin-bottom: 18px;

    padding: 25px 30px;

    background:
        linear-gradient(
            135deg,
            #101828 0%,
            #172033 70%,
            #1e293b 100%
        );

    border-radius: 15px;

    box-shadow:
        0 10px 30px
        rgba(15,23,42,.11);

}


.uiu-gallery-header::before {

    content: "";

    position: absolute;

    left: 0;

    top: 0;

    bottom: 0;

    width: 6px;

    background: #f97316;

}


.uiu-gallery-header::after {

    content: "";

    position: absolute;

    width: 210px;

    height: 210px;

    right: -80px;

    top: -95px;

    border-radius: 50%;

    background:
        rgba(249,115,22,.12);

    pointer-events: none;

}


.uiu-gallery-header-content {

    position: relative;

    z-index: 2;

}


.uiu-gallery-title {

    margin: 0 0 7px;

    color: #ffffff;

    font-size: 28px;

    font-weight: 750;

    line-height: 1.25;

}


.uiu-gallery-title i {

    margin-right: 8px;

    color: #f97316;

}


.uiu-gallery-subtitle {

    margin: 0;

    color: #cbd5e1;

    font-size: 12px;

    line-height: 1.7;

}


/* =========================================================
   GALLERY CARD
========================================================= */

.uiu-gallery-card {

    width: 100%;

    padding: 20px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 15px;

    box-shadow:
        0 7px 24px
        rgba(15,23,42,.055);

    box-sizing: border-box;

}


/* =========================================================
   GALLERY GRID
========================================================= */

.uiu-gallery-grid {

    display: grid !important;

    grid-template-columns:
        repeat(3, minmax(0, 1fr));

    gap: 16px;

    width: 100%;

    margin: 0;

    padding: 0;

    list-style: none;

}


/* =========================================================
   GALLERY ITEM
========================================================= */

.uiu-gallery-item {

    position: relative;

    min-width: 0;

    margin: 0 !important;

    padding: 0 !important;

    list-style: none !important;

}


/* =========================================================
   IMAGE LINK
========================================================= */

.uiu-gallery-link {

    position: relative;

    display: block;

    width: 100%;

    height: 220px;

    overflow: hidden;

    background: #e2e8f0;

    border-radius: 11px;

    text-decoration: none !important;

    box-shadow:
        0 4px 14px
        rgba(15,23,42,.07);

}


/* =========================================================
   IMAGE
========================================================= */

.uiu-gallery-link img {

    display: block !important;

    width: 100% !important;

    height: 100% !important;

    max-width: none !important;

    max-height: none !important;

    object-fit: cover !important;

    margin: 0 !important;

    padding: 0 !important;

    transition:
        transform .3s ease;

}


/* =========================================================
   DARK OVERLAY
========================================================= */

.uiu-gallery-overlay {

    position: absolute;

    left: 0;

    right: 0;

    bottom: 0;

    min-height: 50px;

    display: flex;

    align-items: flex-end;

    padding: 11px;

    background:
        linear-gradient(
            to top,
            rgba(15,23,42,.86),
            rgba(15,23,42,0)
        );

    box-sizing: border-box;

    opacity: 0;

    transition:
        opacity .25s ease;

}


.uiu-gallery-overlay span {

    color: #ffffff;

    font-size: 11px;

    font-weight: 700;

    line-height: 1.35;

}


/* =========================================================
   HOVER
========================================================= */

.uiu-gallery-link:hover img {

    transform: scale(1.045);

}


.uiu-gallery-link:hover .uiu-gallery-overlay {

    opacity: 1;

}


/* =========================================================
   CAPTION
========================================================= */

.uiu-gallery-caption {

    margin-top: 7px;

    color: #475569;

    font-size: 10px;

    font-weight: 650;

    line-height: 1.4;

    text-align: center;

}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1000px) {

    .uiu-navbar-brand {

        font-size: 14px;

    }


    .uiu-public-nav li a {

        padding: 0 13px;

    }


    .uiu-gallery-page {

        width: 94% !important;

    }


    .uiu-gallery-grid {

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

    }


    .uiu-gallery-link {

        height: 210px;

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


    .uiu-gallery-page {

        width: 92% !important;

        padding-top: 118px !important;

    }


    .uiu-gallery-header {

        padding: 23px 19px;

        border-radius: 13px;

    }


    .uiu-gallery-title {

        font-size: 23px;

    }


    .uiu-gallery-subtitle {

        font-size: 11px;

    }


    .uiu-gallery-card {

        padding: 10px;

    }


    .uiu-gallery-grid {

        grid-template-columns:
            1fr !important;

        gap: 14px;

    }


    .uiu-gallery-link {

        height: 230px;

    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .uiu-gallery-page {

        width: 94% !important;

        padding-top: 116px !important;

    }


    .uiu-gallery-title {

        font-size: 21px;

    }


    .uiu-gallery-link {

        height: 210px;

    }

}

</style>


<!-- =========================================================
     PUBLIC NAVBAR
========================================================= -->

<nav class="uiu-public-navbar">


    <div class="uiu-navbar-inner">


        <!-- =================================================
             BRAND - LEFT
        ================================================== -->

        <a
            href="index.php"
            class="uiu-navbar-brand"
        >

            <i class="icon-book"></i>

            UIU Library

        </a>



        <!-- =================================================
             NAVIGATION - RIGHT
        ================================================== -->

        <ul class="uiu-public-nav">


            <!-- HOME -->

            <li>

                <a href="index.php">

                    <i class="icon-home"></i>

                    Home

                </a>

            </li>



            <!-- ABOUT -->

            <li>

                <a href="about.php">

                    <i class="icon-info-sign"></i>

                    About

                </a>

            </li>



            <!-- GALLERY - ACTIVE -->

            <li class="active">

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
     GALLERY PAGE
========================================================= -->

<div class="uiu-gallery-page">


    <!-- =====================================================
         PAGE HEADER
    ====================================================== -->

    <section class="uiu-gallery-header">


        <div class="uiu-gallery-header-content">


            <h1 class="uiu-gallery-title">

                <i class="icon-picture"></i>

                UIU Central Library Gallery

            </h1>


            <p class="uiu-gallery-subtitle">

                Explore the facilities, resources and learning
                environment of the United International University
                Central Library.

            </p>


        </div>


    </section>



    <!-- =====================================================
         GALLERY
    ====================================================== -->

    <section class="uiu-gallery-card">


        <ul class="uiu-gallery-grid">


            <!-- =================================================
                 IMAGE 1
            ================================================== -->

            <li class="uiu-gallery-item">


                <a
                    href="LMS/EB1.jpg"
                    class="uiu-gallery-link"
                >

                    <img
                        src="LMS/EB1.jpg"
                        alt="UIU Library Entrance"
                    >


                    <div class="uiu-gallery-overlay">

                        <span>

                            Campus

                        </span>

                    </div>


                </a>


                <div class="uiu-gallery-caption">

                    Campus


                </div>


            </li>



            <!-- =================================================
                 IMAGE 2
            ================================================== -->

            <li class="uiu-gallery-item">


                <a
                    href="LMS/EB2.jpg"
                    class="uiu-gallery-link"
                >

                    <img
                        src="LMS/EB2.jpg"
                        alt="UIU Library Reading Area"
                    >


                    <div class="uiu-gallery-overlay">

                        <span>

                            Reading Area

                        </span>

                    </div>


                </a>


                <div class="uiu-gallery-caption">

                    Reading Area

                </div>


            </li>



            <!-- =================================================
                 IMAGE 3
            ================================================== -->

            <li class="uiu-gallery-item">


                <a
                    href="LMS/EB3.jpg"
                    class="uiu-gallery-link"
                >

                    <img
                        src="LMS/EB3.jpg"
                        alt="UIU Library Study Space"
                    >


                    <div class="uiu-gallery-overlay">

                        <span>

                            Study Space

                        </span>

                    </div>


                </a>


                <div class="uiu-gallery-caption">

                    Study Space

                </div>


            </li>



            <!-- =================================================
                 IMAGE 4
            ================================================== -->

            <li class="uiu-gallery-item">


                <a
                    href="LMS/EB4.jpg"
                    class="uiu-gallery-link"
                >

                    <img
                        src="LMS/EB4.jpg"
                        alt="UIU Library Book Collection"
                    >


                    <div class="uiu-gallery-overlay">

                        <span>

                           Nature 

                        </span>

                    </div>


                </a>


                <div class="uiu-gallery-caption">

                   Nature

                </div>


            </li>



            <!-- =================================================
                 IMAGE 5
            ================================================== -->

            <li class="uiu-gallery-item">


                <a
                    href="LMS/EB5.jpg"
                    class="uiu-gallery-link"
                >

                    <img
                        src="LMS/EB5.jpg"
                        alt="UIU Digital Library"
                    >


                    <div class="uiu-gallery-overlay">

                        <span>

                            Digital Library

                        </span>

                    </div>


                </a>


                <div class="uiu-gallery-caption">

                    Digital Library

                </div>


            </li>



            <!-- =================================================
                 IMAGE 6
            ================================================== -->

            <li class="uiu-gallery-item">


                <a
                    href="LMS/EB6.jpg"
                    class="uiu-gallery-link"
                >

                    <img
                        src="LMS/EB6.jpg"
                        alt="UIU Library Discussion Area"
                    >


                    <div class="uiu-gallery-overlay">

                        <span>

                            Book Collections 

                        </span>

                    </div>


                </a>


                <div class="uiu-gallery-caption">

                    Book Collections

                </div>


            </li>



            <!-- =================================================
                 IMAGE 7
            ================================================== -->

            <li class="uiu-gallery-item">


                <a
                    href="LMS/EB7.jpg"
                    class="uiu-gallery-link"
                >

                    <img
                        src="LMS/EB7.jpg"
                        alt="UIU Library Reference Section"
                    >


                    <div class="uiu-gallery-overlay">

                        <span>

                            Field 

                        </span>

                    </div>


                </a>


                <div class="uiu-gallery-caption">

                    Field 

                </div>


            </li>



            <!-- =================================================
                 IMAGE 8
            ================================================== -->

            <li class="uiu-gallery-item">


                <a
                    href="LMS/EB8.jpg"
                    class="uiu-gallery-link"
                >

                    <img
                        src="LMS/EB8.jpg"
                        alt="UIU Library Research Corner"
                    >


                    <div class="uiu-gallery-overlay">

                        <span>

                            Co-Curriculum Activities 

                        </span>

                    </div>


                </a>


                <div class="uiu-gallery-caption">

                    Co-Curriculum Activities 

                </div>


            </li>



            <!-- =================================================
                 IMAGE 9
            ================================================== -->

            <li class="uiu-gallery-item">


                <a
                    href="LMS/EB9.jpg"
                    class="uiu-gallery-link"
                >

                    <img
                        src="LMS/EB9.jpg"
                        alt="UIU Library Interior"
                    >


                    <div class="uiu-gallery-overlay">

                        <span>

                            Outdoor

                        </span>

                    </div>


                </a>


                <div class="uiu-gallery-caption">

                     Outdoor


                </div>


            </li>


        </ul>


    </section>


</div>


<?php

include('footer.php');

?>