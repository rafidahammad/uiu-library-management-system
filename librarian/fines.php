<?php

include('header.php');
include('session.php');
include('navbar.php');


/*
|--------------------------------------------------------------------------
| FILTER (All / Unpaid / Paid)
|--------------------------------------------------------------------------
*/

$status_filter = isset($_GET['status'])
    ? $_GET['status']
    : '';


/*
|--------------------------------------------------------------------------
| SUMMARY NUMBERS
|--------------------------------------------------------------------------
*/

$summary_query = mysqli_query(
    $conn,
    "SELECT
        COUNT(*) AS total_fines,

        SUM(
            CASE
                WHEN payment_status = 'Unpaid'
                THEN 1
                ELSE 0
            END
        ) AS unpaid_count,

        SUM(
            CASE
                WHEN payment_status = 'Unpaid'
                THEN total_fine
                ELSE 0
            END
        ) AS unpaid_amount,

        SUM(
            CASE
                WHEN payment_status = 'Paid'
                THEN total_fine
                ELSE 0
            END
        ) AS paid_amount

     FROM fines"
)
or die(
    mysqli_error($conn)
);


$summary =
    mysqli_fetch_assoc(
        $summary_query
    );


$total_fines =
    $summary['total_fines']
    ? $summary['total_fines']
    : 0;


$unpaid_count =
    $summary['unpaid_count']
    ? $summary['unpaid_count']
    : 0;


$unpaid_amount =
    $summary['unpaid_amount']
    ? $summary['unpaid_amount']
    : 0;


$paid_amount =
    $summary['paid_amount']
    ? $summary['paid_amount']
    : 0;


/*
|--------------------------------------------------------------------------
| FINES LIST
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT

        fines.*,

        member.firstname,
        member.lastname,
        member.year_level,

        type.borrowertype AS type,

        book.book_title,

        borrow.date_borrow,
        borrow.due_date

    FROM fines

    LEFT JOIN member
        ON fines.member_id =
           member.member_id

    LEFT JOIN type
        ON member.type_id =
           type.id

    LEFT JOIN borrowdetails
        ON fines.borrow_details_id =
           borrowdetails.borrow_details_id

    LEFT JOIN borrow
        ON borrowdetails.borrow_id =
           borrow.borrow_id

    LEFT JOIN book
        ON borrowdetails.book_id =
           book.book_id
";


if (
    $status_filter === 'Unpaid'
    ||
    $status_filter === 'Paid'
) {

    $status_filter_safe =
        mysqli_real_escape_string(
            $conn,
            $status_filter
        );


    $sql .= "
        WHERE fines.payment_status =
        '$status_filter_safe'
    ";

}


$sql .= "
    ORDER BY
    fines.fine_id DESC
";


$fines_query =
    mysqli_query(
        $conn,
        $sql
    )
    or die(
        mysqli_error($conn)
    );

?>

<style>

/* =========================================================
   UIU LIBRARY - FINE MANAGEMENT
   SLIGHTLY LARGER / MORE READABLE VERSION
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

.fines-management-page {

    width: calc(100% - 36px);

    max-width: 1500px;

    margin: 24px auto 50px;

}


/* =========================================================
   HEADER
========================================================= */

.fines-page-header {

    position: relative;

    overflow: hidden;

    width: 100%;

    margin-bottom: 17px;

    padding: 22px 26px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 15px;

    box-shadow:
        0 7px 24px
        rgba(15, 23, 42, 0.055);

}


.fines-page-header::before {

    content: "";

    position: absolute;

    top: 0;
    left: 0;
    bottom: 0;

    width: 6px;

    background: #dc2626;

}


.fines-page-header::after {

    content: "";

    position: absolute;

    width: 180px;

    height: 180px;

    right: -70px;

    top: -85px;

    border-radius: 50%;

    background: #fef2f2;

    pointer-events: none;

}


.fines-header-content {

    position: relative;

    z-index: 2;

}


.fines-page-title {

    margin: 0 0 6px;

    color: #182230;

    font-size: 28px;

    font-weight: 750;

    line-height: 1.25;

    letter-spacing: -0.5px;

}


