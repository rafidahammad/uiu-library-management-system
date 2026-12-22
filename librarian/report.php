<?php

include('header.php');
include('session.php');
include('dbcon.php');
include('navbar_dashboard.php');


/* =========================================================
   STATISTICS
========================================================= */


/* Total Books */

$book_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM book"
);

if (!$book_query) {

    die(
        "Database Error: " .
        mysqli_error($conn)
    );

}

$book_count = mysqli_fetch_assoc(
    $book_query
);

$total_books =
    intval(
        $book_count['total']
    );


/* Total Members */

$member_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM member"
);

if (!$member_query) {

    die(
        "Database Error: " .
        mysqli_error($conn)
    );

}

$member_count = mysqli_fetch_assoc(
    $member_query
);

$total_members =
    intval(
        $member_count['total']
    );


/* Total Borrow Transactions */

$borrow_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM borrow"
);

if (!$borrow_query) {

    die(
        "Database Error: " .
        mysqli_error($conn)
    );

}

$borrow_count = mysqli_fetch_assoc(
    $borrow_query
);

$total_borrow =
    intval(
        $borrow_count['total']
    );


/* Currently Borrowed */

$pending_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM borrowdetails
     WHERE borrow_status = 'pending'"
);

if (!$pending_query) {

    die(
        "Database Error: " .
        mysqli_error($conn)
    );

}

$pending_count = mysqli_fetch_assoc(
    $pending_query
);

$total_pending =
    intval(
        $pending_count['total']
    );


/* Returned */

$returned_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM borrowdetails
     WHERE borrow_status = 'returned'"
);

if (!$returned_query) {

    die(
        "Database Error: " .
        mysqli_error($conn)
    );

}

$returned_count = mysqli_fetch_assoc(
    $returned_query
);

$total_returned =
    intval(
        $returned_count['total']
    );


/* =========================================================
   DETAILED REPORT
========================================================= */

$report_query = mysqli_query(
    $conn,

    "SELECT

        borrow.borrow_id,
        borrow.member_id,
        borrow.date_borrow,
        borrow.due_date,

        borrowdetails.book_id,
        borrowdetails.borrow_status,
        borrowdetails.date_return,

        book.book_title,

        member.firstname,
        member.lastname

     FROM borrow

     INNER JOIN borrowdetails
        ON borrow.borrow_id =
           borrowdetails.borrow_id

     LEFT JOIN book
        ON borrowdetails.book_id =
           book.book_id

     LEFT JOIN member
        ON borrow.member_id =
           member.member_id

     ORDER BY
        borrow.borrow_id DESC"
);


if (!$report_query) {

    die(
        "Report Database Error: " .
        mysqli_error($conn)
    );

}


$report_count =
    mysqli_num_rows(
        $report_query
    );

?>

<style>

/* =========================================================
   UIU LIBRARY - REPORTS
   CLEAN PROFESSIONAL DESIGN
   100% DESKTOP ZOOM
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


*,
*::before,
*::after {

    box-sizing: border-box;

}


body {

    margin-left: 240px !important;

    width: calc(100% - 240px) !important;

    max-width: calc(100% - 240px) !important;

    padding: 0 !important;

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
   MAIN
========================================================= */

.report-page {

    width: calc(100% - 34px);

    max-width: 1450px;

    margin: 23px auto 50px;

}


/* =========================================================
   HERO
========================================================= */

.report-hero {

    position: relative;

    overflow: hidden;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    min-height: 105px;

    margin-bottom: 17px;

    padding: 21px 25px;

    background:
        linear-gradient(
            135deg,
            #101828 0%,
            #172033 65%,
            #1e293b 100%
        );

    border-radius: 14px;

    box-shadow:
        0 8px 26px
        rgba(15,23,42,.09);

}


.report-hero::before {

    content: "";

    position: absolute;

    left: 0;

    top: 0;

    bottom: 0;

    width: 6px;

    background: #f97316;

}


