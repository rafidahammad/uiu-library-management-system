<?php

include('header.php');
include('session.php');
include('navbar_book_requests.php');

?>

<style>

/* =========================================================
   UIU LIBRARY - BOOK REQUEST MANAGEMENT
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

.request-management-page {

    width: calc(100% - 40px);

    max-width: 1500px;

    margin: 25px auto 50px;

}


/* =========================================================
   HEADER
========================================================= */

.request-page-header {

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


.request-page-header::before {

    content: "";

    position: absolute;

    top: 0;

    left: 0;

    bottom: 0;

    width: 6px;

    background: #f97316;

}


.request-page-header::after {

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


.request-header-content {

    position: relative;

    z-index: 2;

}


.request-page-title {

    margin: 0 0 6px;

    color: #182230;

    font-size: 27px;

    font-weight: 750;

    line-height: 1.25;

    letter-spacing: -0.5px;

}


.request-page-title i {

    color: #f97316;

    margin-right: 8px;

}


.request-page-subtitle {

    margin: 0;

    color: #667085;

    font-size: 13px;

    line-height: 1.6;

}


/* =========================================================
   STATUS FILTERS
========================================================= */

.request-filters {

    width: 100%;

    display: grid;

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    gap: 6px;

    margin-bottom: 17px;

    padding: 8px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 12px;

    box-shadow:
        0 5px 18px
        rgba(15, 23, 42, 0.045);

}


.request-filter {

    min-height: 40px;

    display: flex;

    align-items: center;

    justify-content: center;

    color: #475569 !important;

    background: transparent !important;

    border-radius: 8px;

    font-size: 11px;

    font-weight: 650;

    text-decoration: none !important;

    transition:
        color .18s ease,
        background .18s ease;

}


.request-filter:hover {

    color: #ea580c !important;

    background: #fff7ed !important;

    text-decoration: none !important;

}


.request-filter.active {

    color: #ffffff !important;

    background: #f97316 !important;

    box-shadow:
        0 4px 10px
        rgba(249, 115, 22, .18);

}


/* =========================================================
   ACTION BAR
========================================================= */

.request-action-bar {

    width: 100%;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    margin-bottom: 16px;

    padding: 14px 17px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 11px;

    box-shadow:
        0 5px 18px
        rgba(15, 23, 42, 0.045);

}


.request-action-text {

    min-width: 0;

    color: #667085;

    font-size: 12px;

    line-height: 1.5;

}


.request-action-text strong {

    color: #182230;

}


.request-dashboard-button {

    flex: 0 0 auto;

    min-height: 37px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    padding: 0 14px;

    color: #ffffff !important;

    background: #475569 !important;

    border: none !important;

    border-radius: 8px !important;

    font-size: 11px;

    font-weight: 700;

    line-height: 37px;

    text-decoration: none !important;

    text-shadow: none !important;

    box-shadow: none !important;

}


.request-dashboard-button:hover {

    color: #ffffff !important;

    background: #334155 !important;

}


/* =========================================================
   TABLE CARD
========================================================= */

.request-table-card {

    width: 100%;

    max-width: 100%;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 14px;

    box-shadow:
        0 7px 22px
        rgba(15, 23, 42, 0.05);

    overflow: hidden;

}


/* =========================================================
   TABLE HEADING
========================================================= */

.request-table-heading {

    display: flex;

    align-items: center;

    gap: 9px;

    padding: 13px 16px;

    color: #182230;

    background: #f8fafc;

    border-bottom: 1px solid #e2e8f0;

    font-size: 13px;

    font-weight: 700;

}


.request-table-heading i {

    color: #f97316;

    font-size: 15px;

}


/* =========================================================
   TABLE WRAPPER
========================================================= */

.request-table-wrapper {

    width: 100%;

    max-width: 100%;

    overflow-x: auto !important;

    overflow-y: hidden;

}


/* =========================================================
   TABLE
========================================================= */

.request-table {

    width: 100% !important;

    max-width: 100% !important;

    min-width: 0 !important;

    margin: 0 !important;

    table-layout: fixed !important;

    border-collapse: collapse !important;

    background: #ffffff;

}


/* =========================================================
   HEADER
========================================================= */

.request-table thead th {

    height: 48px;

    padding: 0 7px !important;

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


.request-table thead th:last-child {

    border-right: none !important;

}


/* =========================================================
   BODY
========================================================= */

.request-table tbody td {

    min-height: 58px;

    padding: 10px 7px !important;

    color: #334155;

    background: #ffffff;

    border-top: 1px solid #e5e7eb !important;

    border-right: 1px solid #e5e7eb !important;

    font-size: 9px !important;

    line-height: 1.4;

    text-align: center;

    vertical-align: middle;

    white-space: normal !important;

    word-break: break-word;

    overflow-wrap: anywhere;

}


.request-table tbody td:last-child {

    border-right: none !important;

}


.request-table tbody tr:hover td {

    background: #fffaf5 !important;

}


/* =========================================================
   REQUEST ID
========================================================= */

.request-id {

    color: #64748b;

    font-size: 10px;

    font-weight: 700;

}


/* =========================================================
   MEMBER
========================================================= */

.request-member {

    color: #2563eb;

    font-size: 10px;

    font-weight: 700;

}


/* =========================================================
   BOOK
========================================================= */

.request-book-title {

    color: #ea580c;

    font-size: 10px;

    font-weight: 700;

    line-height: 1.35;

}


/* =========================================================
   NORMAL DATA
========================================================= */

.request-data {

    color: #475569;

    font-size: 9px;

}


/* =========================================================
   REASON
========================================================= */

.request-reason {

    color: #475569;

    font-size: 9px;

    line-height: 1.35;

}


/* =========================================================
   DATE
========================================================= */

.request-date {

    color: #64748b;

    font-size: 9px;

    white-space: normal;

}


/* =========================================================
   STATUS LABEL
========================================================= */

.request-status {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    max-width: 100%;

    min-height: 24px;

    padding: 4px 7px;

    border-radius: 20px;

    font-size: 8px;

    font-weight: 700;

    line-height: 1.1;

    text-align: center;

    white-space: normal;

}


.status-pending {

    color: #92400e;

    background: #fef3c7;

    border: 1px solid #fde68a;

}


.status-approved {

    color: #166534;

    background: #dcfce7;

    border: 1px solid #bbf7d0;

}


.status-rejected {

    color: #991b1b;

    background: #fee2e2;

    border: 1px solid #fecaca;

}


/* =========================================================
   ACTION COLUMN
========================================================= */

.request-action-cell {

    width: 100%;

    text-align: center !important;

}


/* =========================================================
   APPROVE / REJECT
========================================================= */

.request-action-button {

    min-height: 29px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 3px;

    margin: 2px 1px;

    padding: 0 7px;

    border: none !important;

    border-radius: 6px !important;

    font-size: 8px !important;

    font-weight: 700;

    line-height: 29px;

    text-decoration: none !important;

    text-shadow: none !important;

    box-shadow: none !important;

    white-space: nowrap;

}


.request-approve {

    color: #ffffff !important;

    background: #059669 !important;

}


.request-approve:hover {

    color: #ffffff !important;

    background: #047857 !important;

}


.request-reject {

    color: #ffffff !important;

    background: #dc2626 !important;

}


.request-reject:hover {

    color: #ffffff !important;

    background: #b91c1c !important;

}


.request-completed {

    color: #94a3b8 !important;

    font-size: 9px;

    font-weight: 600;

}


/* =========================================================
   COLUMN WIDTHS
   TOTAL = 100%
========================================================= */

.request-table th:nth-child(1),
.request-table td:nth-child(1) {
    width: 6%;
}


.request-table th:nth-child(2),
.request-table td:nth-child(2) {
    width: 11%;
}


.request-table th:nth-child(3),
.request-table td:nth-child(3) {
    width: 14%;
}


.request-table th:nth-child(4),
.request-table td:nth-child(4) {
    width: 11%;
}


.request-table th:nth-child(5),
.request-table td:nth-child(5) {
    width: 10%;
}


.request-table th:nth-child(6),
.request-table td:nth-child(6) {
    width: 10%;
}


.request-table th:nth-child(7),
.request-table td:nth-child(7) {
    width: 12%;
}


.request-table th:nth-child(8),
.request-table td:nth-child(8) {
    width: 10%;
}


.request-table th:nth-child(9),
.request-table td:nth-child(9) {
    width: 6%;
}


.request-table th:nth-child(10),
.request-table td:nth-child(10) {
    width: 10%;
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


    .request-management-page {

        width: calc(100% - 28px);

    }


    .request-page-title {

        font-size: 23px;

    }


    .request-table thead th {

        font-size: 8px !important;

    }


    .request-table tbody td {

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


    .request-management-page {

        width: 92%;

        margin: 18px auto 45px;

    }


    .request-page-header {

        padding: 21px 18px;

    }


    .request-page-title {

        font-size: 21px;

    }


    .request-page-subtitle {

        font-size: 12px;

    }


    .request-filters {

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

    }


    .request-action-bar {

        display: block;

        padding: 13px;

    }


    .request-action-text {

        margin-bottom: 11px;

    }


    .request-dashboard-button {

        width: 100%;

    }


    .request-table {

        min-width: 1050px !important;

    }


    .request-table-wrapper {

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
    .request-filters,
    .request-action-bar {

        display: none !important;

    }


    body {

        margin-left: 0 !important;

        width: 100% !important;

        max-width: 100% !important;

        padding: 0 !important;

        background: #ffffff !important;

    }


    .request-management-page {

        width: 100% !important;

        max-width: none !important;

        margin: 0 !important;

    }


    .request-table {

        min-width: 0 !important;

    }

}

</style>


<!-- =========================================================
     BOOK REQUEST MANAGEMENT
========================================================= -->

<div class="request-management-page">


    <!-- =====================================================
         PAGE HEADER
    ====================================================== -->

    <section class="request-page-header">


        <div class="request-header-content">


            <h1 class="request-page-title">

                <i class="icon-list-alt"></i>

                Book Request Management

            </h1>


            <p class="request-page-subtitle">

                Review, approve and reject student
                requests for library books.

            </p>


        </div>


    </section>



    <!-- =====================================================
         STATUS FILTERS
    ====================================================== -->

    <nav class="request-filters">


        <a
            href="book_requests.php"
            class="
                request-filter
                <?php
                echo (
                    empty($_GET['status'])
                )
                    ? 'active'
                    : '';
                ?>
            "
        >

            All Requests

        </a>


        <a
            href="book_requests.php?status=Pending"
            class="
                request-filter
                <?php
                echo (
                    isset($_GET['status']) &&
                    $_GET['status'] == 'Pending'
                )
                    ? 'active'
                    : '';
                ?>
            "
        >

            Pending

        </a>


        <a
            href="book_requests.php?status=Approved"
            class="
                request-filter
                <?php
                echo (
                    isset($_GET['status']) &&
                    $_GET['status'] == 'Approved'
                )
                    ? 'active'
                    : '';
                ?>
            "
        >

            Approved

        </a>


        <a
            href="book_requests.php?status=Rejected"
            class="
                request-filter
                <?php
                echo (
                    isset($_GET['status']) &&
                    $_GET['status'] == 'Rejected'
                )
                    ? 'active'
                    : '';
                ?>
            "
        >

            Rejected

        </a>


    </nav>



    <!-- =====================================================
         ACTION BAR
    ====================================================== -->

    <section class="request-action-bar">


        <div class="request-action-text">

            <strong>
                Requisition Requests
            </strong>

            &nbsp;•&nbsp;

            Review the latest student book requests.

        </div>


        <a
            href="dashboard.php"
            class="request-dashboard-button"
        >

            <i class="icon-arrow-left"></i>

            Dashboard

        </a>


    </section>



    <!-- =====================================================
         TABLE
    ====================================================== -->

    <section class="request-table-card">


        <div class="request-table-heading">

            <i class="icon-list-alt"></i>

            Book Requests

        </div>


        <div class="request-table-wrapper">


            <table
                cellpadding="0"
                cellspacing="0"
                border="0"
                class="request-table"
                id="example"
            >


                <thead>


                    <tr>


                        <th>
                            Request ID
                        </th>


                        <th>
                            Member Name
                        </th>


                        <th>
                            Book Title
                        </th>


                        <th>
                            Author
                        </th>


                        <th>
                            ISBN
                        </th>


                        <th>
                            Publisher
                        </th>


                        <th>
                            Reason
                        </th>


                        <th>
                            Request Date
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


                /* =================================================
                   GET REQUEST STATUS
                ================================================= */

                $status = isset(
                    $_GET['status']
                )
                    ? $_GET['status']
                    : '';


                /* =================================================
                   REQUEST QUERY
                ================================================= */

                $sql = "

                    SELECT
                        book_requisition.*,

                        member.firstname,

                        member.lastname

                    FROM book_requisition

                    LEFT JOIN member

                    ON book_requisition.member_id =
                       member.member_id

                ";


                /* =================================================
                   STATUS FILTER
                ================================================= */

                if (
                    $status == 'Pending' ||
                    $status == 'Approved' ||
                    $status == 'Rejected'
                ) {

                    $status =
                        mysqli_real_escape_string(
                            $conn,
                            $status
                        );


                    $sql .= "

                        WHERE book_requisition.status =
                        '$status'

                    ";

                }


                /* =================================================
                   LATEST FIRST
                ================================================= */

                $sql .= "

                    ORDER BY
                    book_requisition.request_date DESC

                ";


                $request_query =
                    mysqli_query(
                        $conn,
                        $sql
                    )
                    or die(
                        mysqli_error($conn)
                    );


                while (

                    $row =
                    mysqli_fetch_array(
                        $request_query
                    )

                ) {


                    $request_id =
                        $row['requisition_id'];

                ?>


                    <tr>


                        <!-- REQUEST ID -->

                        <td>

                            <span class="request-id">

                                <?php

                                echo $request_id;

                                ?>

                            </span>

                        </td>


                        <!-- MEMBER -->

                        <td>


                            <span class="request-member">


                                <?php


                                if (
                                    !empty(
                                        $row['firstname']
                                    )
                                ) {


                                    echo htmlspecialchars(

                                        $row['firstname']
                                        . " "
                                        . $row['lastname']

                                    );


                                } else {


                                    echo
                                        "Member Not Found";


                                }


                                ?>


                            </span>


                        </td>


                        <!-- BOOK -->

                        <td>


                            <span class="request-book-title">


                                <?php

                                echo htmlspecialchars(
                                    $row['book_title']
                                );

                                ?>


                            </span>


                        </td>


                        <!-- AUTHOR -->

                        <td class="request-data">

                            <?php

                            echo htmlspecialchars(
                                $row['author']
                            );

                            ?>

                        </td>


                        <!-- ISBN -->

                        <td class="request-data">

                            <?php

                            echo htmlspecialchars(
                                $row['isbn']
                            );

                            ?>

                        </td>


                        <!-- PUBLISHER -->

                        <td class="request-data">

                            <?php

                            echo htmlspecialchars(
                                $row['publisher_name']
                            );

                            ?>

                        </td>


                        <!-- REASON -->

                        <td class="request-reason">

                            <?php

                            echo htmlspecialchars(
                                $row['reason']
                            );

                            ?>

                        </td>


                        <!-- REQUEST DATE -->

                        <td class="request-date">

                            <?php

                            echo $row['request_date'];

                            ?>

                        </td>


                        <!-- STATUS -->

                        <td>


                            <?php


                            if (
                                $row['status'] ==
                                'Pending'
                            ) {

                            ?>

                                <span
                                    class="
                                        request-status
                                        status-pending
                                    "
                                >

                                    Pending

                                </span>


                            <?php

                            }


                            elseif (
                                $row['status'] ==
                                'Approved'
                            ) {

                            ?>

                                <span
                                    class="
                                        request-status
                                        status-approved
                                    "
                                >

                                    Approved

                                </span>


                            <?php

                            }


                            elseif (
                                $row['status'] ==
                                'Rejected'
                            ) {

                            ?>

                                <span
                                    class="
                                        request-status
                                        status-rejected
                                    "
                                >

                                    Rejected

                                </span>


                            <?php

                            }


                            ?>


                        </td>


                        <!-- ACTION -->

                        <td class="request-action-cell">


                            <?php


                            if (
                                $row['status'] ==
                                'Pending'
                            ) {


                            ?>


                                <!-- APPROVE -->

                                <a
                                    href="
                                        update_book_request.php
                                        ?id=<?php
                                            echo $request_id;
                                        ?>
                                        &status=Approved
                                    "
                                    class="
                                        request-action-button
                                        request-approve
                                    "
                                    onclick="
                                        return confirm(
                                            'Approve this book request?'
                                        );
                                    "
                                >

                                    <i class="icon-ok"></i>

                                    Approve

                                </a>


                                <!-- REJECT -->

                                <a
                                    href="
                                        update_book_request.php
                                        ?id=<?php
                                            echo $request_id;
                                        ?>
                                        &status=Rejected
                                    "
                                    class="
                                        request-action-button
                                        request-reject
                                    "
                                    onclick="
                                        return confirm(
                                            'Reject this book request?'
                                        );
                                    "
                                >

                                    <i class="icon-remove"></i>

                                    Reject

                                </a>


                            <?php


                            } else {


                            ?>


                                <span
                                    class="request-completed"
                                >

                                    Completed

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