.fines-page-title i {

    color: #dc2626;

    margin-right: 8px;

}


.fines-page-subtitle {

    margin: 0;

    color: #667085;

    font-size: 13px;

    line-height: 1.6;

}


/* =========================================================
   RECALCULATION ALERT
========================================================= */

.fines-alert {

    position: relative;

    width: 100%;

    margin-bottom: 16px;

    padding: 12px 42px 12px 16px;

    color: #166534;

    background: #f0fdf4;

    border: 1px solid #bbf7d0;

    border-radius: 9px;

    font-size: 12px;

    line-height: 1.5;

}


.fines-alert strong {

    color: #14532d;

}


/* =========================================================
   SUMMARY GRID
========================================================= */

.fines-summary-grid {

    width: 100%;

    display: grid;

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    gap: 14px;

    margin-bottom: 16px;

}


/* =========================================================
   SUMMARY CARD
========================================================= */

.fines-summary-card {

    position: relative;

    overflow: hidden;

    min-width: 0;

    min-height: 138px;

    padding: 18px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-top: 4px solid #2563eb;

    border-radius: 12px;

    box-shadow:
        0 6px 20px
        rgba(15, 23, 42, 0.055);

}


.fines-summary-card::after {

    content: "";

    position: absolute;

    width: 82px;

    height: 82px;

    right: -30px;

    top: -30px;

    border-radius: 50%;

    background: #eff6ff;

}


.fines-summary-card.unpaid {

    border-top-color: #dc2626;

}


.fines-summary-card.unpaid::after {

    background: #fef2f2;

}


.fines-summary-card.paid {

    border-top-color: #059669;

}


.fines-summary-card.paid::after {

    background: #ecfdf5;

}


/* =========================================================
   SUMMARY ICON
========================================================= */

.fines-summary-icon {

    position: relative;

    z-index: 2;

    width: 36px;

    height: 36px;

    display: flex;

    align-items: center;

    justify-content: center;

    margin-bottom: 10px;

    color: #2563eb;

    background: #eff6ff;

    border-radius: 9px;

    font-size: 14px;

}


.fines-summary-card.unpaid
.fines-summary-icon {

    color: #dc2626;

    background: #fef2f2;

}


.fines-summary-card.paid
.fines-summary-icon {

    color: #059669;

    background: #ecfdf5;

}


/* =========================================================
   SUMMARY VALUE
========================================================= */

.fines-summary-card h2 {

    position: relative;

    z-index: 2;

    margin: 0 0 5px;

    color: #2563eb;

    font-size: 24px;

    font-weight: 750;

    line-height: 1.15;

    white-space: nowrap;

}


.fines-summary-card.unpaid h2 {

    color: #dc2626;

}


.fines-summary-card.paid h2 {

    color: #059669;

}


.fines-summary-card p {

    position: relative;

    z-index: 2;

    margin: 0;

    color: #667085;

    font-size: 11px;

    line-height: 1.4;

}


/* =========================================================
   ACTION BAR
========================================================= */

.fines-action-bar {

    width: 100%;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    margin-bottom: 15px;

    padding: 12px 15px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 10px;

    box-shadow:
        0 5px 18px
        rgba(15, 23, 42, 0.045);

}


.fines-action-description {

    min-width: 0;

    color: #667085;

    font-size: 12px;

    line-height: 1.5;

}


.fines-action-description strong {

    color: #182230;

}


.fines-action-buttons {

    display: flex;

    align-items: center;

    gap: 7px;

    flex: 0 0 auto;

}


.fines-action-button {

    min-height: 35px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    padding: 0 12px;

    color: #ffffff !important;

    border: none !important;

    border-radius: 7px !important;

    font-size: 10px;

    font-weight: 700;

    line-height: 35px;

    text-decoration: none !important;

    text-shadow: none !important;

}


.fines-dashboard-button {

    background: #475569 !important;

}


.fines-dashboard-button:hover {

    background: #334155 !important;

}


.fines-recalculate-button {

    background: #f97316 !important;

}


.fines-recalculate-button:hover {

    background: #ea580c !important;

}


/* =========================================================
   FILTERS
========================================================= */

