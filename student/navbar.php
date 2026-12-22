<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['student_id']) ||
    empty($_SESSION['student_id'])
) {
    header("Location: ../login.php");
    exit();
}

include_once('../librarian/dbcon.php');
include_once('../includes/library_features.php');


/* =========================================================
   NOTIFICATION COUNT
========================================================= */

$student_member_for_nav = intval(
    $_SESSION['student_member_id'] ?? 0
);

$student_unread = 0;

if ($student_member_for_nav > 0) {

    $nq = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS c
         FROM library_notifications
         WHERE recipient_type = 'student'
         AND recipient_id = '$student_member_for_nav'
         AND is_read = 0"
    );

    if (
        $nq &&
        ($nr = mysqli_fetch_assoc($nq))
    ) {
        $student_unread = intval($nr['c']);
    }
}


/* =========================================================
   CURRENT PAGE
========================================================= */

$current_page = basename($_SERVER['PHP_SELF']);


/* =========================================================
   STUDENT USERNAME
========================================================= */

$student_username =
    isset($_SESSION['student_username'])
        ? $_SESSION['student_username']
        : 'Student';

?>

<style>

/* =========================================================
   STUDENT SIDEBAR
   UIU LIBRARY STYLE
   FIXED 300PX
   OPTIMIZED FOR 100% DESKTOP ZOOM
========================================================= */


/* =========================================================
   RESET
========================================================= */

* {
    box-sizing: border-box;
}


/* =========================================================
   BODY
========================================================= */

html,
body {

    margin: 0 !important;

    padding: 0 !important;

    min-height: 100%;

    overflow-x: hidden !important;

}


/*
   IMPORTANT:
   Reserve exactly 300px for sidebar.
*/

body {

    padding-left: 300px !important;

    padding-top: 0 !important;

}


/* =========================================================
   SIDEBAR
========================================================= */

.student-navbar {

    position: fixed !important;

    top: 0 !important;

    left: 0 !important;

    bottom: 0 !important;

    width: 300px !important;

    height: 100vh !important;

    min-height: 100vh !important;

    z-index: 99999 !important;

    margin: 0 !important;

    padding: 0 !important;

    background: #101828 !important;

    border: none !important;

    border-radius: 0 !important;

    box-shadow:
        4px 0 18px
        rgba(15, 23, 42, .16) !important;

}


/* =========================================================
   INNER
========================================================= */

.student-navbar .navbar-inner {

    width: 100% !important;

    height: 100% !important;

    min-height: 100% !important;

    margin: 0 !important;

    padding: 0 !important;

    background: #101828 !important;

    background-image: none !important;

    border: none !important;

    border-radius: 0 !important;

    box-shadow: none !important;

}


/* =========================================================
   CONTAINER
========================================================= */

.student-navbar .container {

    width: 100% !important;

    max-width: none !important;

    height: 100% !important;

    margin: 0 !important;

    padding: 0 !important;

    display: flex !important;

    flex-direction: column !important;

    align-items: stretch !important;

}


/* =========================================================
   BRAND / HEADER
========================================================= */

.student-navbar .brand {

    float: none !important;

    display: flex !important;

    align-items: center !important;

    width: 100% !important;

    height: 105px !important;

    min-height: 105px !important;

    margin: 0 !important;

    padding: 0 22px !important;

    color: #ffffff !important;

    background: #101828 !important;

    font-size: 20px !important;

    font-weight: 700 !important;

    line-height: 1.25 !important;

    letter-spacing: -.3px !important;

    text-decoration: none !important;

    text-shadow: none !important;

    white-space: normal !important;

}


/* Orange line beside logo */

.student-navbar .brand::before {

    content: "";

    display: block !important;

    width: 5px !important;

    min-width: 5px !important;

    height: 46px !important;

    margin-right: 15px !important;

    background: #f97316 !important;

    border-radius: 5px !important;

}


/* =========================================================
   MAIN MENU AREA
========================================================= */

