<?php

include('header.php');
include('dbcon.php');
include('session.php');
include('feature_bootstrap.php');

$user_id = intval($_SESSION['id']);

mysqli_query(
    $conn,
    "UPDATE library_notifications
     SET is_read=1
     WHERE recipient_type='librarian'
     AND recipient_id='$user_id'"
);

$q = mysqli_query(
    $conn,
    "SELECT *
     FROM library_notifications
     WHERE recipient_type='librarian'
     AND recipient_id='$user_id'
     ORDER BY created_at DESC"
);

?>
<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>
    Notifications | UIU Library
</title>


<link
    href="../css/bootstrap.css"
    rel="stylesheet"
>

<link
    href="../css/bootstrap-responsive.css"
    rel="stylesheet"
>

<link
    href="../css/style.css"
    rel="stylesheet"
>


<style>

/* =========================================================
   UIU LIBRARY - NOTIFICATIONS
   LEFT SIDEBAR COMPATIBLE
========================================================= */

html,
body {

    margin: 0 !important;

    padding: 0 !important;

    width: 100%;

    max-width: 100%;

}


body {

    margin-left: 240px !important;

    width: calc(100% - 240px) !important;

    max-width: calc(100% - 240px) !important;

    padding-top: 0 !important;

    background: #f4f7fb !important;

    color: #172033;

    font-family:
        -apple-system,
        BlinkMacSystemFont,
        "Segoe UI",
        Roboto,
        Arial,
        sans-serif;

    overflow-x: hidden !important;

}


/* =========================================================
   MAIN PAGE
========================================================= */

.notification-page {

    width: calc(100% - 40px);

    max-width: 1050px;

    margin: 25px auto 50px;

}


/* =========================================================
   HEADER CARD
========================================================= */

.notification-header {

    position: relative;

    overflow: hidden;

    width: 100%;

    margin-bottom: 17px;

    padding: 23px 28px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 16px;

    box-shadow:
        0 7px 24px
        rgba(15, 23, 42, 0.055);

}


.notification-header::before {

    content: "";

    position: absolute;

    top: 0;
    left: 0;
    bottom: 0;

    width: 6px;

    background: #f97316;

}


.notification-header::after {

    content: "";

    position: absolute;

    width: 180px;

    height: 180px;

    right: -70px;

    top: -85px;

    border-radius: 50%;

    background: #fff5eb;

    pointer-events: none;

}


/* =========================================================
   HEADER CONTENT
========================================================= */

.notification-header-content {

    position: relative;

    z-index: 2;

}


.notification-title {

    margin: 0 0 6px;

    color: #182230;

    font-size: 27px;

    font-weight: 750;

    line-height: 1.25;

    letter-spacing: -0.5px;

}


.notification-title i {

    color: #f97316;

    margin-right: 8px;

}


.notification-subtitle {

    margin: 0;

    color: #667085;

    font-size: 13px;

    line-height: 1.6;

}


/* =========================================================
   NOTIFICATION CARD
========================================================= */

.notifications-card {

    width: 100%;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 14px;

    box-shadow:
        0 7px 22px
        rgba(15, 23, 42, 0.05);

    overflow: hidden;

}


/* =========================================================
   CARD HEADER
========================================================= */

.notifications-card-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    padding: 14px 17px;

    background: #f8fafc;

    border-bottom: 1px solid #e2e8f0;

}


.notifications-card-title {

    display: flex;

    align-items: center;

    gap: 8px;

    color: #182230;

    font-size: 13px;

    font-weight: 700;

}


.notifications-card-title i {

    color: #f97316;

    font-size: 15px;

}


/* =========================================================
   NOTIFICATION COUNT
========================================================= */

.notification-count {

    min-width: 25px;

    height: 25px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    padding: 0 7px;

    color: #ffffff;

    background: #101828;

    border-radius: 20px;

    font-size: 9px;

    font-weight: 700;

}


/* =========================================================
   NOTIFICATION LIST
========================================================= */

