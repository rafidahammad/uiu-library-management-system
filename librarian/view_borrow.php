<?php

include('header.php');
include('session.php');
include('navbar_borrow.php');

?>

<style>

/* =========================================================
   UIU LIBRARY - BORROWED & RETURNED BOOKS
   MODERN • MINIMAL • PROFESSIONAL
   100% DESKTOP ZOOM
   LEFT SIDEBAR COMPATIBLE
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
   PAGE WRAPPER
========================================================= */

.borrow-page {

    width: calc(100% - 32px);

    max-width: 1450px;

    margin: 22px auto 45px;

}


/* =========================================================
   HEADER
========================================================= */

.borrow-header {

    position: relative;

    overflow: hidden;

    width: 100%;

    margin-bottom: 15px;

    padding: 21px 24px;

    background:
        linear-gradient(
            135deg,
            #101828 0%,
            #172033 66%,
            #1e293b 100%
        );

    border-radius: 14px;

    box-shadow:
        0 8px 25px
        rgba(15,23,42,.09);

}


.borrow-header::before {

    content: "";

    position: absolute;

    left: 0;

    top: 0;

    bottom: 0;

    width: 5px;

    background: #f97316;

}


.borrow-header::after {

    content: "";

    position: absolute;

    width: 190px;

    height: 190px;

    right: -75px;

    top: -82px;

    border-radius: 50%;

    background:
        rgba(249,115,22,.10);

    pointer-events: none;

}


.borrow-header-content {

    position: relative;

    z-index: 2;

}


.borrow-title {

    margin: 0 0 5px;

    color: #ffffff;

    font-size: 24px;

    font-weight: 750;

    line-height: 1.3;

    letter-spacing: -.35px;

}


.borrow-title i {

    margin-right: 8px;

    color: #f97316;

}


.borrow-subtitle {

    margin: 0;

    color: #cbd5e1;

    font-size: 11px;

    line-height: 1.6;

}


/* =========================================================
   TABLE CARD
========================================================= */

.borrow-table-card {

    width: 100%;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 13px;

    box-shadow:
        0 7px 22px
        rgba(15,23,42,.05);

    overflow: hidden;

}


/* =========================================================
   TABLE HEADING
========================================================= */

.borrow-table-heading {

    display: flex;

    align-items: center;

    gap: 8px;

    padding: 12px 15px;

    color: #182230;

    background: #f8fafc;

    border-bottom: 1px solid #e2e8f0;

    font-size: 12px;

    font-weight: 700;

}


.borrow-table-heading i {

    color: #f97316;

    font-size: 14px;

}


/* =========================================================
   TABLE WRAPPER
========================================================= */

.borrow-table-wrapper {

    width: 100%;

    overflow-x: auto !important;

    overflow-y: hidden;

}


/* =========================================================
   TABLE
========================================================= */

.borrow-table {

    width: 100% !important;

    min-width: 900px;

    margin: 0 !important;

    border: none !important;

    border-collapse: collapse !important;

    table-layout: fixed !important;

    background: #ffffff;

}


/* =========================================================
   TABLE HEADER
========================================================= */

.borrow-table thead th {

    height: 44px;

    padding: 0 8px !important;

    color: #ffffff !important;

    background: #101828 !important;

    border: none !important;

    border-right: 1px solid #263449 !important;

    font-size: 9px !important;

    font-weight: 700 !important;

    line-height: 1.2;

    text-align: center;

    vertical-align: middle;

    white-space: normal !important;

    word-break: break-word;

}


.borrow-table thead th:first-child {

    text-align: left;

    padding-left: 12px !important;

}


.borrow-table thead th:last-child {

    border-right: none !important;

}


/* =========================================================
   TABLE BODY
========================================================= */

.borrow-table tbody td {

    min-height: 62px;

    padding: 11px 8px !important;

    color: #475569;

    background: #ffffff;

    border-top: 1px solid #e5e7eb !important;

    border-right: 1px solid #e5e7eb !important;

    font-size: 9px !important;

    line-height: 1.45;

    text-align: center;

    vertical-align: middle;

    white-space: normal !important;

    word-break: break-word;

    overflow-wrap: anywhere;

}


.borrow-table tbody td:first-child {

    text-align: left;

    padding-left: 12px !important;

}


.borrow-table tbody td:last-child {

    border-right: none !important;

}


.borrow-table tbody tr {

    transition:
        background .16s ease;

}


.borrow-table tbody tr:hover td {

    background: #fffaf5 !important;

}


/* =========================================================
   BOOK TITLE
========================================================= */

.borrow-book-title {

    color: #ea580c;

    font-size: 10px;

    font-weight: 700;

    line-height: 1.4;

}


/* =========================================================
   MEMBER
========================================================= */

.borrow-member-name {

    color: #334155;

    font-size: 9px;

    font-weight: 700;

}


