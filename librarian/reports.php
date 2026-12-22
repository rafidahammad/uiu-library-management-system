<?php

include('header.php');
include('session.php');
include('dbcon.php');
include('navbar.php');


/* =========================================================
   REPORT QUERY FUNCTION
========================================================= */

function report_rows($conn, $sql)
{
    $q = mysqli_query($conn, $sql);

    if (!$q) {

        die(
            'Report query failed: '
            . htmlspecialchars(
                mysqli_error($conn)
            )
        );

    }

    return $q;
}


/* =========================================================
   REPORT DATA
========================================================= */

$top_books = report_rows(
    $conn,
    "SELECT
        b.book_title,
        b.author,
        COUNT(*) AS borrow_count
     FROM borrowdetails bd
     JOIN book b
        ON b.book_id = bd.book_id
     GROUP BY
        b.book_id,
        b.book_title,
        b.author
     ORDER BY
        borrow_count DESC,
        b.book_title ASC
     LIMIT 10"
);


$active_students = report_rows(
    $conn,
    "SELECT
        m.member_id,
        CONCAT(
            m.firstname,
            ' ',
            m.lastname
        ) AS member_name,
        COUNT(*) AS active_books
     FROM borrowdetails bd
     JOIN borrow bo
        ON bo.borrow_id = bd.borrow_id
     JOIN member m
        ON m.member_id = bo.member_id
     WHERE LOWER(
         TRIM(bd.borrow_status)
     ) IN (
         'pending',
         'borrowed',
         'return_requested'
     )
     GROUP BY
        m.member_id,
        member_name
     ORDER BY
        active_books DESC,
        member_name ASC
     LIMIT 10"
);


$overdue = report_rows(
    $conn,
    "SELECT
        CONCAT(
            m.firstname,
            ' ',
            m.lastname
        ) AS member_name,
        b.book_title,
        bo.due_date,
        DATEDIFF(
            CURDATE(),
            bo.due_date
        ) AS overdue_days,
        COALESCE(
            f.total_fine,
            0
        ) AS total_fine
     FROM borrowdetails bd
     JOIN borrow bo
        ON bo.borrow_id = bd.borrow_id
     JOIN member m
        ON m.member_id = bo.member_id
     JOIN book b
        ON b.book_id = bd.book_id
     LEFT JOIN fines f
        ON f.borrow_details_id =
           bd.borrow_details_id
     WHERE LOWER(
         TRIM(bd.borrow_status)
     ) IN (
         'pending',
         'borrowed',
         'return_requested'
     )
     AND bo.due_date < CURDATE()
     ORDER BY
        overdue_days DESC"
);


$fines = report_rows(
    $conn,
    "SELECT
        COUNT(*) AS total_fines,
        COALESCE(
            SUM(total_fine),
            0
        ) AS total_amount,
        COALESCE(
            SUM(
                CASE
                    WHEN payment_status = 'Paid'
                    THEN total_fine
                    ELSE 0
                END
            ),
            0
        ) AS paid_amount,
        COALESCE(
            SUM(
                CASE
                    WHEN payment_status <> 'Paid'
                    THEN total_fine
                    ELSE 0
                END
            ),
            0
        ) AS unpaid_amount
     FROM fines"
);


$categories = report_rows(
    $conn,
    "SELECT
        c.classname,
        COUNT(
            b.book_id
        ) AS total_books,
        COALESCE(
            SUM(b.book_copies),
            0
        ) AS total_copies
     FROM category c
     LEFT JOIN book b
        ON b.category_id =
           c.category_id
     GROUP BY
        c.category_id,
        c.classname
     ORDER BY
        total_books DESC,
        c.classname ASC"
);


$fine_summary =
    mysqli_fetch_assoc(
        $fines
    );

?>

<!doctype html>

<html lang="en">

<head>

<meta charset="utf-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1"
>

<title>
    DBMS Reports | UIU Library
</title>


<link
    rel="stylesheet"
    href="../css/bootstrap.css"