.fines-filters-card {

    width: 100%;

    margin-bottom: 15px;

    padding: 6px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 10px;

    box-shadow:
        0 5px 18px
        rgba(15, 23, 42, 0.045);

}


.fines-filters {

    display: grid;

    grid-template-columns:
        repeat(3, minmax(0, 1fr));

    gap: 5px;

    margin: 0;

    padding: 0;

    list-style: none;

}


.fines-filters li {

    min-width: 0;

}


.fines-filters a {

    min-height: 37px;

    display: flex;

    align-items: center;

    justify-content: center;

    color: #475569 !important;

    background: transparent !important;

    border-radius: 7px;

    font-size: 11px;

    font-weight: 650;

    text-decoration: none !important;

}


.fines-filters a:hover {

    color: #ea580c !important;

    background: #fff7ed !important;

}


.fines-filters li.active a {

    color: #ffffff !important;

    background: #f97316 !important;

}


/* =========================================================
   TABLE CARD
========================================================= */

.fines-table-card {

    width: 100%;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 13px;

    box-shadow:
        0 7px 22px
        rgba(15, 23, 42, 0.05);

    overflow: hidden;

}


.fines-table-heading {

    display: flex;

    align-items: center;

    gap: 8px;

    padding: 13px 16px;

    color: #182230;

    background: #f8fafc;

    border-bottom: 1px solid #e2e8f0;

    font-size: 13px;

    font-weight: 700;

}


.fines-table-heading i {

    color: #dc2626;

    font-size: 15px;

}


/* =========================================================
   TABLE WRAPPER
========================================================= */

.fines-table-wrapper {

    width: 100%;

    max-width: 100%;

    overflow-x: auto !important;

    overflow-y: hidden;

}


/* =========================================================
   TABLE
========================================================= */

.fines-table {

    width: 100% !important;

    max-width: 100% !important;

    min-width: 0 !important;

    margin: 0 !important;

    table-layout: fixed !important;

    border-collapse: collapse !important;

    background: #ffffff;

}


/* =========================================================
   TABLE HEADER
========================================================= */