.borrow-year {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-width: 25px;

    min-height: 22px;

    padding: 0 6px;

    color: #475569;

    background: #f1f5f9;

    border: 1px solid #e2e8f0;

    border-radius: 12px;

    font-size: 8px;

    font-weight: 700;

}


/* =========================================================
   DATE
========================================================= */

.borrow-date {

    color: #64748b;

    font-size: 8px;

    line-height: 1.5;

}


/* =========================================================
   STATUS
========================================================= */

.borrow-status {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 4px;

    min-height: 23px;

    padding: 4px 8px;

    border-radius: 14px;

    font-size: 8px;

    font-weight: 700;

    line-height: 1.2;

    white-space: nowrap;

}


.status-returned {

    color: #166534;

    background: #dcfce7;

    border: 1px solid #bbf7d0;

}


.status-borrowed {

    color: #9a3412;

    background: #fff7ed;

    border: 1px solid #fed7aa;

}


/* =========================================================
   EMPTY STATE
========================================================= */

.borrow-empty {

    padding: 55px 20px;

    text-align: center;

}


.borrow-empty-icon {

    width: 55px;

    height: 55px;

    display: flex;

    align-items: center;

    justify-content: center;

    margin: 0 auto 12px;

    color: #f97316;

    background: #fff4e8;

    border-radius: 12px;

    font-size: 22px;

}


.borrow-empty h3 {

    margin: 0 0 5px;

    color: #182230;

    font-size: 17px;

    font-weight: 700;

}


.borrow-empty p {

    margin: 0;

    color: #7a8699;

    font-size: 10px;

    line-height: 1.6;

}


/* =========================================================
   COLUMN WIDTHS
========================================================= */

.borrow-table th:nth-child(1),
.borrow-table td:nth-child(1) {

    width: 24%;

}


.borrow-table th:nth-child(2),
.borrow-table td:nth-child(2) {

    width: 18%;

}


.borrow-table th:nth-child(3),
.borrow-table td:nth-child(3) {

    width: 10%;

}


.borrow-table th:nth-child(4),
.borrow-table td:nth-child(4) {

    width: 12%;

}


.borrow-table th:nth-child(5),
.borrow-table td:nth-child(5) {

    width: 12%;

}


.borrow-table th:nth-child(6),
.borrow-table td:nth-child(6) {

    width: 12%;

}


.borrow-table th:nth-child(7),
.borrow-table td:nth-child(7) {

    width: 12%;

}


/* =========================================================
   1100px
========================================================= */