>

<link
    rel="stylesheet"
    href="../css/bootstrap-responsive.css"
>

<link
    rel="stylesheet"
    href="../css/style.css"
>


<style>

/* =========================================================
   UIU LIBRARY REPORTS
   SIDEBAR COMPATIBLE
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
   MAIN WRAPPER
========================================================= */

.report-page {

    width: calc(100% - 40px);

    max-width: 1380px;

    margin: 25px auto 50px;

}


/* =========================================================
   HERO
========================================================= */

.report-hero {

    position: relative;

    overflow: hidden;

    width: 100%;

    margin-bottom: 18px;

    padding: 24px 28px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 16px;

    box-shadow:
        0 7px 24px
        rgba(15, 23, 42, 0.055);

}


.report-hero::before {

    content: "";

    position: absolute;

    top: 0;
    left: 0;
    bottom: 0;

    width: 6px;

    background: #f97316;

}


.report-hero::after {

    content: "";

    position: absolute;

    width: 190px;

    height: 190px;

    right: -75px;

    top: -90px;

    border-radius: 50%;

    background: #fff5eb;

    pointer-events: none;

}


/* =========================================================
   HERO CONTENT
========================================================= */

.report-hero-content {

    position: relative;

    z-index: 2;

}


.report-hero-top {

    display: flex;

    align-items: flex-start;

    justify-content: space-between;

    gap: 20px;

    margin-bottom: 18px;

}


.report-title-area {

    min-width: 0;

}


.report-hero h1 {

    margin: 0 0 7px;

    color: #182230;

    font-size: 29px;

    font-weight: 750;

    line-height: 1.25;

    letter-spacing: -0.6px;

}


.report-hero h1 i {

    color: #f97316;

    margin-right: 8px;

}


.report-hero-description {

    max-width: 850px;

    margin: 0;

    color: #667085;

    font-size: 13px;

    line-height: 1.6;

}


/* =========================================================
   PRINT BUTTON
========================================================= */

.report-print-button {

    flex: 0 0 auto;

    min-height: 38px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    padding: 0 15px;

    color: #ffffff !important;

    background: #475569 !important;

    border: none !important;

    border-radius: 8px !important;

    font-size: 11px;

    font-weight: 700;

    line-height: 38px;

    text-decoration: none !important;

    text-shadow: none !important;

    box-shadow: none !important;

}


.report-print-button:hover {

    color: #ffffff !important;

    background: #334155 !important;

}


/* =========================================================
   METRICS
========================================================= */

.report-metrics {

    display: grid;

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    gap: 12px;

}


/* =========================================================
   METRIC CARD
========================================================= */

.report-metric {

    min-width: 0;

    padding: 15px 16px;

    background: #f8fafc;

    border: 1px solid #e2e8f0;

    border-radius: 11px;

}


.report-metric-label {

    display: block;

    margin-bottom: 7px;

    color: #64748b;

    font-size: 10px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: .4px;

}


.report-metric-value {

    display: block;

    color: #182230;

    font-size: 20px;

    font-weight: 750;

    line-height: 1.2;

    white-space: nowrap;

}


/* =========================================================
   METRIC VARIANTS
========================================================= */

.report-metric.orange {

    border-top: 3px solid #f97316;

}


.report-metric.orange .report-metric-value {

    color: #ea580c;

}


.report-metric.blue {

    border-top: 3px solid #2563eb;

}


.report-metric.blue .report-metric-value {

    color: #2563eb;

}


.report-metric.green {

    border-top: 3px solid #059669;

}


.report-metric.green .report-metric-value {

    color: #059669;

}


.report-metric.red {

    border-top: 3px solid #dc2626;

}


.report-metric.red .report-metric-value {

    color: #dc2626;

}


/* =========================================================
   REPORT CARD
========================================================= */

.report-card {

    width: 100%;

    margin-bottom: 18px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 14px;

    box-shadow:
        0 6px 20px
        rgba(15, 23, 42, 0.05);

    overflow: hidden;

}