.report-hero::after {

    content: "";

    position: absolute;

    width: 220px;

    height: 220px;

    right: -85px;

    top: -100px;

    border-radius: 50%;

    background:
        rgba(249,115,22,.10);

    pointer-events: none;

}


.report-hero-content {

    position: relative;

    z-index: 2;

}


.report-hero-title {

    margin: 0 0 6px;

    color: #ffffff;

    font-size: 27px;

    font-weight: 750;

    line-height: 1.25;

    letter-spacing: -.45px;

}


.report-hero-title i {

    margin-right: 9px;

    color: #f97316;

}


.report-hero-subtitle {

    margin: 0;

    color: #cbd5e1;

    font-size: 12px;

    line-height: 1.6;

}


/* =========================================================
   HERO COUNT
========================================================= */

.report-hero-count {

    position: relative;

    z-index: 2;

    flex: 0 0 auto;

    min-width: 115px;

    padding: 11px 16px;

    background:
        rgba(255,255,255,.06);

    border: 1px solid
        rgba(255,255,255,.10);

    border-radius: 9px;

    text-align: center;

}


.report-hero-count-number {

    display: block;

    color: #ffffff;

    font-size: 23px;

    font-weight: 750;

    line-height: 1;

}


.report-hero-count-label {

    display: block;

    margin-top: 5px;

    color: #cbd5e1;

    font-size: 9px;

    font-weight: 600;

}


/* =========================================================
   CONTROL BAR
========================================================= */

.report-control-bar {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    margin-bottom: 17px;

    padding: 12px 14px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 10px;

    box-shadow:
        0 5px 18px
        rgba(15,23,42,.04);

}


.report-control-text {

    color: #667085;

    font-size: 11px;

    line-height: 1.5;

}


.report-control-text strong {

    color: #182230;

}


.report-print {

    flex: 0 0 auto;

    height: 36px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    padding: 0 13px;

    color: #ffffff !important;

    background: #f97316 !important;

    border: none !important;

    border-radius: 7px !important;

    font-size: 10px;

    font-weight: 700;

    line-height: 36px;

    text-decoration: none !important;

    text-shadow: none !important;

    box-shadow: none !important;

    cursor: pointer;

}


.report-print:hover {

    color: #ffffff !important;

    background: #ea580c !important;

}


/* =========================================================
   STATISTICS
========================================================= */

.report-summary {

    display: grid;

    grid-template-columns:
        repeat(5,minmax(0,1fr));

    gap: 14px;

    margin-bottom: 17px;

}


/* =========================================================
   SUMMARY CARD
========================================================= */

.report-summary-card {

    position: relative;

    overflow: hidden;

    min-width: 0;

    min-height: 145px;

    padding: 18px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 11px;

    box-shadow:
        0 6px 20px
        rgba(15,23,42,.045);

}


.report-summary-card::after {

    content: "";

    position: absolute;

    width: 75px;

    height: 75px;

    top: -30px;

    right: -25px;

    border-radius: 50%;

    background: #fff7ed;

    pointer-events: none;

}


.report-summary-icon {

    position: relative;

    z-index: 2;

    width: 38px;

    height: 38px;

    display: flex;

    align-items: center;

    justify-content: center;

    margin-bottom: 13px;

    color: #f97316;

    background: #fff4e8;

    border-radius: 9px;

    font-size: 15px;

}


.report-summary-number {

    position: relative;

    z-index: 2;

    color: #182230;

    font-size: 29px;

    font-weight: 750;

    line-height: 1;

}


.report-summary-label {

    position: relative;

    z-index: 2;

    margin-top: 8px;

    color: #667085;

    font-size: 10px;

    font-weight: 600;

    line-height: 1.4;

}


/* Blue */

.summary-blue {

    border-top: 3px solid #2563eb;

}


.summary-blue::after {

    background: #eff6ff;

}


.summary-blue .report-summary-icon {

    color: #2563eb;

    background: #eff6ff;

}


/* Green */

.summary-green {

    border-top: 3px solid #059669;

}


