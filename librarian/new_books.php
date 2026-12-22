<?php

include('header.php');
include('session.php');
include('navbar_books.php');

?>

<style>

/* =========================================================
   UIU LIBRARY - NEW BOOKS
   LEFT SIDEBAR COMPATIBLE
   ========================================================= */

* {
    box-sizing: border-box;
}


html,
body {
    margin: 0;
    padding: 0;
}


body {

    margin-left: 240px !important;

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

    overflow-x: hidden;
}


/* =========================================================
   MAIN PAGE
========================================================= */

.book-status-page {

    width: calc(100% - 40px);

    max-width: 1450px;

    margin: 25px auto 50px;
}


/* =========================================================
   HEADER CARD
========================================================= */

.book-page-header {

    position: relative;

    overflow: hidden;

    margin-bottom: 17px;

    padding: 23px 28px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 16px;

    box-shadow:
        0 7px 24px
        rgba(15, 23, 42, 0.055);
}


.book-page-header::before {

    content: "";

    position: absolute;

    top: 0;
    left: 0;
    bottom: 0;

    width: 6px;

    background: #f97316;
}


.book-page-header::after {

    content: "";

    position: absolute;

    width: 170px;

    height: 170px;

    right: -65px;

    top: -80px;

    border-radius: 50%;

    background: #fff5eb;

    pointer-events: none;
}


/* =========================================================
   HEADER CONTENT
========================================================= */

.book-header-content {

    position: relative;

    z-index: 2;
}


.book-page-title {

    margin: 0 0 6px;

    color: #182230;

    font-size: 27px;

    font-weight: 750;

    line-height: 1.25;

    letter-spacing: -0.5px;
}


.book-page-title i {

    color: #f97316;

    margin-right: 8px;
}


.book-page-subtitle {

    margin: 0;

    color: #667085;

    font-size: 13px;

    line-height: 1.6;
}


/* =========================================================
   STATUS NAVIGATION
========================================================= */

.book-status-navigation {

    display: grid;

    grid-template-columns:
        repeat(6, minmax(0, 1fr));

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


.book-status-navigation a {

    min-height: 40px;

    display: flex;

    align-items: center;

    justify-content: center;

    padding: 0 9px;

    color: #475569 !important;

    background: transparent !important;

    border-radius: 8px;

    font-size: 12px;

    font-weight: 650;

    line-height: 1.2;

    text-align: center;

    text-decoration: none !important;

    transition:
        color .18s ease,
        background .18s ease;
}


.book-status-navigation a:hover {

    color: #ea580c !important;

    background: #fff7ed !important;

    text-decoration: none !important;
}


.book-status-navigation a.active {

    color: #ffffff !important;

    background: #f97316 !important;

    box-shadow:
        0 4px 10px
        rgba(249, 115, 22, .18);
}


/* =========================================================
   CONTENT HEADING
========================================================= */

.book-list-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    margin-bottom: 16px;

    padding: 15px 18px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 11px;

    box-shadow:
        0 5px 18px
        rgba(15, 23, 42, 0.045);
}


.book-list-title {

    margin: 0;

    color: #182230;

    font-size: 18px;

    font-weight: 700;
}


.book-list-description {

    margin: 4px 0 0;

    color: #667085;

    font-size: 12px;

    line-height: 1.5;
}


/* =========================================================
   PRINT BUTTON
========================================================= */

.print-button {

    flex: 0 0 auto;

    min-height: 36px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    padding: 0 14px;

    color: #ffffff !important;

    background: #475569 !important;

    border: none !important;

    border-radius: 8px !important;

    font-size: 12px;

    font-weight: 700;

    line-height: 36px;

    text-decoration: none !important;

    text-shadow: none !important;

    transition:
        background .2s ease,
        transform .2s ease;
}


.print-button:hover {

    color: #ffffff !important;

    background: #334155 !important;

    transform: translateY(-1px);
}


/* =========================================================
   TABLE CARD
========================================================= */