/* =========================================================
   CARD HEADING
========================================================= */

.report-card-header {

    display: flex;

    align-items: center;

    gap: 10px;

    padding: 15px 18px;

    background: #f8fafc;

    border-bottom: 1px solid #e2e8f0;

}


.report-number {

    width: 27px;

    height: 27px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    flex: 0 0 auto;

    color: #ffffff;

    background: #f97316;

    border-radius: 7px;

    font-size: 11px;

    font-weight: 700;

}


.report-card-header h2 {

    margin: 0;

    color: #182230;

    font-size: 17px;

    font-weight: 700;

    line-height: 1.3;

}


/* =========================================================
   CARD BODY
========================================================= */

.report-card-body {

    width: 100%;

    padding: 0;

}


/* =========================================================
   TABLE WRAPPER
========================================================= */

.report-table-wrapper {

    width: 100%;

    max-width: 100%;

    overflow-x: auto;

    overflow-y: hidden;

}


/* =========================================================
   REPORT TABLE
========================================================= */

.report-table {

    width: 100% !important;

    max-width: 100% !important;

    min-width: 0 !important;

    margin: 0 !important;

    table-layout: fixed !important;

    border-collapse: collapse !important;

    background: #ffffff;

}


/* =========================================================
   TABLE HEAD
========================================================= */

.report-table thead th {

    height: 44px;

    padding: 0 9px !important;

    color: #ffffff !important;

    background: #101828 !important;

    border: none !important;

    border-right: 1px solid #263449 !important;

    font-size: 10px !important;

    font-weight: 700 !important;

    line-height: 1.2;

    text-align: center;

    vertical-align: middle;

    white-space: normal !important;

    word-break: break-word;

}


.report-table thead th:last-child {

    border-right: none !important;

}


/* =========================================================
   TABLE BODY
========================================================= */

.report-table tbody td {

    min-height: 52px;

    padding: 10px 9px !important;

    color: #475569;

    background: #ffffff;

    border-top: 1px solid #e5e7eb !important;

    border-right: 1px solid #e5e7eb !important;

    font-size: 10px !important;

    line-height: 1.4;

    text-align: center;

    vertical-align: middle;

    white-space: normal !important;

    word-break: break-word;

    overflow-wrap: anywhere;

}


.report-table tbody td:last-child {

    border-right: none !important;

}


.report-table tbody tr:hover td {

    background: #fffaf5 !important;

}


/* =========================================================
   PRIMARY TEXT
========================================================= */

.report-primary {

    color: #182230;

    font-weight: 700;

}


.report-book {

    color: #ea580c;

    font-weight: 700;

}


.report-member {

    color: #2563eb;

    font-weight: 700;

}


/* =========================================================
   INDEX NUMBER
========================================================= */

.report-index {

    width: 25px;

    height: 25px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    color: #64748b;

    background: #f1f5f9;

    border: 1px solid #e2e8f0;

    border-radius: 50%;

    font-size: 9px;

    font-weight: 700;

}


/* =========================================================
   NUMERIC BADGE
========================================================= */

.report-count {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-width: 32px;

    min-height: 25px;

    padding: 0 7px;

    color: #2563eb;

    background: #eff6ff;

    border: 1px solid #dbeafe;

    border-radius: 20px;

    font-size: 9px;

    font-weight: 700;

}


/* =========================================================
   ACTIVE BOOKS
========================================================= */

.report-active-count {

    color: #059669;

    background: #ecfdf5;

    border-color: #a7f3d0;

}


/* =========================================================
   OVERDUE
========================================================= */

.report-overdue {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-width: 40px;

    min-height: 25px;

    padding: 0 7px;

    color: #991b1b;

    background: #fee2e2;

    border: 1px solid #fecaca;

    border-radius: 20px;

    font-size: 9px;

    font-weight: 700;

}


/* =========================================================
   FINE
========================================================= */

.report-fine {

    color: #dc2626;

    font-weight: 700;

    white-space: nowrap;

}