.summary-green::after {

    background: #ecfdf5;

}


.summary-green .report-summary-icon {

    color: #059669;

    background: #ecfdf5;

}


/* Red */

.summary-red {

    border-top: 3px solid #dc2626;

}


.summary-red::after {

    background: #fef2f2;

}


.summary-red .report-summary-icon {

    color: #dc2626;

    background: #fef2f2;

}


/* Slate */

.summary-slate {

    border-top: 3px solid #64748b;

}


.summary-slate::after {

    background: #f1f5f9;

}


.summary-slate .report-summary-icon {

    color: #64748b;

    background: #f1f5f9;

}


/* =========================================================
   REPORT TABLE CARD
========================================================= */

.report-records {

    width: 100%;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 12px;

    box-shadow:
        0 7px 22px
        rgba(15,23,42,.05);

    overflow: hidden;

}


/* =========================================================
   TABLE CARD HEADER
========================================================= */

.report-records-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 12px;

    padding: 14px 16px;

    background: #ffffff;

    border-bottom: 1px solid #e5e7eb;

}


.report-records-title {

    display: flex;

    align-items: center;

    gap: 8px;

    color: #182230;

    font-size: 13px;

    font-weight: 700;

}


.report-records-title i {

    color: #f97316;

    font-size: 14px;

}


.report-records-meta {

    color: #98a2b3;

    font-size: 9px;

}


/* =========================================================
   TABLE WRAPPER
========================================================= */

.report-records-wrapper {

    width: 100%;

    overflow-x: auto !important;

    overflow-y: hidden;

}


/* =========================================================
   TABLE
========================================================= */

.report-records-table {

    width: 100% !important;

    min-width: 980px;

    margin: 0 !important;

    border-collapse: collapse !important;

    table-layout: fixed !important;

}


/* =========================================================
   TABLE HEADER
========================================================= */

.report-records-table thead th {

    height: 46px;

    padding: 0 10px !important;

    color: #ffffff !important;

    background: #101828 !important;

    border: none !important;

    border-right: 1px solid #29364b !important;

    font-size: 9px !important;

    font-weight: 700 !important;

    line-height: 1.2;

    text-align: center;

    vertical-align: middle;

}


.report-records-table thead th:last-child {

    border-right: none !important;

}


/* =========================================================
   BODY
========================================================= */

.report-records-table tbody td {

    min-height: 58px;

    padding: 11px 10px !important;

    color: #475569;

    background: #ffffff;

    border-top: 1px solid #e5e7eb !important;

    border-right: 1px solid #e5e7eb !important;

    font-size: 9px !important;

    line-height: 1.5;

    text-align: center;

    vertical-align: middle;

    white-space: normal !important;

    word-break: break-word;

    overflow-wrap: anywhere;

}


.report-records-table tbody td:last-child {

    border-right: none !important;

}


.report-records-table tbody tr:hover td {

    background: #fffaf5 !important;

}


/* =========================================================
   BORROW ID
========================================================= */

.report-id {

    color: #64748b;

    font-weight: 700;

}


/* =========================================================
   MEMBER
========================================================= */

.report-member {

    color: #344054;

    font-weight: 700;

}


/* =========================================================
   BOOK
========================================================= */

.report-book {

    color: #ea580c;

    font-weight: 700;

    line-height: 1.45;

}


/* =========================================================
   DATES
========================================================= */

.report-date {

    color: #64748b;

    font-size: 8px;

    line-height: 1.5;

}


/* =========================================================
   STATUS
========================================================= */

.report-status {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 5px;

    min-height: 24px;

    padding: 4px 9px;

    border-radius: 15px;

    font-size: 8px;

    font-weight: 700;

    line-height: 1.2;

    white-space: nowrap;

}


.report-status-borrowed {

    color: #9a3412;

    background: #fff7ed;

    border: 1px solid #fed7aa;

}


.report-status-returned {

    color: #166534;

    background: #dcfce7;

    border: 1px solid #bbf7d0;

}