.notification-list {

    width: 100%;

    margin: 0;

    padding: 0;

}


/* =========================================================
   NOTIFICATION ITEM
========================================================= */

.notification-item {

    position: relative;

    display: flex;

    align-items: flex-start;

    gap: 14px;

    width: 100%;

    padding: 18px;

    border-bottom: 1px solid #e5e7eb;

    transition:
        background .18s ease;

}


.notification-item:last-child {

    border-bottom: none;

}


.notification-item:hover {

    background: #fffaf5;

}


/* =========================================================
   NOTIFICATION ICON
========================================================= */

.notification-icon {

    width: 40px;

    height: 40px;

    flex: 0 0 40px;

    display: flex;

    align-items: center;

    justify-content: center;

    color: #f97316;

    background: #fff4e8;

    border-radius: 10px;

    font-size: 15px;

}


/* =========================================================
   NOTIFICATION CONTENT
========================================================= */

.notification-content {

    min-width: 0;

    flex: 1;

}


.notification-item-title {

    margin: 0 0 5px;

    color: #182230;

    font-size: 14px;

    font-weight: 700;

    line-height: 1.4;

}


.notification-message {

    margin: 0 0 8px;

    color: #667085;

    font-size: 12px;

    line-height: 1.6;

    overflow-wrap: anywhere;

}


.notification-meta {

    display: flex;

    align-items: center;

    flex-wrap: wrap;

    gap: 8px;

    color: #98a2b3;

    font-size: 10px;

    line-height: 1.4;

}


.notification-date {

    display: inline-flex;

    align-items: center;

    gap: 4px;

}


.notification-date i {

    color: #94a3b8;

}


/* =========================================================
   VIEW LINK
========================================================= */

.notification-view {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 5px;

    min-height: 28px;

    margin-top: 10px;

    padding: 0 10px;

    color: #ffffff !important;

    background: #2563eb !important;

    border-radius: 7px;

    font-size: 10px;

    font-weight: 700;

    line-height: 28px;

    text-decoration: none !important;

    transition:
        background .18s ease,
        transform .18s ease;

}


.notification-view:hover {

    color: #ffffff !important;

    background: #1d4ed8 !important;

    text-decoration: none !important;

    transform: translateY(-1px);

}


/* =========================================================
   EMPTY STATE
========================================================= */

.notification-empty {

    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    min-height: 220px;

    padding: 35px 20px;

    text-align: center;

}


.notification-empty-icon {

    width: 58px;

    height: 58px;

    display: flex;

    align-items: center;

    justify-content: center;

    margin-bottom: 13px;

    color: #94a3b8;

    background: #f1f5f9;

    border-radius: 50%;

    font-size: 22px;

}


.notification-empty h3 {

    margin: 0 0 6px;

    color: #475569;

    font-size: 17px;

    font-weight: 700;

}