.books-table-card {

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
   TABLE WRAPPER
========================================================= */

.books-table-wrapper {

    width: 100%;

    overflow-x: auto;

    overflow-y: hidden;
}


/* =========================================================
   TABLE
========================================================= */

.new-books-table {

    width: 100% !important;

    min-width: 1000px;

    margin: 0 !important;

    border: none !important;

    border-collapse: separate;

    border-spacing: 0;

    background: #ffffff;
}


/* =========================================================
   TABLE HEADER
========================================================= */

.new-books-table thead th {

    height: 48px;

    padding: 0 11px !important;

    color: #ffffff !important;

    background: #101828 !important;

    border: none !important;

    border-right: 1px solid #263449 !important;

    font-size: 11px;

    font-weight: 700;

    line-height: 1.3;

    text-align: center;

    vertical-align: middle;

    white-space: nowrap;
}


.new-books-table thead th:last-child {

    border-right: none !important;
}


/* =========================================================
   TABLE BODY
========================================================= */

.new-books-table tbody td {

    min-height: 58px;

    padding: 11px 10px !important;

    color: #334155;

    background: #ffffff;

    border-top: 1px solid #e5e7eb !important;

    border-right: 1px solid #e5e7eb !important;

    font-size: 12px;

    line-height: 1.45;

    vertical-align: middle;
}


.new-books-table tbody td:last-child {

    border-right: none !important;
}


.new-books-table tbody tr:hover td {

    background: #fffaf5 !important;
}


/* =========================================================
   TITLE
========================================================= */

.new-book-title {

    color: #ea580c;

    font-weight: 700;

    font-size: 13px;

    line-height: 1.4;
}


/* =========================================================
   NORMAL TEXT
========================================================= */

.new-book-text {

    color: #475569;

    font-size: 12px;
}


/* =========================================================
   AVAILABLE
========================================================= */

.new-book-available {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-height: 25px;

    padding: 0 8px;

    color: #166534;

    background: #dcfce7;

    border: 1px solid #bbf7d0;

    border-radius: 20px;

    font-size: 10px;

    font-weight: 700;

    white-space: nowrap;
}


/* =========================================================
   NOT AVAILABLE
========================================================= */

.new-book-unavailable {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-height: 25px;

    padding: 0 8px;

    color: #991b1b;

    background: #fee2e2;

    border: 1px solid #fecaca;

    border-radius: 20px;

    font-size: 10px;

    font-weight: 700;

    white-space: nowrap;
}


/* =========================================================
   NEW ARRIVAL STATUS
========================================================= */

.new-arrival-label {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-height: 25px;

    padding: 0 9px;

    color: #166534;

    background: #dcfce7;

    border: 1px solid #bbf7d0;

    border-radius: 20px;

    font-size: 10px;

    font-weight: 700;

    white-space: nowrap;
}


/* =========================================================
   COLUMN WIDTHS
========================================================= */

.new-books-table th:nth-child(1),
.new-books-table td:nth-child(1) {
    width: 75px;
}


.new-books-table th:nth-child(2),
.new-books-table td:nth-child(2) {
    width: 220px;
}


.new-books-table th:nth-child(3),
.new-books-table td:nth-child(3) {
    width: 120px;
}


.new-books-table th:nth-child(4),
.new-books-table td:nth-child(4) {
    width: 160px;
}


.new-books-table th:nth-child(5),
.new-books-table td:nth-child(5) {
    width: 135px;
}


.new-books-table th:nth-child(6),
.new-books-table td:nth-child(6) {
    width: 150px;
}


.new-books-table th:nth-child(7),
.new-books-table td:nth-child(7) {
    width: 135px;
}


.new-books-table th:nth-child(8),
.new-books-table td:nth-child(8) {
    width: 115px;
}


.new-books-table th:nth-child(9),
.new-books-table td:nth-child(9) {
    width: 120px;
}


/* =========================================================
   PRINT
========================================================= */

@media print {

    .uiu-sidebar,
    .uiu-sidebar-toggle,
    .uiu-sidebar-overlay,
    .book-status-navigation,
    .print-button {

        display: none !important;
    }


    body {

        margin-left: 0 !important;

        padding: 0 !important;

        background: #ffffff !important;
    }


    .book-status-page {

        width: 100%;

        max-width: none;

        margin: 0;
    }


    .book-page-header,
    .book-list-header,
    .books-table-card {

        border: none !important;

        box-shadow: none !important;
    }


    .new-books-table {

        min-width: 0;
    }

}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1100px) {

    body {

        margin-left: 220px !important;
    }


    .book-status-page {

        width: calc(100% - 30px);
    }


    .book-status-navigation {

        grid-template-columns:
            repeat(3, minmax(0, 1fr));
    }


    .book-page-title {

        font-size: 24px;
    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 767px) {

    body {

        margin-left: 0 !important;

        padding-top: 60px !important;
    }


    .book-status-page {

        width: 92%;

        margin: 18px auto 45px;
    }


    .book-page-header {

        padding: 21px 18px;
    }


    .book-page-title {

        font-size: 21px;
    }


    .book-page-subtitle {

        font-size: 12px;
    }


    .book-status-navigation {

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        padding: 7px;
    }


    .book-status-navigation a {

        min-height: 38px;

        font-size: 11px;
    }


    .book-list-header {

        display: block;

        padding: 13px;
    }


    .book-list-title {

        font-size: 17px;
    }


    .print-button {

        width: 100%;

        margin-top: 11px;
    }


    .new-books-table {

        min-width: 1000px;
    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .book-status-page {

        width: 94%;
    }


    .book-status-navigation {

        grid-template-columns: 1fr;
    }


    .book-page-title {

        font-size: 20px;
    }

}

</style>


<!-- =========================================================
     NEW BOOKS PAGE
========================================================= -->

<div class="book-status-page">


    <!-- =====================================================
         PAGE HEADER
    ====================================================== -->

    <section class="book-page-header">


        <div class="book-header-content">


            <h1 class="book-page-title">

                <i class="icon-book"></i>

                New Arrivals

            </h1>


            <p class="book-page-subtitle">

                Recently added books in the
                United International University
                Central Library.

            </p>


        </div>


    </section>



    <!-- =====================================================
         BOOK STATUS NAVIGATION
    ====================================================== -->

    <nav class="book-status-navigation">


        <a href="books.php">

            All Books

        </a>


        <a
            href="new_books.php"
            class="active"
        >

            New Books

        </a>


        <a href="old_books.php">

            Old Books

        </a>


        <a href="lost.php">

            Lost Books

        </a>


        <a href="damage.php">

            Damaged Books

        </a>


        <a href="sub_rep.php">

            Replacement

        </a>


    </nav>



    <!-- =====================================================
         LIST HEADER
    ====================================================== -->

    <section class="book-list-header">


        <div>


            <h2 class="book-list-title">

                Recently Added Books

            </h2>


            <p class="book-list-description">

                Books recently added to the
                Library Management System.

            </p>


        </div>


        <a
            href=""
            onclick="window.print(); return false;"
            class="print-button"
        >

            <i class="icon-print"></i>

            Print

        </a>


    </section>



    <!-- =====================================================
         TABLE
    ====================================================== -->

    <section class="books-table-card">


        <div class="books-table-wrapper">


            <table
                cellpadding="0"
                cellspacing="0"
                border="0"
                class="new-books-table"
                id="example"
            >


                <thead>

                    <tr>


                        <th>

                            Acc No.

                        </th>


                        <th>

                            Book Title

                        </th>


                        <th>

                            Category

                        </th>


                        <th>

                            Author

                        </th>


                        <th>

                            Available Copies

                        </th>


                        <th>

                            Publisher

                        </th>


                        <th>

                            ISBN

                        </th>


                        <th>

                            Date Added

                        </th>


                        <th>

                            Status

                        </th>


                    </tr>

                </thead>


                <tbody>


                <?php


                /* =================================================
                   NEW ARRIVALS QUERY
                ================================================= */

                $book_query = mysqli_query(
                    $conn,
                    "SELECT *
                     FROM book
                     WHERE status = 'New'
                     ORDER BY date_added DESC"
                )
                or die(
                    mysqli_error($conn)
                );


                while (
                    $row =
                    mysqli_fetch_array(
                        $book_query
                    )
                ) {


                    $id =
                        $row['book_id'];


                    $cat_id =
                        $row['category_id'];


                    $book_copies =
                        $row['book_copies'];


                    /* =============================================
                       BORROWED COPIES
                    ============================================= */

                    $borrow_details = mysqli_query(
                        $conn,
                        "SELECT *
                         FROM borrowdetails
                         WHERE book_id = '$id'
                         AND borrow_status = 'pending'"
                    );


                    $borrowed_count =
                        mysqli_num_rows(
                            $borrow_details
                        );


                    /* =============================================
                       AVAILABLE COPIES
                    ============================================= */

                    $available_copies =
                        $book_copies -
                        $borrowed_count;


                    /* =============================================
                       CATEGORY
                    ============================================= */

                    $cat_query = mysqli_query(
                        $conn,
                        "SELECT *
                         FROM category
                         WHERE category_id = '$cat_id'"
                    )
                    or die(
                        mysqli_error($conn)
                    );


                    $cat_row =
                        mysqli_fetch_array(
                            $cat_query
                        );

                ?>


                    <tr>


                        <!-- ACC NO -->

                        <td class="new-book-text">

                            <?php

                            echo $row['book_id'];

                            ?>

                        </td>


                        <!-- TITLE -->

                        <td>

                            <strong class="new-book-title">

                                <?php

                                echo htmlspecialchars(
                                    $row['book_title']
                                );

                                ?>

                            </strong>

                        </td>


                        <!-- CATEGORY -->

                        <td class="new-book-text">

                            <?php

                            echo htmlspecialchars(
                                $cat_row['classname']
                                ?? ''
                            );

                            ?>

                        </td>


                        <!-- AUTHOR -->

                        <td class="new-book-text">

                            <?php

                            echo htmlspecialchars(
                                $row['author']
                            );

                            ?>

                        </td>


                        <!-- AVAILABLE COPIES -->

                        <td style="text-align:center;">


                            <?php

                            if (
                                $available_copies > 0
                            ) {

                            ?>

                                <span
                                    class="new-book-available"
                                >

                                    <?php

                                    echo $available_copies;

                                    ?>

                                    Available

                                </span>


                            <?php

                            } else {

                            ?>

                                <span
                                    class="new-book-unavailable"
                                >

                                    Not Available

                                </span>


                            <?php

                            }

                            ?>


                        </td>


                        <!-- PUBLISHER -->

                        <td class="new-book-text">

                            <?php

                            echo htmlspecialchars(
                                $row['publisher_name']
                            );

                            ?>

                        </td>


                        <!-- ISBN -->

                        <td class="new-book-text">

                            <?php

                            echo htmlspecialchars(
                                $row['isbn']
                            );

                            ?>

                        </td>


                        <!-- DATE -->

                        <td class="new-book-text">

                            <?php

                            echo htmlspecialchars(
                                $row['date_added']
                            );

                            ?>

                        </td>


                        <!-- STATUS -->

                        <td>

                            <span
                                class="new-arrival-label"
                            >

                                New Arrival

                            </span>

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