.student-navbar .nav-collapse {

    float: none !important;

    position: relative !important;

    display: flex !important;

    flex-direction: column !important;

    flex: 1 1 auto !important;

    width: 100% !important;

    height: auto !important;

    min-width: 0 !important;

    min-height: 0 !important;

    margin: 0 !important;

    padding: 0 !important;

    overflow-y: auto !important;

    overflow-x: hidden !important;

    background: #101828 !important;

    border-top: 1px solid #263449 !important;

    border-right: none !important;

    border-bottom: none !important;

    border-left: none !important;

    box-shadow: none !important;

}


/* =========================================================
   CUSTOM SCROLLBAR
========================================================= */

.student-navbar .nav-collapse::-webkit-scrollbar {

    width: 7px;

}

.student-navbar .nav-collapse::-webkit-scrollbar-track {

    background: #101828;

}

.student-navbar .nav-collapse::-webkit-scrollbar-thumb {

    background: #334155;

    border-radius: 10px;

}

.student-navbar .nav-collapse::-webkit-scrollbar-thumb:hover {

    background: #475569;

}


/* =========================================================
   MAIN MENU LABEL
========================================================= */

.student-navbar .nav-collapse::before {

    content: "MAIN MENU";

    display: block !important;

    width: 100% !important;

    height: 62px !important;

    padding: 28px 10px 0 10px !important;

    color: #7188a9 !important;

    font-size: 13px !important;

    font-weight: 700 !important;

    letter-spacing: 1px !important;

    line-height: 20px !important;

}


/* =========================================================
   LEFT MENU
========================================================= */

.student-navbar .nav-collapse > .nav:not(.pull-right) {

    float: none !important;

    display: flex !important;

    flex-direction: column !important;

    flex: 0 0 auto !important;

    width: 100% !important;

    height: auto !important;

    margin: 0 !important;

    padding: 0 10px 12px 10px !important;

    list-style: none !important;

}


/* =========================================================
   MENU ITEM
========================================================= */

.student-navbar .nav > li {

    float: none !important;

    position: relative !important;

    display: block !important;

    width: 100% !important;

    height: 56px !important;

    min-height: 56px !important;

    margin: 0 0 4px 0 !important;

    padding: 0 !important;

    list-style: none !important;

}


/* =========================================================
   MENU LINK
========================================================= */

.student-navbar .nav > li > a {

    float: none !important;

    position: relative !important;

    display: flex !important;

    align-items: center !important;

    justify-content: flex-start !important;

    width: 100% !important;

    height: 56px !important;

    min-height: 56px !important;

    margin: 0 !important;

    padding: 0 18px !important;

    color: #dbe4f0 !important;

    background: transparent !important;

    border: none !important;

    border-radius: 12px !important;

    font-size: 16px !important;

    font-weight: 600 !important;

    line-height: normal !important;

    text-decoration: none !important;

    text-shadow: none !important;

    white-space: nowrap !important;

    transition:
        background .18s ease,
        color .18s ease,
        transform .18s ease !important;

}


/* =========================================================
   ICON
========================================================= */

.student-navbar .nav > li > a i {

    display: inline-flex !important;

    align-items: center !important;

    justify-content: center !important;

    width: 28px !important;

    min-width: 28px !important;

    margin-right: 14px !important;

    color: #a8bad3 !important;

    font-size: 17px !important;

    text-align: center !important;

    transition: color .18s ease !important;

}


/* =========================================================
   HOVER
========================================================= */

.student-navbar .nav > li > a:hover,
.student-navbar .nav > li > a:focus {

    color: #ffffff !important;

    background: #1c2a3e !important;

    text-decoration: none !important;

    transform: translateX(2px) !important;

}


.student-navbar .nav > li > a:hover i,
.student-navbar .nav > li > a:focus i {

    color: #f97316 !important;

}


/* =========================================================
   ACTIVE MENU
========================================================= */

.student-navbar
.nav > li > a.current-page {

    color: #ffffff !important;

    background: #ff7518 !important;

    box-shadow:
        0 7px 18px
        rgba(249, 115, 22, .25) !important;

}


/* Active icon */

.student-navbar
.nav > li > a.current-page i {

    color: #ffffff !important;

}


/* =========================================================
   NOTIFICATION BADGE
========================================================= */

.student-navbar .badge {

    display: inline-flex !important;

    align-items: center !important;

    justify-content: center !important;

    min-width: 19px !important;

    height: 19px !important;

    margin-left: auto !important;

    padding: 0 5px !important;

    color: #ffffff !important;

    background: #ef4444 !important;

    border: 2px solid #101828 !important;

    border-radius: 20px !important;

    font-size: 9px !important;

    font-weight: 700 !important;

    line-height: 15px !important;

}