.notification-empty p {

    margin: 0;

    color: #94a3b8;

    font-size: 12px;

}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1100px) {

    body {

        margin-left: 220px !important;

        width: calc(100% - 220px) !important;

        max-width: calc(100% - 220px) !important;

    }


    .notification-page {

        width: calc(100% - 30px);

    }


    .notification-title {

        font-size: 24px;

    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 767px) {

    body {

        margin-left: 0 !important;

        width: 100% !important;

        max-width: 100% !important;

        padding-top: 60px !important;

    }


    .notification-page {

        width: 92%;

        margin: 18px auto 45px;

    }


    .notification-header {

        padding: 21px 18px;

    }


    .notification-title {

        font-size: 21px;

    }


    .notification-subtitle {

        font-size: 12px;

    }


    .notifications-card-header {

        padding: 13px;

    }


    .notification-item {

        gap: 11px;

        padding: 15px 13px;

    }


    .notification-icon {

        width: 36px;

        height: 36px;

        flex-basis: 36px;

        font-size: 13px;

    }


    .notification-item-title {

        font-size: 13px;

    }


    .notification-message {

        font-size: 11px;

    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .notification-page {

        width: 94%;

    }


    .notification-item {

        display: block;

    }


    .notification-icon {

        margin-bottom: 10px;

    }

}


/* =========================================================
   PRINT
========================================================= */

@media print {

    .uiu-sidebar,
    .uiu-sidebar-toggle,
    .uiu-sidebar-overlay {

        display: none !important;

    }


    body {

        margin-left: 0 !important;

        width: 100% !important;

        max-width: 100% !important;

        padding: 0 !important;

        background: #ffffff !important;

    }


    .notification-page {

        width: 100% !important;

        max-width: none !important;

        margin: 0 !important;

    }


    .notification-header,
    .notifications-card {

        border: 1px solid #dddddd !important;

        box-shadow: none !important;

    }

}

</style>


<!-- =========================================================
     NAVBAR
========================================================= -->

<?php

include('navbar.php');

?>


<!-- =========================================================
     NOTIFICATIONS PAGE
========================================================= -->

<div class="notification-page">


    <!-- =====================================================
         PAGE HEADER
    ====================================================== -->

    <section class="notification-header">


        <div class="notification-header-content">


            <h1 class="notification-title">

                <i class="icon-bell"></i>

                Librarian Notifications

            </h1>


            <p class="notification-subtitle">

                Review system notifications and
                library activity updates.

            </p>


        </div>


    </section>



    <!-- =====================================================
         NOTIFICATIONS CARD
    ====================================================== -->

    <section class="notifications-card">


        <div class="notifications-card-header">


            <div class="notifications-card-title">

                <i class="icon-list-alt"></i>

                Notifications

            </div>


            <?php

            $notification_count =
                mysqli_num_rows($q);

            ?>


            <span class="notification-count">

                <?php

                echo $notification_count;

                ?>

            </span>


        </div>



        <!-- =================================================
             NOTIFICATION LIST
        ================================================== -->

        <?php


        if (
            $notification_count > 0
        ) {


        ?>


            <div class="notification-list">


            <?php


            while (
                $n =
                mysqli_fetch_assoc(
                    $q
                )
            ) {


            ?>


                <article class="notification-item">


                    <!-- ICON -->

                    <div class="notification-icon">

                        <i class="icon-bell"></i>

                    </div>



                    <!-- CONTENT -->

                    <div class="notification-content">


                        <!-- TITLE -->

                        <h3 class="notification-item-title">

                            <?php

                            echo htmlspecialchars(
                                $n['title']
                            );

                            ?>

                        </h3>



                        <!-- MESSAGE -->

                        <p class="notification-message">

                            <?php

                            echo nl2br(
                                htmlspecialchars(
                                    $n['message']
                                )
                            );

                            ?>

                        </p>



                        <!-- META -->

                        <div class="notification-meta">


                            <span
                                class="notification-date"
                            >

                                <i class="icon-time"></i>

                                <?php

                                echo htmlspecialchars(
                                    $n['created_at']
                                );

                                ?>

                            </span>


                        </div>



                        <!-- VIEW -->

                        <?php


                        if (
                            !empty(
                                $n['link']
                            )
                        ) {


                        ?>


                            <a
                                href="<?php

                                    echo htmlspecialchars(
                                        $n['link']
                                    );

                                ?>"
                                class="notification-view"
                            >

                                <i class="icon-eye-open"></i>

                                View

                            </a>


                        <?php


                        }


                        ?>


                    </div>


                </article>


            <?php


            }


            ?>


            </div>


        <?php


        } else {


        ?>


            <!-- EMPTY STATE -->

            <div class="notification-empty">


                <div class="notification-empty-icon">

                    <i class="icon-bell"></i>

                </div>


                <h3>

                    No Notifications Yet

                </h3>


                <p>

                    New library activity and
                    system updates will appear here.

                </p>


            </div>


        <?php


        }


        ?>


    </section>


</div>


<script src="../js/jquery-1.7.2.min.js"></script>

<script src="../js/bootstrap.js"></script>


</body>

</html>