/* =========================================================
   CATEGORY
========================================================= */

.report-category {

    color: #7c3aed;

    font-weight: 700;

}


/* =========================================================
   NO DATA
========================================================= */

.report-empty {

    padding: 25px !important;

    color: #94a3b8 !important;

    text-align: center !important;

    font-size: 12px !important;

}


/* =========================================================
   TABLE COLUMN SIZES
========================================================= */

/* Most Borrowed Books */

.report-most-books th:nth-child(1),
.report-most-books td:nth-child(1) {
    width: 8%;
}

.report-most-books th:nth-child(2),
.report-most-books td:nth-child(2) {
    width: 47%;
}

.report-most-books th:nth-child(3),
.report-most-books td:nth-child(3) {
    width: 30%;
}

.report-most-books th:nth-child(4),
.report-most-books td:nth-child(4) {
    width: 15%;
}


/* Active Borrowers */

.report-active-students th:nth-child(1),
.report-active-students td:nth-child(1) {
    width: 20%;
}

.report-active-students th:nth-child(2),
.report-active-students td:nth-child(2) {
    width: 55%;
}

.report-active-students th:nth-child(3),
.report-active-students td:nth-child(3) {
    width: 25%;
}


/* Overdue */

.report-overdue-table th:nth-child(1),
.report-overdue-table td:nth-child(1) {
    width: 20%;
}

.report-overdue-table th:nth-child(2),
.report-overdue-table td:nth-child(2) {
    width: 27%;
}

.report-overdue-table th:nth-child(3),
.report-overdue-table td:nth-child(3) {
    width: 17%;
}

.report-overdue-table th:nth-child(4),
.report-overdue-table td:nth-child(4) {
    width: 18%;
}

.report-overdue-table th:nth-child(5),
.report-overdue-table td:nth-child(5) {
    width: 18%;
}


/* Categories */

.report-categories th:nth-child(1),
.report-categories td:nth-child(1) {
    width: 50%;
}

.report-categories th:nth-child(2),
.report-categories td:nth-child(2) {
    width: 25%;
}

.report-categories th:nth-child(3),
.report-categories td:nth-child(3) {
    width: 25%;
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


    .report-page {

        width: calc(100% - 28px);

    }


    .report-hero h1 {

        font-size: 24px;

    }


    .report-table thead th {

        font-size: 9px !important;

    }


    .report-table tbody td {

        font-size: 9px !important;

    }

}


/* =========================================================
   SMALL TABLET
========================================================= */

@media (max-width: 900px) {

    .report-metrics {

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

    }


    .report-hero-top {

        display: block;

    }


    .report-print-button {

        margin-top: 12px;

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

        margin: 18px auto 45px;

    }


    .report-hero {

        padding: 21px 18px;

    }


    .report-hero h1 {

        font-size: 21px;

    }


    .report-hero-description {

        font-size: 12px;

    }


    .report-metrics {

        grid-template-columns: 1fr;

        gap: 9px;

    }


    .report-metric {

        padding: 13px;

    }


    .report-metric-value {

        font-size: 19px;

    }


    .report-card-header {

        padding: 13px;

    }


    .report-card-header h2 {

        font-size: 15px;

    }


    .report-table {

        min-width: 780px !important;

    }

}


/* =========================================================
   PRINT
========================================================= */