/* =========================================================
   EMPTY STATE
========================================================= */

.report-empty {

    padding: 55px 20px;

    text-align: center;

}


.report-empty-icon {

    width: 58px;

    height: 58px;

    display: flex;

    align-items: center;

    justify-content: center;

    margin: 0 auto 13px;

    color: #f97316;

    background: #fff4e8;

    border-radius: 12px;

    font-size: 24px;

}


.report-empty h3 {

    margin: 0 0 6px;

    color: #182230;

    font-size: 17px;

    font-weight: 700;

}


.report-empty p {

    margin: 0;

    color: #98a2b3;

    font-size: 10px;

}


/* =========================================================
   BOTTOM BAR
========================================================= */

.report-bottom {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 12px;

    margin-top: 14px;

}


.report-bottom-note {

    color: #98a2b3;

    font-size: 9px;

}


.report-back {

    min-height: 35px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 5px;

    padding: 0 12px;

    color: #475569 !important;

    background: #ffffff !important;

    border: 1px solid #cbd5e1 !important;

    border-radius: 7px !important;

    font-size: 9px;

    font-weight: 600;

    line-height: 33px;

    text-decoration: none !important;

}


.report-back:hover {

    color: #182230 !important;

    background: #f8fafc !important;

}


/* =========================================================
   1100PX
========================================================= */

@media (max-width: 1100px) {

    body {

        margin-left: 220px !important;

        width: calc(100% - 220px) !important;

        max-width: calc(100% - 220px) !important;

    }


    .report-page {

        width: calc(100% - 28px);

    }


    .report-summary {

        grid-template-columns:
            repeat(3,minmax(0,1fr));

    }

}


/* =========================================================
   850PX
========================================================= */