@media (max-width: 1100px) {

    body {

        margin-left: 220px !important;

        width: calc(100% - 220px) !important;

        max-width: calc(100% - 220px) !important;

    }


    .borrow-page {

        width: calc(100% - 28px);

    }


    .borrow-title {

        font-size: 22px;

    }


    .borrow-table thead th {

        font-size: 8px !important;

    }


    .borrow-table tbody td {

        font-size: 8px !important;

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


    .borrow-page {

        width: 92%;

        margin: 18px auto 40px;

    }


    .borrow-header {

        padding: 20px 18px;

        border-radius: 12px;

    }


    .borrow-title {

        font-size: 20px;

    }


    .borrow-subtitle {

        font-size: 10px;

    }


    .borrow-table {

        min-width: 900px !important;

    }


    .borrow-table-wrapper {

        overflow-x: auto !important;

    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .borrow-page {

        width: 94%;

    }


    .borrow-title {

        font-size: 18px;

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

        max-width: none !important;

        padding: 0 !important;

        background: #ffffff !important;

    }


    .borrow-page {

        width: 100% !important;

        max-width: none !important;

        margin: 0 !important;

    }


    .borrow-header,
    .borrow-table-card {

        box-shadow: none !important;

    }


    .borrow-table {

        min-width: 0 !important;

    }

}

</style>


<!-- =========================================================
     BORROWED & RETURNED BOOKS
========================================================= -->

<div class="borrow-page">


    <!-- =====================================================
         PAGE HEADER
    ====================================================== -->

    <section class="borrow-header">


        <div class="borrow-header-content">


            <h1 class="borrow-title">

                <i class="icon-refresh"></i>

                Borrowed & Returned Books

            </h1>


            <p class="borrow-subtitle">

                Monitor library borrowing activity, due dates,
                returned books and current borrow status.

            </p>


        </div>


    </section>



    <!-- =====================================================
         TABLE
    ====================================================== -->

    <section class="borrow-table-card">


        <div class="borrow-table-heading">

            <i class="icon-list-alt"></i>

            Borrowing Transaction Records

        </div>


        <div class="borrow-table-wrapper">


            <table
                cellpadding="0"
                cellspacing="0"
                border="0"
                class="borrow-table"
                id="example"
            >


                <thead>


                    <tr>


                        <th>
                            Book Title
                        </th>


                        <th>
                            Member / Student
                        </th>


                        <th>
                            Year Level
                        </th>


                        <th>
                            Date Borrow
                        </th>


                        <th>
                            Due Date
                        </th>


                        <th>
                            Date Returned
                        </th>


                        <th>
                            Borrow Status
                        </th>


                    </tr>


                </thead>


                <tbody>


                <?php


                $user_query = mysqli_query(
                    $conn,
                    "SELECT *
                     FROM borrow

                     LEFT JOIN member
                        ON borrow.member_id =
                           member.member_id

                     LEFT JOIN borrowdetails
                        ON borrow.borrow_id =
                           borrowdetails.borrow_id

                     LEFT JOIN book
                        ON borrowdetails.book_id =
                           book.book_id

                     ORDER BY
                        borrow.borrow_id DESC"
                )
                or die(
                    mysqli_error($conn)
                );


                if (
                    mysqli_num_rows($user_query) > 0
                ) {


                    while (
                        $row =
                        mysqli_fetch_array(
                            $user_query
                        )
                    ) {


                        $id =
                            $row['borrow_id'];


                        $borrow_status =
                            strtolower(
                                trim(
                                    $row['borrow_status']
                                    ?? ''
                                )
                            );


                        $is_returned =
                            (
                                $borrow_status ===
                                'returned'
                            );

                ?>


                    <tr
                        class="del<?php
                            echo $id;
                        ?>"
                    >


                        <!-- BOOK -->

                        <td>

                            <div
                                class="
                                    borrow-book-title
                                "
                            >

                                <?php

                                echo htmlspecialchars(
                                    $row['book_title']
                                    ?? 'Unknown Book'
                                );

                                ?>

                            </div>

                        </td>


                        <!-- MEMBER -->

                        <td>

                            <div
                                class="
                                    borrow-member-name
                                "
                            >

                                <?php

                                echo htmlspecialchars(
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
                                    )
                                );

                                ?>

                            </div>

                        </td>


                        <!-- YEAR -->

                        <td>

                            <span
                                class="
                                    borrow-year
                                "
                            >

                                <?php

                                echo htmlspecialchars(
                                    $row['year_level']
                                    ?? '-'
                                );

                                ?>

                            </span>

                        </td>


                        <!-- DATE BORROW -->

                        <td>

                            <div
                                class="
                                    borrow-date
                                "
                            >

                                <?php

                                echo htmlspecialchars(
                                    $row['date_borrow']
                                    ?? ''
                                );

                                ?>

                            </div>

                        </td>


                        <!-- DUE DATE -->

                        <td>

                            <div
                                class="
                                    borrow-date
                                "
                            >

                                <?php

                                echo htmlspecialchars(
                                    $row['due_date']
                                    ?? ''
                                );

                                ?>

                            </div>

                        </td>


                        <!-- RETURNED -->

                        <td>

                            <div
                                class="
                                    borrow-date
                                "
                            >

                                <?php

                                if (
                                    !empty(
                                        $row['date_return']
                                    )
                                ) {

                                    echo htmlspecialchars(
                                        $row['date_return']
                                    );

                                }

                                else {

                                    echo '-';

                                }

                                ?>

                            </div>

                        </td>


                        <!-- STATUS -->

                        <td>


                            <?php

                            if ($is_returned) {

                            ?>


                                <span
                                    class="
                                        borrow-status
                                        status-returned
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
                                        borrow-status
                                        status-borrowed
                                    "
                                >

                                    <i class="icon-book"></i>

                                    Borrowed

                                </span>


                            <?php

                            }


                            ?>

                        </td>


                    </tr>


                <?php

                    }


                }

                else {

                ?>


                    <tr>


                        <td
                            colspan="7"
                        >


                            <div
                                class="
                                    borrow-empty
                                "
                            >


                                <div
                                    class="
                                        borrow-empty-icon
                                    "
                                >

                                    <i class="icon-refresh"></i>

                                </div>


                                <h3>

                                    No Transaction Records

                                </h3>


                                <p>

                                    There are currently no
                                    borrowing or return records
                                    available.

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


</div>


<script>

/* =========================================================
   BOOK SELECTION LIMIT
========================================================= */

$(document).ready(function () {

    $(".uniform_on").change(function () {

        var max = 3;

        if (
            $(".uniform_on:checked").length >= max
        ) {

            $(".uniform_on")
                .attr(
                    "disabled",
                    "disabled"
                );

            alert(
                "3 Books are allowed per borrow"
            );

            $(".uniform_on:checked")
                .removeAttr(
                    "disabled"
                );

        }
        else {

            $(".uniform_on")
                .removeAttr(
                    "disabled"
                );

        }

    });

});

</script>


<?php

include('footer.php');

?>