.fines-table thead th {

    height: 49px;

    padding: 0 6px !important;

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


.fines-table thead th:last-child {

    border-right: none !important;

}


/* =========================================================
   TABLE BODY
========================================================= */

.fines-table tbody td {

    min-height: 58px;

    padding: 10px 6px !important;

    color: #334155;

    background: #ffffff;

    border-top: 1px solid #e5e7eb !important;

    border-right: 1px solid #e5e7eb !important;

    font-size: 10px !important;

    line-height: 1.35;

    text-align: center;

    vertical-align: middle;

    white-space: normal !important;

    word-break: break-word;

    overflow-wrap: anywhere;

}


.fines-table tbody td:last-child {

    border-right: none !important;

}


.fines-table tbody tr:hover td {

    background: #fffaf5 !important;

}


/* =========================================================
   DATA TEXT
========================================================= */

.fine-id {

    color: #64748b;

    font-size: 10px;

    font-weight: 700;

}


.fine-member {

    color: #2563eb;

    font-size: 10px;

    font-weight: 700;

}


.fine-book {

    color: #ea580c;

    font-size: 10px;

    font-weight: 700;

}


.fine-normal {

    color: #475569;

    font-size: 10px;

}


.fine-total {

    color: #182230;

    font-size: 10px;

    font-weight: 750;

}


/* =========================================================
   OVERDUE
========================================================= */

.fine-overdue-days {

    display: inline-flex;

    align-items: center;

    justify-content: center;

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
   STATUS
========================================================= */

.status-unpaid {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-height: 25px;

    padding: 0 8px;

    color: #991b1b;

    background: #fee2e2;

    border: 1px solid #fecaca;

    border-radius: 20px;

    font-size: 9px;

    font-weight: 700;

}


.status-paid {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-height: 25px;

    padding: 0 8px;

    color: #166534;

    background: #dcfce7;

    border: 1px solid #bbf7d0;

    border-radius: 20px;

    font-size: 9px;

    font-weight: 700;

}


/* =========================================================
   ACTION
========================================================= */

.fine-action-cell {

    text-align: center !important;

    white-space: normal !important;

}


.mark-paid-button {

    min-height: 30px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 4px;

    padding: 0 7px;

    color: #ffffff !important;

    background: #059669 !important;

    border: none !important;

    border-radius: 6px !important;

    font-size: 9px !important;

    font-weight: 700;

    line-height: 30px;

    text-decoration: none !important;

    white-space: nowrap;

}


.mark-paid-button:hover {

    color: #ffffff !important;

    background: #047857 !important;

}


.fine-settled {

    color: #94a3b8;

    font-size: 9px;

    font-weight: 600;

}


/* =========================================================
   COLUMN WIDTHS
   TOTAL = 100%
========================================================= */

.fines-table th:nth-child(1),
.fines-table td:nth-child(1) {
    width: 5%;
}


.fines-table th:nth-child(2),
.fines-table td:nth-child(2) {
    width: 14%;
}


.fines-table th:nth-child(3),
.fines-table td:nth-child(3) {
    width: 9%;
}


.fines-table th:nth-child(4),
.fines-table td:nth-child(4) {
    width: 16%;
}


.fines-table th:nth-child(5),
.fines-table td:nth-child(5) {
    width: 8%;
}


.fines-table th:nth-child(6),
.fines-table td:nth-child(6) {
    width: 8%;
}


.fines-table th:nth-child(7),
.fines-table td:nth-child(7) {
    width: 8%;
}


.fines-table th:nth-child(8),
.fines-table td:nth-child(8) {
    width: 8%;
}


.fines-table th:nth-child(9),
.fines-table td:nth-child(9) {
    width: 8%;
}


.fines-table th:nth-child(10),
.fines-table td:nth-child(10) {
    width: 7%;
}


.fines-table th:nth-child(11),
.fines-table td:nth-child(11) {
    width: 9%;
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


    .fines-management-page {

        width: calc(100% - 28px);

    }


    .fines-page-title {

        font-size: 24px;

    }


    .fines-summary-grid {

        gap: 10px;

    }


    .fines-summary-card {

        padding: 15px 13px;

    }


    .fines-summary-card h2 {

        font-size: 21px;

    }


    .fines-table thead th {

        font-size: 9px !important;

    }


    .fines-table tbody td {

        font-size: 9px !important;

    }

}


/* =========================================================
   SMALL TABLET
========================================================= */

@media (max-width: 900px) {

    .fines-summary-grid {

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

    }


    .fines-action-bar {

        display: block;

    }


    .fines-action-buttons {

        margin-top: 11px;

    }


    .fines-action-button {

        flex: 1;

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


    .fines-management-page {

        width: 92%;

        margin: 18px auto 45px;

    }


    .fines-page-header {

        padding: 21px 18px;

    }


    .fines-page-title {

        font-size: 21px;

    }


    .fines-page-subtitle {

        font-size: 12px;

    }


    .fines-summary-grid {

        grid-template-columns: 1fr;

        gap: 10px;

    }


    .fines-summary-card {

        min-height: 125px;

    }


    .fines-action-bar {

        padding: 13px;

    }


    .fines-action-buttons {

        display: flex;

        flex-direction: column;

        width: 100%;

    }


    .fines-action-button {

        width: 100%;

    }


    .fines-filters {

        grid-template-columns:
            repeat(3, minmax(0, 1fr));

    }


    .fines-table {

        min-width: 1050px !important;

    }


    .fines-table-wrapper {

        overflow-x: auto !important;

    }

}


/* =========================================================
   PRINT
========================================================= */

@media print {

    .uiu-sidebar,
    .uiu-sidebar-toggle,
    .uiu-sidebar-overlay,
    .fines-action-bar,
    .fines-filters-card {

        display: none !important;

    }


    body {

        margin-left: 0 !important;

        width: 100% !important;

        max-width: 100% !important;

        padding: 0 !important;

        background: #ffffff !important;

    }


    .fines-management-page {

        width: 100% !important;

        max-width: none !important;

        margin: 0 !important;

    }


    .fines-page-header,
    .fines-summary-card,
    .fines-table-card {

        box-shadow: none !important;

        border: 1px solid #dddddd !important;

    }


    .fines-table {

        min-width: 0 !important;

    }

}

</style>


<!-- =========================================================
     FINE MANAGEMENT
========================================================= -->

<div class="fines-management-page">


    <!-- HEADER -->

    <section class="fines-page-header">


        <div class="fines-header-content">


            <h1 class="fines-page-title">

                <i class="icon-money"></i>

                Fine Management

            </h1>


            <p class="fines-page-subtitle">

                Monitor overdue fines, payment status,
                outstanding balances and collected payments.

            </p>


        </div>


    </section>



    <!-- RECALCULATION ALERT -->

    <?php

    if (
        isset(
            $_GET['recalculated']
        )
    ) {

    ?>

        <div class="fines-alert">


            <button
                type="button"
                class="close"
                data-dismiss="alert"
            >

                &times;

            </button>


            <strong>

                Recalculation complete.

            </strong>


            Checked

            <?php
            echo (int) $_GET['checked'];
            ?>

            active borrows,


            found

            <?php
            echo (int) $_GET['overdue'];
            ?>

            overdue,


            created

            <?php
            echo (int) $_GET['created'];
            ?>

            new fine(s),


            updated

            <?php
            echo (int) $_GET['updated'];
            ?>

            existing fine(s).


        </div>

    <?php

    }

    ?>



    <!-- SUMMARY -->

    <div class="fines-summary-grid">


        <div class="fines-summary-card">


            <div class="fines-summary-icon">

                <i class="icon-list-alt"></i>

            </div>


            <h2>

                <?php
                echo $total_fines;
                ?>

            </h2>


            <p>
                Total Fine Records
            </p>


        </div>



        <div class="fines-summary-card unpaid">


            <div class="fines-summary-icon">

                <i class="icon-warning-sign"></i>

            </div>


            <h2>

                <?php
                echo $unpaid_count;
                ?>

            </h2>


            <p>
                Students with Unpaid Fines
            </p>


        </div>



        <div class="fines-summary-card unpaid">


            <div class="fines-summary-icon">

                <i class="icon-credit-card"></i>

            </div>


            <h2>

                &#2547;

                <?php
                echo number_format(
                    $unpaid_amount,
                    2
                );
                ?>

            </h2>


            <p>
                Total Unpaid Amount
            </p>


        </div>



        <div class="fines-summary-card paid">


            <div class="fines-summary-icon">

                <i class="icon-ok"></i>

            </div>


            <h2>

                &#2547;

                <?php
                echo number_format(
                    $paid_amount,
                    2
                );
                ?>

            </h2>


            <p>
                Total Collected (Paid)
            </p>


        </div>


    </div>



    <!-- ACTION BAR -->

    <section class="fines-action-bar">


        <div class="fines-action-description">

            <strong>
                Fine Operations
            </strong>

            &nbsp;•&nbsp;

            Review outstanding fines or recalculate
            fines for active borrowings.

        </div>


        <div class="fines-action-buttons">


            <a
                href="dashboard.php"
                class="
                    fines-action-button
                    fines-dashboard-button
                "
            >

                <i class="icon-arrow-left"></i>

                Back to Dashboard

            </a>


            <a
                href="calculate_fines.php"
                class="
                    fines-action-button
                    fines-recalculate-button
                "
                onclick="
                    return confirm(
                        'Recalculate fines for all currently borrowed / return-requested books?'
                    );
                "
            >

                <i class="icon-refresh"></i>

                Recalculate Fines

            </a>


        </div>


    </section>



    <!-- FILTERS -->

    <section class="fines-filters-card">


        <ul class="fines-filters">


            <li
                class="<?php

                    echo (
                        $status_filter === ''
                    )
                        ? 'active'
                        : '';

                ?>"
            >

                <a href="fines.php">
                    All
                </a>

            </li>


            <li
                class="<?php

                    echo (
                        $status_filter === 'Unpaid'
                    )
                        ? 'active'
                        : '';

                ?>"
            >

                <a href="fines.php?status=Unpaid">
                    Unpaid
                </a>

            </li>


            <li
                class="<?php

                    echo (
                        $status_filter === 'Paid'
                    )
                        ? 'active'
                        : '';

                ?>"
            >

                <a href="fines.php?status=Paid">
                    Paid
                </a>

            </li>


        </ul>


    </section>



    <!-- TABLE -->

    <section class="fines-table-card">


        <div class="fines-table-heading">

            <i class="icon-money"></i>

            Fine Records

        </div>


        <div class="fines-table-wrapper">


            <table
                cellpadding="0"
                cellspacing="0"
                border="0"
                class="fines-table"
                id="example"
            >


                <thead>


                    <tr>


                        <th>
                            Fine ID
                        </th>


                        <th>
                            Student / Member
                        </th>


                        <th>
                            Type / Year
                        </th>


                        <th>
                            Book Title
                        </th>


                        <th>
                            Date Borrowed
                        </th>


                        <th>
                            Due Date
                        </th>


                        <th>
                            Overdue Days
                        </th>


                        <th>
                            Fine / Day
                        </th>


                        <th>
                            Total Fine
                        </th>


                        <th>
                            Status
                        </th>


                        <th>
                            Action
                        </th>


                    </tr>


                </thead>


                <tbody>


                <?php


                while (
                    $row =
                    mysqli_fetch_assoc(
                        $fines_query
                    )
                ) {


                ?>


                    <tr>


                        <td class="fine-id">

                            <?php
                            echo $row['fine_id'];
                            ?>

                        </td>


                        <td class="fine-member">

                            <?php

                            echo !empty(
                                $row['firstname']
                            )

                                ? htmlspecialchars(
                                    $row['firstname']
                                    . ' '
                                    . $row['lastname']
                                )

                                : 'Member Not Found';

                            ?>

                        </td>


                        <td class="fine-normal">

                            <?php

                            echo htmlspecialchars(

                                trim(
                                    ($row['type'] ?? '')
                                    . ' '
                                    . ($row['year_level'] ?? '')
                                )

                            );

                            ?>

                        </td>


                        <td class="fine-book">

                            <strong>

                                <?php

                                echo htmlspecialchars(
                                    $row['book_title']
                                    ?? 'Unknown'
                                );

                                ?>

                            </strong>

                        </td>


                        <td class="fine-normal">

                            <?php

                            echo htmlspecialchars(
                                $row['date_borrow']
                                ?? ''
                            );

                            ?>

                        </td>


                        <td class="fine-normal">

                            <?php

                            echo htmlspecialchars(
                                $row['due_date']
                                ?? ''
                            );

                            ?>

                        </td>


                        <td>

                            <span
                                class="fine-overdue-days"
                            >

                                <?php

                                echo $row['overdue_days'];

                                ?>

                                day(s)

                            </span>

                        </td>


                        <td class="fine-normal">

                            &#2547;

                            <?php

                            echo number_format(
                                $row['fine_per_day'],
                                2
                            );

                            ?>

                        </td>


                        <td class="fine-total">

                            &#2547;

                            <?php

                            echo number_format(
                                $row['total_fine'],
                                2
                            );

                            ?>

                        </td>


                        <td>


                            <?php

                            if (
                                strtolower(
                                    $row['payment_status']
                                ) === 'paid'
                            ) {

                            ?>

                                <span class="status-paid">

                                    Paid

                                </span>

                            <?php

                            } else {

                            ?>

                                <span class="status-unpaid">

                                    Unpaid

                                </span>

                            <?php

                            }

                            ?>


                        </td>


                        <td class="fine-action-cell">


                            <?php

                            if (
                                strtolower(
                                    $row['payment_status']
                                ) !== 'paid'
                            ) {

                            ?>


                                <a
                                    href="mark_fine_paid.php?id=<?php
                                        echo $row['fine_id'];
                                    ?>"
                                    class="mark-paid-button"
                                    onclick="
                                        return confirm(
                                            'Mark this fine as paid?'
                                        );
                                    "
                                >

                                    <i class="icon-ok"></i>

                                    Mark Paid

                                </a>


                            <?php

                            } else {

                            ?>


                                <span class="fine-settled">

                                    Settled

                                </span>


                            <?php

                            }

                            ?>


                        </td>


                    </tr>


                <?php

                }

                ?>


                </tbody>


            </table>


        </div>


    </section>


</div>


<?php

include('footer.php');

?>