@media (max-width: 850px) {

    .report-summary {

        grid-template-columns:
            repeat(2,minmax(0,1fr));

    }


    .report-hero-count {

        display: none;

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


    .report-page {

        width: 92%;

        margin: 18px auto 40px;

    }


    .report-hero {

        display: block;

        min-height: 0;

        padding: 20px 18px;

        border-radius: 12px;

    }


    .report-hero-title {

        font-size: 20px;

    }


    .report-hero-subtitle {

        font-size: 10px;

    }


    .report-control-bar {

        display: block;

        padding: 11px;

    }


    .report-control-text {

        margin-bottom: 10px;

    }


    .report-print {

        width: 100%;

    }


    .report-summary {

        grid-template-columns: 1fr;

        gap: 10px;

    }


    .report-summary-card {

        min-height: 125px;

    }


    .report-records-table {

        min-width: 980px !important;

    }


    .report-records-wrapper {

        overflow-x: auto !important;

    }


    .report-bottom {

        display: block;

        text-align: center;

    }


    .report-bottom-note {

        margin-bottom: 9px;

    }


    .report-back {

        width: 100%;

    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .report-page {

        width: 94%;

    }


    .report-hero-title {

        font-size: 18px;

    }


    .report-summary-number {

        font-size: 26px;

    }

}


/* =========================================================
   PRINT
========================================================= */

@media print {

    .uiu-sidebar,
    .uiu-sidebar-toggle,
    .uiu-sidebar-overlay,
    .report-control-bar,
    .report-bottom {

        display: none !important;

    }


    body {

        margin-left: 0 !important;

        width: 100% !important;

        max-width: none !important;

        padding: 0 !important;

        background: #ffffff !important;

    }


    .report-page {

        width: 100% !important;

        max-width: none !important;

        margin: 0 !important;

    }


    .report-hero,
    .report-summary-card,
    .report-records {

        box-shadow: none !important;

    }


    .report-records-table {

        min-width: 0 !important;

    }

}

</style>


<!-- =========================================================
     REPORT PAGE
========================================================= -->

<div class="report-page">


    <!-- =====================================================
         HERO
    ====================================================== -->

    <section class="report-hero">


        <div class="report-hero-content">


            <h1 class="report-hero-title">

                <i class="icon-bar-chart"></i>

                Library Reports

            </h1>


            <p class="report-hero-subtitle">

                Track circulation activity, members,
                borrowing transactions and returned books.

            </p>


        </div>


        <div class="report-hero-count">


            <span class="report-hero-count-number">

                <?php

                echo $report_count;

                ?>

            </span>


            <span class="report-hero-count-label">

                Total Records

            </span>


        </div>


    </section>



    <!-- =====================================================
         CONTROL BAR
    ====================================================== -->

    <section class="report-control-bar">


        <div class="report-control-text">

            <strong>
                Report Overview
            </strong>

            &nbsp;•&nbsp;

            Current library statistics and
            detailed circulation records.

        </div>


        <button
            type="button"
            class="report-print"
            onclick="window.print();"
        >

            <i class="icon-print"></i>

            Print Report

        </button>


    </section>



    <!-- =====================================================
         STATISTICS
    ====================================================== -->

    <section class="report-summary">


        <!-- TOTAL BOOKS -->

        <div class="report-summary-card">


            <div class="report-summary-icon">

                <i class="icon-book"></i>

            </div>


            <div class="report-summary-number">

                <?php

                echo $total_books;

                ?>

            </div>


            <div class="report-summary-label">

                Total Books

            </div>


        </div>



        <!-- TOTAL MEMBERS -->

        <div
            class="
                report-summary-card
                summary-blue
            "
        >


            <div class="report-summary-icon">

                <i class="icon-group"></i>

            </div>


            <div class="report-summary-number">

                <?php

                echo $total_members;

                ?>

            </div>


            <div class="report-summary-label">

                Total Members

            </div>


        </div>



        <!-- BORROW TRANSACTIONS -->

        <div
            class="
                report-summary-card
                summary-green
            "
        >


            <div class="report-summary-icon">

                <i class="icon-refresh"></i>

            </div>


            <div class="report-summary-number">

                <?php

                echo $total_borrow;

                ?>

            </div>


            <div class="report-summary-label">

                Borrow Transactions

            </div>


        </div>



        <!-- CURRENTLY BORROWED -->

        <div
            class="
                report-summary-card
                summary-red
            "
        >


            <div class="report-summary-icon">

                <i class="icon-bookmark"></i>

            </div>


            <div class="report-summary-number">

                <?php

                echo $total_pending;

                ?>

            </div>


            <div class="report-summary-label">

                Currently Borrowed

            </div>


        </div>



        <!-- RETURNED -->

        <div
            class="
                report-summary-card
                summary-slate
            "
        >


            <div class="report-summary-icon">

                <i class="icon-ok"></i>

            </div>


            <div class="report-summary-number">

                <?php

                echo $total_returned;

                ?>

            </div>


            <div class="report-summary-label">

                Returned Books

            </div>


        </div>


    </section>



    <!-- =====================================================
         DETAILED RECORDS
    ====================================================== -->

    <section class="report-records">


        <div class="report-records-header">


            <div class="report-records-title">

                <i class="icon-list-alt"></i>

                Borrowing & Return Records

            </div>


            <div class="report-records-meta">

                <?php

                echo $report_count;

                ?>

                record(s)

            </div>


        </div>



        <div class="report-records-wrapper">


            <table
                class="
                    report-records-table
                "
            >


                <thead>


                    <tr>


                        <th>
                            Borrow ID
                        </th>


                        <th>
                            Member
                        </th>


                        <th>
                            Book
                        </th>


                        <th>
                            Borrow Date
                        </th>


                        <th>
                            Due Date
                        </th>


                        <th>
                            Status
                        </th>


                        <th>
                            Return Date
                        </th>


                    </tr>


                </thead>


                <tbody>


                <?php

                if (
                    $report_count > 0
                ) {


                    while (
                        $row =
                        mysqli_fetch_assoc(
                            $report_query
                        )
                    ) {


                        $member_name =
                            trim(
                                (
                                    $row['firstname']
                                    ?? ''
                                )
                                .
                                ' '
                                .
                                (
                                    $row['lastname']
                                    ?? ''
                                )
                            );


                        if (
                            $member_name === ''
                        ) {

                            $member_name =
                                'Unknown Member';

                        }


                        $book_title =
                            $row['book_title']
                            ??
                            'Unknown Book';


                        $status =
                            strtolower(
                                trim(
                                    $row[
                                        'borrow_status'
                                    ]
                                    ??
                                    ''
                                )
                            );


                        $is_returned =
                            (
                                $status ===
                                'returned'
                            );

                ?>


                    <tr>


                        <!-- BORROW ID -->

                        <td>

                            <span
                                class="
                                    report-id
                                "
                            >

                                #<?php

                                echo htmlspecialchars(
                                    $row['borrow_id']
                                );

                                ?>

                            </span>

                        </td>



                        <!-- MEMBER -->

                        <td>

                            <span
                                class="
                                    report-member
                                "
                            >

                                <?php

                                echo htmlspecialchars(
                                    $member_name
                                );

                                ?>

                            </span>

                        </td>



                        <!-- BOOK -->

                        <td>

                            <span
                                class="
                                    report-book
                                "
                            >

                                <?php

                                echo htmlspecialchars(
                                    $book_title
                                );

                                ?>

                            </span>

                        </td>



                        <!-- BORROW DATE -->

                        <td>

                            <span
                                class="
                                    report-date
                                "
                            >

                                <?php

                                echo htmlspecialchars(
                                    $row[
                                        'date_borrow'
                                    ]
                                );

                                ?>

                            </span>

                        </td>



                        <!-- DUE DATE -->

                        <td>

                            <span
                                class="
                                    report-date
                                "
                            >

                                <?php

                                echo htmlspecialchars(
                                    $row[
                                        'due_date'
                                    ]
                                );

                                ?>

                            </span>

                        </td>



                        <!-- STATUS -->

                        <td>


                            <?php

                            if (
                                $is_returned
                            ) {

                            ?>


                                <span
                                    class="
                                        report-status
                                        report-status-returned
                                    "
                                >

                                    <i class="icon-ok"></i>

                                    Returned

                                </span>


                            <?php

                            }
                            else {

                            ?>


                                <span
                                    class="
                                        report-status
                                        report-status-borrowed
                                    "
                                >

                                    <i class="icon-book"></i>

                                    Borrowed

                                </span>


                            <?php

                            }

                            ?>


                        </td>



                        <!-- RETURN DATE -->

                        <td>

                            <span
                                class="
                                    report-date
                                "
                            >

                                <?php

                                if (
                                    !empty(
                                        $row[
                                            'date_return'
                                        ]
                                    )
                                ) {

                                    echo htmlspecialchars(
                                        $row[
                                            'date_return'
                                        ]
                                    );

                                }
                                else {

                                    echo '-';

                                }

                                ?>

                            </span>

                        </td>


                    </tr>


                <?php

                    }


                }
                else {

                ?>


                    <tr>


                        <td colspan="7">


                            <div
                                class="
                                    report-empty
                                "
                            >


                                <div
                                    class="
                                        report-empty-icon
                                    "
                                >

                                    <i
                                        class="
                                            icon-bar-chart
                                        "
                                    ></i>

                                </div>


                                <h3>

                                    No Records Found

                                </h3>


                                <p>

                                    There are currently no
                                    borrowing or return records.

                                </p>


                            </div>


                        </td>


                    </tr>


                <?php

                }

                ?>


                </tbody>


            </table>


        </div>


    </section>



    <!-- =====================================================
         BOTTOM
    ====================================================== -->

    <div class="report-bottom">


        <div class="report-bottom-note">

            <i class="icon-info-sign"></i>

            UIU Central Library circulation report

        </div>


        <a
            href="dashboard.php"
            class="report-back"
        >

            <i class="icon-arrow-left"></i>

            Back to Dashboard

        </a>


    </div>


</div>


<?php

include('footer.php');

?>