/* =========================================================
   RIGHT AREA
   USER + LOGOUT
========================================================= */

.student-navbar .student-right-menu {

    float: none !important;

    display: flex !important;

    flex-direction: column !important;

    flex: 0 0 auto !important;

    width: 100% !important;

    height: auto !important;

    margin: 0 !important;

    padding: 12px 10px 18px 10px !important;

    border-top: 1px solid #263449 !important;

    list-style: none !important;

}


/* =========================================================
   USER
========================================================= */

.student-navbar .student-user-item {

    display: block !important;

    width: 100% !important;

    height: 48px !important;

    margin: 0 0 7px 0 !important;

    padding: 0 !important;

}


/* =========================================================
   USER DISPLAY
========================================================= */

.student-navbar .student-user-display {

    display: flex !important;

    align-items: center !important;

    width: 100% !important;

    height: 48px !important;

    margin: 0 !important;

    padding: 0 17px !important;

    color: #dbe4f0 !important;

    background: #182230 !important;

    border: 1px solid #263449 !important;

    border-radius: 10px !important;

    font-size: 14px !important;

    font-weight: 600 !important;

    line-height: normal !important;

    text-decoration: none !important;

    white-space: nowrap !important;

    overflow: hidden !important;

}


/* User icon */

.student-navbar .student-user-display i {

    display: inline-flex !important;

    align-items: center !important;

    justify-content: center !important;

    width: 24px !important;

    min-width: 24px !important;

    margin-right: 10px !important;

    color: #f97316 !important;

    font-size: 15px !important;

}


/* Username */

.student-navbar .student-user-display span {

    overflow: hidden !important;

    text-overflow: ellipsis !important;

    white-space: nowrap !important;

}


/* =========================================================
   LOGOUT
========================================================= */

.student-navbar .student-right-menu > li:last-child {

    width: 100% !important;

}


.student-navbar .student-logout {

    display: flex !important;

    align-items: center !important;

    justify-content: flex-start !important;

    width: 100% !important;

    height: 48px !important;

    margin: 0 !important;

    padding: 0 17px !important;

    color: #ffffff !important;

    background: #dc2626 !important;

    border: none !important;

    border-radius: 10px !important;

    font-size: 14px !important;

    font-weight: 700 !important;

    line-height: normal !important;

    text-decoration: none !important;

    text-shadow: none !important;

    transition:
        background .18s ease,
        transform .18s ease !important;

}


/* Logout icon */

.student-navbar .student-logout i {

    width: 24px !important;

    min-width: 24px !important;

    margin-right: 10px !important;

    color: #ffffff !important;

    font-size: 15px !important;

}


/* Logout hover */

.student-navbar .student-logout:hover {

    color: #ffffff !important;

    background: #b91c1c !important;

    transform: translateY(-1px) !important;

    text-decoration: none !important;

}


/* =========================================================
   HIDE OLD MOBILE BUTTON
========================================================= */

.student-navbar .btn-navbar {

    display: none !important;

}


/* =========================================================
   IMPORTANT CONTENT FIX
========================================================= */

/*
   These rules prevent your page content from becoming
   wider than the available area after the sidebar.
*/

body > .container,
body > .container-fluid {

    width: auto !important;

    max-width: none !important;

}


/*
   Bootstrap row correction
*/

body .row {

    max-width: 100% !important;

}


/*
   Prevent cards and panels from overflowing
*/

body .box,
body .panel,
body .well,
body .hero,
body .card {

    max-width: 100% !important;

}


/*
   Tables should stay inside the content area.
*/

body table {

    max-width: 100% !important;

}


/* =========================================================
   DESKTOP 1200+
========================================================= */