@media print {

    .uiu-sidebar,
    .uiu-sidebar-toggle,
    .uiu-sidebar-overlay,
    .report-print-button {

        display: none !important;

    }


    body {

        margin-left: 0 !important;

        width: 100% !important;

        max-width: 100% !important;

        padding: 0 !important;

        background: #ffffff !important;

    }


    .report-page {

        width: 100% !important;

        max-width: none !important;

        margin: 0 !important;

    }


    .report-hero,
    .report-card {

        border: 1px solid #dddddd !important;

        box-shadow: none !important;

    }


    .report-table {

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


            <div class="report-hero-top">


                <div class="report-title-area">


                    <h1>

                        <i class="icon-bar-chart"></i>

                        Library Reports

                    </h1>


                    <p class="report-hero-description">

                        Operational and analytical reports
                        demonstrating JOIN, GROUP BY,
                        aggregate functions, CASE,
                        DATEDIFF and relational views.

                    </p>


                </div>


                <button
                    type="button"
                    class="report-print-button"
                    onclick="window.print()"
                >

                    <i class="icon-print"></i>

                    Print Reports

                </button>


            </div>



            <!-- =================================================
                 METRICS
            ================================================== -->

            <div class="report-metrics">


                <div class="report-metric orange">


                    <span class="report-metric-label">

                        Total Fine Records

                    </span>


                    <span class="report-metric-value">

                        <?php

                        echo intval(
                            $fine_summary['total_fines']
                        );

                        ?>

                    </span>


                </div>



                <div class="report-metric blue">


                    <span class="report-metric-label">

                        Total Fine Amount

                    </span>


                    <span class="report-metric-value">

                        Tk.

                        <?php

                        echo number_format(
                            (float)
                            $fine_summary['total_amount'],
                            2
                        );

                        ?>

                    </span>


                </div>



                <div class="report-metric green">


                    <span class="report-metric-label">

                        Paid

                    </span>


                    <span class="report-metric-value">

                        Tk.

                        <?php

                        echo number_format(
                            (float)
                            $fine_summary['paid_amount'],
                            2
                        );

                        ?>

                    </span>


                </div>



                <div class="report-metric red">


                    <span class="report-metric-label">

                        Unpaid

                    </span>


                    <span class="report-metric-value">

                        Tk.

                        <?php

                        echo number_format(
                            (float)
                            $fine_summary['unpaid_amount'],
                            2
                        );

                        ?>

                    </span>


                </div>


            </div>


        </div>


    </section>



    <!-- =====================================================
         1. MOST BORROWED BOOKS
    ====================================================== -->

    <section class="report-card">


        <div class="report-card-header">


            <span class="report-number">

                1

            </span>


            <h2>

                Most Borrowed Books

            </h2>


        </div>


        <div class="report-card-body">


            <div class="report-table-wrapper">


                <table
                    class="
                        report-table
                        report-most-books
                    "
                >


                    <thead>


                        <tr>


                            <th>
                                #
                            </th>


                            <th>
                                Book
                            </th>


                            <th>
                                Author
                            </th>


                            <th>
                                Borrow Count
                            </th>


                        </tr>


                    </thead>


                    <tbody>


                    <?php

                    $i = 1;

                    while (
                        $r =
                        mysqli_fetch_assoc(
                            $top_books
                        )
                    ) {

                    ?>


                        <tr>


                            <td>


                                <span class="report-index">

                                    <?php

                                    echo $i++;

                                    ?>

                                </span>


                            </td>


                            <td class="report-book">

                                <?php

                                echo htmlspecialchars(
                                    $r['book_title']
                                );

                                ?>

                            </td>


                            <td class="report-primary">

                                <?php

                                echo htmlspecialchars(
                                    $r['author']
                                );

                                ?>

                            </td>


                            <td>


                                <span class="report-count">

                                    <?php

                                    echo $r['borrow_count'];

                                    ?>

                                </span>


                            </td>


                        </tr>


                    <?php

                    }


                    ?>

                    </tbody>


                </table>


            </div>


        </div>


    </section>



    <!-- =====================================================
         2. MOST ACTIVE BORROWERS
    ====================================================== -->

    <section class="report-card">


        <div class="report-card-header">


            <span class="report-number">

                2

            </span>


            <h2>

                Most Active Borrowers

            </h2>


        </div>


        <div class="report-card-body">


            <div class="report-table-wrapper">


                <table
                    class="
                        report-table
                        report-active-students
                    "
                >


                    <thead>


                        <tr>


                            <th>
                                Member ID
                            </th>


                            <th>
                                Student / Member
                            </th>


                            <th>
                                Active Books
                            </th>


                        </tr>


                    </thead>


                    <tbody>


                    <?php

                    while (
                        $r =
                        mysqli_fetch_assoc(
                            $active_students
                        )
                    ) {

                    ?>


                        <tr>


                            <td class="report-data">

                                <?php

                                echo $r['member_id'];

                                ?>

                            </td>


                            <td class="report-member">

                                <?php

                                echo htmlspecialchars(
                                    $r['member_name']
                                );

                                ?>

                            </td>


                            <td>


                                <span
                                    class="
                                        report-count
                                        report-active-count
                                    "
                                >

                                    <?php

                                    echo $r['active_books'];

                                    ?>

                                </span>


                            </td>


                        </tr>


                    <?php

                    }

                    ?>


                    </tbody>


                </table>


            </div>


        </div>


    </section>



    <!-- =====================================================
         3. OVERDUE BOOKS
    ====================================================== -->

    <section class="report-card">


        <div class="report-card-header">


            <span class="report-number">

                3

            </span>


            <h2>

                Overdue Books

            </h2>


        </div>


        <div class="report-card-body">


            <div class="report-table-wrapper">


                <table
                    class="
                        report-table
                        report-overdue-table
                    "
                >


                    <thead>


                        <tr>


                            <th>
                                Member
                            </th>


                            <th>
                                Book
                            </th>


                            <th>
                                Due Date
                            </th>


                            <th>
                                Overdue Days
                            </th>


                            <th>
                                Fine
                            </th>


                        </tr>


                    </thead>


                    <tbody>


                    <?php

                    while (
                        $r =
                        mysqli_fetch_assoc(
                            $overdue
                        )
                    ) {

                    ?>


                        <tr>


                            <td class="report-member">

                                <?php

                                echo htmlspecialchars(
                                    $r['member_name']
                                );

                                ?>

                            </td>


                            <td class="report-book">

                                <?php

                                echo htmlspecialchars(
                                    $r['book_title']
                                );

                                ?>

                            </td>


                            <td class="report-data">

                                <?php

                                echo $r['due_date'];

                                ?>

                            </td>


                            <td>


                                <span
                                    class="report-overdue"
                                >

                                    <?php

                                    echo $r['overdue_days'];

                                    ?>

                                    day(s)

                                </span>


                            </td>


                            <td class="report-fine">

                                Tk.

                                <?php

                                echo number_format(
                                    (float)
                                    $r['total_fine'],
                                    2
                                );

                                ?>


                            </td>


                        </tr>


                    <?php

                    }

                    ?>


                    </tbody>


                </table>


            </div>


        </div>


    </section>



    <!-- =====================================================
         4. BOOKS BY CATEGORY
    ====================================================== -->

    <section class="report-card">


        <div class="report-card-header">


            <span class="report-number">

                4

            </span>


            <h2>

                Books by Category

            </h2>


        </div>


        <div class="report-card-body">


            <div class="report-table-wrapper">


                <table
                    class="
                        report-table
                        report-categories
                    "
                >


                    <thead>


                        <tr>


                            <th>
                                Category
                            </th>


                            <th>
                                Book Titles
                            </th>


                            <th>
                                Total Copies
                            </th>


                        </tr>


                    </thead>


                    <tbody>


                    <?php

                    while (
                        $r =
                        mysqli_fetch_assoc(
                            $categories
                        )
                    ) {

                    ?>


                        <tr>


                            <td class="report-category">

                                <?php

                                echo htmlspecialchars(
                                    $r['classname']
                                );

                                ?>

                            </td>


                            <td>


                                <span class="report-count">

                                    <?php

                                    echo $r['total_books'];

                                    ?>

                                </span>


                            </td>


                            <td>


                                <span class="report-count">

                                    <?php

                                    echo $r['total_copies'];

                                    ?>

                                </span>


                            </td>


                        </tr>


                    <?php

                    }

                    ?>


                    </tbody>


                </table>


            </div>


        </div>


    </section>



</div>


</body>

</html>