@media (min-width: 1200px) {

    body {

        padding-left: 300px !important;

    }

    .student-navbar {

        width: 300px !important;

    }

}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1199px) and (min-width: 980px) {

    body {

        padding-left: 270px !important;

    }

    .student-navbar {

        width: 270px !important;

    }

    .student-navbar .brand {

        font-size: 18px !important;

        padding-left: 19px !important;

        padding-right: 19px !important;

    }

    .student-navbar .nav > li > a {

        font-size: 15px !important;

        padding-left: 15px !important;

        padding-right: 15px !important;

    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 979px) {

    body {

        padding-left: 0 !important;

    }


    .student-navbar {

        position: fixed !important;

        top: 0 !important;

        left: 0 !important;

        width: 100% !important;

        height: 60px !important;

        min-height: 60px !important;

        bottom: auto !important;

    }


    .student-navbar .navbar-inner {

        height: 60px !important;

        min-height: 60px !important;

    }


    .student-navbar .container {

        height: 60px !important;

        min-height: 60px !important;

        display: block !important;

    }


    .student-navbar .brand {

        width: 100% !important;

        height: 60px !important;

        min-height: 60px !important;

        padding: 0 60px 0 15px !important;

        font-size: 17px !important;

        white-space: nowrap !important;

    }


    .student-navbar .brand::before {

        width: 4px !important;

        min-width: 4px !important;

        height: 28px !important;

        margin-right: 9px !important;

    }


    /* Mobile button */

    .student-navbar .btn-navbar {

        display: block !important;

        position: absolute !important;

        top: 12px !important;

        right: 12px !important;

        z-index: 100000 !important;

        width: 40px !important;

        height: 36px !important;

        margin: 0 !important;

        padding: 6px 8px !important;

        background: #1f2937 !important;

        background-image: none !important;

        border: 1px solid #374151 !important;

        border-radius: 8px !important;

        box-shadow: none !important;

    }


    .student-navbar .btn-navbar .icon-bar {

        display: block !important;

        width: 20px !important;

        height: 2px !important;

        margin: 4px auto !important;

        background: #ffffff !important;

        border-radius: 2px !important;

    }


    /* Mobile menu */

    .student-navbar .nav-collapse {

        position: absolute !important;

        top: 60px !important;

        left: 0 !important;

        width: 100% !important;

        height: calc(100vh - 60px) !important;

        display: block !important;

        padding: 0 !important;

        background: #101828 !important;

        border-top: 1px solid #263449 !important;

        box-shadow:
            0 10px 25px
            rgba(15, 23, 42, .25) !important;

    }


    .student-navbar
    .nav-collapse.collapse {

        display: none !important;

    }


    .student-navbar
    .nav-collapse.collapse.in {

        display: block !important;

    }


    .student-navbar .nav-collapse::before {

        height: 55px !important;

        padding-top: 23px !important;

    }


    .student-navbar
    .nav-collapse > .nav:not(.pull-right) {

        display: block !important;

        width: 100% !important;

        padding: 0 8px 10px 8px !important;

    }


    .student-navbar .nav > li {

        width: 100% !important;

        height: 48px !important;

        min-height: 48px !important;

        margin-bottom: 3px !important;

    }


    .student-navbar .nav > li > a {

        width: 100% !important;

        height: 48px !important;

        min-height: 48px !important;

        font-size: 14px !important;

    }


    .student-navbar .student-right-menu {

        width: 100% !important;

        padding: 10px 8px 20px !important;

    }


}


/* =========================================================
   VERY SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .student-navbar .brand {

        font-size: 15px !important;

    }

}

</style>


<!-- =========================================================
     STUDENT SIDEBAR
========================================================= -->

<div class="navbar student-navbar">

    <div class="navbar-inner">

        <div class="container">


            <!-- =================================================
                 MOBILE BUTTON
            ================================================== -->

            <a
                class="btn btn-navbar"
                data-toggle="collapse"
                data-target=".student-nav"
                href="#"
            >

                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>

            </a>


            <!-- =================================================
                 BRAND
            ================================================== -->

            <a
                class="brand"
                href="dashboard.php"
            >

                UIU Library Student Portal

            </a>


            <!-- =================================================
                 NAVIGATION
            ================================================== -->

            <div
                class="nav-collapse collapse student-nav"
            >


                <!-- =================================================
                     MAIN MENU
                ================================================== -->

                <ul class="nav">


                    <!-- DASHBOARD -->

                    <li>

                        <a
                            href="dashboard.php"
                            class="<?php
                                echo (
                                    $current_page === 'dashboard.php'
                                )
                                ? 'current-page'
                                : '';
                            ?>"
                        >

                            <i class="icon-home"></i>

                            <span>Dashboard</span>

                        </a>

                    </li>


                    <!-- AVAILABLE BOOKS -->

                    <li>

                        <a
                            href="books.php"
                            class="<?php
                                echo (
                                    $current_page === 'books.php'
                                )
                                ? 'current-page'
                                : '';
                            ?>"
                        >

                            <i class="icon-book"></i>

                            <span>Available Books</span>

                        </a>

                    </li>


                    <!-- MY REQUESTS -->

                    <li>

                        <a
                            href="my_requests.php"
                            class="<?php
                                echo (
                                    $current_page === 'my_requests.php'
                                )
                                ? 'current-page'
                                : '';
                            ?>"
                        >

                            <i class="icon-list"></i>

                            <span>My Requests</span>

                        </a>

                    </li>


                    <!-- MY RESERVATIONS -->

                    <li>

                        <a
                            href="my_reservations.php"
                            class="<?php
                                echo (
                                    $current_page === 'my_reservations.php'
                                )
                                ? 'current-page'
                                : '';
                            ?>"
                        >

                            <i class="icon-time"></i>

                            <span>My Reservations</span>

                        </a>

                    </li>


                    <!-- MY BORROWED BOOKS -->

                    <li>

                        <a
                            href="my_books.php"
                            class="<?php
                                echo (
                                    $current_page === 'my_books.php'
                                )
                                ? 'current-page'
                                : '';
                            ?>"
                        >

                            <i class="icon-bookmark"></i>

                            <span>My Borrowed Books</span>

                        </a>

                    </li>


                    <!-- RETURN BOOK -->

                    <li>

                        <a
                            href="return_book.php"
                            class="<?php
                                echo (
                                    $current_page === 'return_book.php'
                                )
                                ? 'current-page'
                                : '';
                            ?>"
                        >

                            <i class="icon-arrow-left"></i>

                            <span>Return Book</span>

                        </a>

                    </li>


                    <!-- FAVOURITES -->

                    <li>

                        <a
                            href="favourites.php"
                            class="<?php
                                echo (
                                    $current_page === 'favourites.php'
                                )
                                ? 'current-page'
                                : '';
                            ?>"
                        >

                            <i class="icon-star"></i>

                            <span>Favourites</span>

                        </a>

                    </li>


                    <!-- NOTIFICATIONS -->

                    <li>

                        <a
                            href="notifications.php"
                            class="<?php
                                echo (
                                    $current_page === 'notifications.php'
                                )
                                ? 'current-page'
                                : '';
                            ?>"
                        >

                            <i class="icon-bell"></i>

                            <span>Notifications</span>


                            <?php if ($student_unread > 0) { ?>

                                <span class="badge">

                                    <?php
                                    echo $student_unread;
                                    ?>

                                </span>

                            <?php } ?>


                        </a>

                    </li>


                    <!-- MY FINES -->

                    <li>

                        <a
                            href="my_fines.php"
                            class="<?php
                                echo (
                                    $current_page === 'my_fines.php'
                                )
                                ? 'current-page'
                                : '';
                            ?>"
                        >

                            <i class="icon-money"></i>

                            <span>My Fines</span>

                        </a>

                    </li>


                </ul>


                <!-- =================================================
                     USER + LOGOUT
                ================================================== -->

                <ul class="student-right-menu">


                    <!-- USER -->

                    <li class="student-user-item">

                        <div
                            class="student-user-display"
                            title="<?php
                                echo htmlspecialchars(
                                    $student_username
                                );
                            ?>"
                        >

                            <i class="icon-user"></i>

                            <span>

                                <?php
                                echo htmlspecialchars(
                                    $student_username
                                );
                                ?>

                            </span>

                        </div>

                    </li>


                    <!-- LOGOUT -->

                    <li>

                        <a
                            href="logout.php"
                            class="student-logout"
                            onclick="
                                return confirm(
                                    'Are you sure you want to logout?'
                                );
                            "
                        >

                            <i class="icon-off"></i>

                            <span>Logout</span>

                        </a>

                    </li>


                </ul>


            </div>

        </div>

    </div>

</div>