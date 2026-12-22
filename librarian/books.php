<?php

include('header.php');
include('session.php');
include('navbar_books.php');

?>

<style>

/* =========================================================
   UIU LIBRARY - BOOK MANAGEMENT
   FITS CONTENT AREA AT 100% ZOOM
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

    overflow-x: hidden !important;
}


/* =========================================================
   PAGE
========================================================= */

.books-management-page {

    width: calc(100% - 34px);

    max-width: 1450px;

    margin: 24px auto 45px;

    padding: 0;

}


/* =========================================================
   HEADER
========================================================= */

.books-header-card {

    position: relative;

    overflow: hidden;

    width: 100%;

    margin-bottom: 16px;

    padding: 20px 25px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 15px;

    box-shadow:
        0 7px 24px
        rgba(15, 23, 42, 0.055);
}

.books-header-card::before {

    content: "";

    position: absolute;

    top: 0;
    left: 0;
    bottom: 0;

    width: 6px;

    background: #f97316;
}

.books-header-card::after {

    content: "";

    position: absolute;

    width: 160px;

    height: 160px;

    top: -75px;

    right: -60px;

    border-radius: 50%;

    background: #fff5eb;

    pointer-events: none;
}


/* =========================================================
   HEADER CONTENT
========================================================= */

.books-header-top {

    position: relative;

    z-index: 2;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

}


.books-title-area {

    min-width: 0;

}


.books-main-title {

    margin: 0 0 5px;

    color: #182230;

    font-size: 26px;

    font-weight: 750;

    line-height: 1.25;

    letter-spacing: -0.4px;
}


.books-main-title i {

    color: #f97316;

    margin-right: 7px;
}


.books-subtitle {

    margin: 0;

    color: #667085;

    font-size: 13px;

    line-height: 1.5;
}


/* =========================================================
   PRINT
========================================================= */

.books-print-button {

    flex: 0 0 auto;

    height: 36px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    padding: 0 13px;

    color: #ffffff !important;

    background: #475569 !important;

    border: none !important;

    border-radius: 8px !important;

    font-size: 11px;

    font-weight: 700;

    line-height: 36px;

    text-decoration: none !important;

    text-shadow: none !important;

}


.books-print-button:hover {

    color: #ffffff !important;

    background: #334155 !important;

}


/* =========================================================
   BOOK TABS
========================================================= */

.books-tabs-card {

    width: 100%;

    margin-bottom: 16px;

    padding: 7px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 11px;

    box-shadow:
        0 5px 18px
        rgba(15, 23, 42, 0.045);

    overflow: hidden;
}


.books-tabs {

    width: 100%;

    display: grid;

    grid-template-columns:
        repeat(6, minmax(0, 1fr));

    gap: 5px;

    margin: 0;

    padding: 0;

    list-style: none;
}


.books-tabs li {

    margin: 0;

    padding: 0;

    min-width: 0;
}


.books-tabs li a {

    min-height: 38px;

    display: flex;

    align-items: center;

    justify-content: center;

    padding: 0 6px;

    color: #475569 !important;

    background: transparent !important;

    border-radius: 7px;

    font-size: 11px;

    font-weight: 650;

    line-height: 1.2;

    text-align: center;

    text-decoration: none !important;

    white-space: nowrap;
}


.books-tabs li a:hover {

    color: #ea580c !important;

    background: #fff7ed !important;
}


.books-tabs li.active a {

    color: #ffffff !important;

    background: #f97316 !important;

    box-shadow:
        0 4px 10px
        rgba(249, 115, 22, 0.18);
}


/* =========================================================
   ACTION BAR
========================================================= */

.books-actions {

    width: 100%;

    min-height: 62px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    margin-bottom: 16px;

    padding: 11px 15px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 10px;

    box-shadow:
        0 5px 18px
        rgba(15, 23, 42, 0.045);
}


.books-actions-text {

    min-width: 0;

    color: #667085;

    font-size: 12px;

    line-height: 1.4;
}


.books-actions-text strong {

    color: #182230;
}


.add-book-button {

    flex: 0 0 auto;

    height: 36px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 5px;

    padding: 0 13px;

    color: #ffffff !important;

    background: #f97316 !important;

    border: none !important;

    border-radius: 8px !important;

    font-size: 11px;

    font-weight: 700;

    line-height: 36px;

    text-decoration: none !important;

    text-shadow: none !important;
}


.add-book-button:hover {

    color: #ffffff !important;

    background: #ea580c !important;

}


/* =========================================================
   TABLE PANEL
========================================================= */

.books-table-panel {

    width: 100%;

    max-width: 100%;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 13px;

    box-shadow:
        0 7px 22px
        rgba(15, 23, 42, 0.05);

    overflow: hidden;
}


/* =========================================================
   TABLE WRAPPER
========================================================= */

.books-table-wrapper {

    width: 100% !important;

    max-width: 100% !important;

    overflow-x: auto !important;

    overflow-y: hidden;

    padding: 0;
}


/* =========================================================
   TABLE
========================================================= */

/*
   Important:
   No large min-width.
   The table fits the available viewport.
*/

.books-table {

    width: 100% !important;

    max-width: 100% !important;

    min-width: 0 !important;

    margin: 0 !important;

    table-layout: fixed !important;

    border-collapse: collapse !important;

    border-spacing: 0 !important;

    background: #ffffff;

}


/* =========================================================
   TABLE HEADER
========================================================= */

.books-table thead th {

    height: 45px;

    padding: 0 7px !important;

    color: #ffffff !important;

    background: #101828 !important;

    border: 0 !important;

    border-right: 1px solid #263449 !important;

    font-size: 10px !important;

    font-weight: 700 !important;

    line-height: 1.2;

    text-align: center;

    vertical-align: middle;

    white-space: normal !important;

    word-break: break-word;
}


.books-table thead th:last-child {

    border-right: none !important;
}


/* =========================================================
   TABLE BODY
========================================================= */

.books-table tbody td {

    min-height: 56px;

    padding: 9px 7px !important;

    color: #334155;

    background: #ffffff;

    border-top: 1px solid #e5e7eb !important;

    border-right: 1px solid #e5e7eb !important;

    font-size: 10px !important;

    line-height: 1.35;

    vertical-align: middle;

    white-space: normal !important;

    word-break: break-word;

    overflow-wrap: anywhere;
}


.books-table tbody td:last-child {

    border-right: none !important;
}


.books-table tbody tr:hover td {

    background: #fffaf5 !important;
}


/* =========================================================
   BOOK TITLE
========================================================= */

.book-title-cell {

    vertical-align: middle !important;
}


.book-title {

    display: inline;

    color: #ea580c !important;

    font-size: 11px;

    font-weight: 700;

    line-height: 1.35;

    text-decoration: none !important;
}


.book-title:hover {

    color: #c2410c !important;

    text-decoration: underline !important;
}


/* =========================================================
   NORMAL TEXT
========================================================= */

.book-cell {

    color: #475569;

    font-size: 10px;
}


/* =========================================================
   AVAILABLE
========================================================= */

.available-count {

    min-width: 27px;

    min-height: 24px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    padding: 0 6px;

    color: #166534;

    background: #dcfce7;

    border: 1px solid #bbf7d0;

    border-radius: 20px;

    font-size: 10px;

    font-weight: 700;
}


/* =========================================================
   STATUS
========================================================= */

.book-status {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    max-width: 100%;

    min-height: 23px;

    padding: 0 6px;

    border-radius: 18px;

    font-size: 9px;

    font-weight: 700;

    line-height: 1.1;

    text-align: center;

    white-space: normal;
}


.status-new {

    color: #166534;

    background: #dcfce7;

    border: 1px solid #bbf7d0;
}


.status-old {

    color: #92400e;

    background: #fef3c7;

    border: 1px solid #fde68a;
}


.status-lost {

    color: #991b1b;

    background: #fee2e2;

    border: 1px solid #fecaca;
}


.status-other {

    color: #475569;

    background: #f1f5f9;

    border: 1px solid #e2e8f0;
}


/* =========================================================
   ACTION COLUMN
========================================================= */

.book-actions-cell {

    width: 100%;

    min-width: 0;

    text-align: center !important;

    white-space: normal !important;
}


/* Action buttons */

.book-action-button {

    width: 28px !important;

    height: 28px !important;

    display: inline-flex !important;

    align-items: center !important;

    justify-content: center !important;

    margin: 2px !important;

    padding: 0 !important;

    border: none !important;

    border-radius: 6px !important;

    font-size: 11px !important;

    text-decoration: none !important;

    text-shadow: none !important;

    box-shadow: none !important;
}


.book-action-button:hover {

    transform: translateY(-1px);
}


/* Edit */

.edit-button {

    color: #ffffff !important;

    background: #f97316 !important;
}


.edit-button:hover {

    color: #ffffff !important;

    background: #ea580c !important;
}


/* Delete */

.delete-button {

    color: #ffffff !important;

    background: #dc2626 !important;
}


.delete-button:hover {

    color: #ffffff !important;

    background: #b91c1c !important;
}


/* =========================================================
   EXACT COLUMN PROPORTIONS
   TOTAL = 100%
========================================================= */

.books-table th:nth-child(1),
.books-table td:nth-child(1) {

    width: 4.5%;
}


.books-table th:nth-child(2),
.books-table td:nth-child(2) {

    width: 16%;
}


.books-table th:nth-child(3),
.books-table td:nth-child(3) {

    width: 9%;
}


.books-table th:nth-child(4),
.books-table td:nth-child(4) {

    width: 12%;
}


.books-table th:nth-child(5),
.books-table td:nth-child(5) {

    width: 6%;
}


.books-table th:nth-child(6),
.books-table td:nth-child(6) {

    width: 8%;
}


.books-table th:nth-child(7),
.books-table td:nth-child(7) {

    width: 10%;
}


.books-table th:nth-child(8),
.books-table td:nth-child(8) {

    width: 9%;
}


.books-table th:nth-child(9),
.books-table td:nth-child(9) {

    width: 7%;
}


.books-table th:nth-child(10),
.books-table td:nth-child(10) {

    width: 8%;
}


.books-table th:nth-child(11),
.books-table td:nth-child(11) {

    width: 5.5%;
}


.books-table th:nth-child(12),
.books-table td:nth-child(12) {

    width: 5.5%;
}


/* =========================================================
   TOOLTIP
========================================================= */

[rel="tooltip"] {

    cursor: pointer;
}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1100px) {

    body {

        margin-left: 220px !important;
    }


    .books-management-page {

        width: calc(100% - 28px);
    }


    .books-main-title {

        font-size: 23px;
    }


    .books-tabs li a {

        font-size: 10px;
    }


    .books-table thead th {

        font-size: 9px !important;

        padding-left: 5px !important;

        padding-right: 5px !important;
    }


    .books-table tbody td {

        font-size: 9px !important;

        padding-left: 5px !important;

        padding-right: 5px !important;
    }


    .book-title {

        font-size: 10px;
    }


    .book-action-button {

        width: 26px !important;

        height: 26px !important;
    }

}


/* =========================================================
   SMALL TABLET
========================================================= */

@media (max-width: 900px) {

    .books-table thead th {

        font-size: 8px !important;
    }


    .books-table tbody td {

        font-size: 8px !important;
    }


    .book-title {

        font-size: 9px;
    }


    .book-action-button {

        width: 24px !important;

        height: 24px !important;

        font-size: 10px !important;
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


    .books-management-page {

        width: 92%;

        margin: 18px auto 45px;
    }


    .books-header-card {

        padding: 20px 17px;
    }


    .books-header-top {

        display: block;
    }


    .books-main-title {

        font-size: 21px;
    }


    .books-print-button {

        width: 100%;

        margin-top: 12px;
    }


    .books-tabs {

        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }


    .books-tabs li a {

        min-height: 37px;

        font-size: 10px;

        white-space: normal;
    }


    .books-actions {

        display: block;

        padding: 12px;
    }


    .books-actions-text {

        margin-bottom: 10px;
    }


    .add-book-button {

        width: 100%;
    }


    /*
       On phones the table can scroll internally.
       The page itself stays fixed.
    */

    .books-table-wrapper {

        overflow-x: auto !important;
    }


    .books-table {

        min-width: 950px !important;

        table-layout: fixed !important;
    }


    .books-table thead th {

        font-size: 9px !important;
    }


    .books-table tbody td {

        font-size: 9px !important;
    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .books-management-page {

        width: 94%;
    }


    .books-tabs {

        grid-template-columns: 1fr;
    }

}


/* =========================================================
   PRINT
========================================================= */

@media print {

    .uiu-sidebar,
    .uiu-sidebar-toggle,
    .uiu-sidebar-overlay,
    .books-tabs-card,
    .books-actions,
    .books-print-button {

        display: none !important;
    }


    body {

        margin-left: 0 !important;

        padding: 0 !important;

        background: #ffffff !important;
    }


    .books-management-page {

        width: 100% !important;

        max-width: none !important;

        margin: 0 !important;
    }


    .books-table-panel {

        border: none !important;

        box-shadow: none !important;
    }


    .books-table {

        min-width: 0 !important;

        width: 100% !important;
    }

}

</style>


<!-- =========================================================
     BOOK MANAGEMENT PAGE
========================================================= -->

<div class="books-management-page">


    <!-- =====================================================
         HEADER
    ====================================================== -->

    <section class="books-header-card">


        <div class="books-header-top">


            <div class="books-title-area">


                <h1 class="books-main-title">

                    <i class="icon-book"></i>

                    UIU Library Books

                </h1>


                <p class="books-subtitle">

                    Manage all books available in the
                    United International University Central Library.

                </p>


            </div>


            <a
                href=""
                onclick="window.print(); return false;"
                class="books-print-button"
            >

                <i class="icon-print"></i>

                Print Books

            </a>


        </div>


    </section>



    <!-- =====================================================
         BOOK STATUS TABS
    ====================================================== -->

    <section class="books-tabs-card">


        <ul class="books-tabs">


            <li class="active">

                <a href="books.php">

                    All Books

                </a>

            </li>


            <li>

                <a href="new_books.php">

                    New Books

                </a>

            </li>


            <li>

                <a href="old_books.php">

                    Old Books

                </a>

            </li>


            <li>

                <a href="lost.php">

                    Lost Books

                </a>

            </li>


            <li>

                <a href="damage.php">

                    Damaged Books

                </a>

            </li>


            <li>

                <a href="sub_rep.php">

                    Replacement

                </a>

            </li>


        </ul>


    </section>



    <!-- =====================================================
         ACTION BAR
    ====================================================== -->

    <section class="books-actions">


        <div class="books-actions-text">

            <strong>
                Book Management
            </strong>

            &nbsp;•&nbsp;

            Add, edit, review and manage
            library book records.

        </div>


        <a
            href="add_books.php"
            class="add-book-button"
        >

            <i class="icon-plus"></i>

            Add New Book

        </a>


    </section>



    <!-- =====================================================
         TABLE
    ====================================================== -->

    <section class="books-table-panel">


        <div class="books-table-wrapper">


            <table
                cellpadding="0"
                cellspacing="0"
                border="0"
                class="books-table"
                id="example"
            >


                <thead>

                    <tr>


                        <th>
                            Book ID
                        </th>


                        <th>
                            Title
                        </th>


                        <th>
                            Category
                        </th>


                        <th>
                            Author
                        </th>


                        <th>
                            Available
                        </th>


                        <th>
                            Publication
                        </th>


                        <th>
                            Publisher
                        </th>


                        <th>
                            ISBN
                        </th>


                        <th>
                            Copyright
                        </th>


                        <th>
                            Added On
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
                   BOOK QUERY
                ================================================= */

                $user_query = mysqli_query(
                    $conn,
                    "SELECT *
                     FROM book
                     WHERE status!='Archive'"
                )
                or die(
                    mysqli_error($conn)
                );


                while (
                    $row =
                    mysqli_fetch_array(
                        $user_query
                    )
                ) {


                    $id =
                        $row['book_id'];


                    $cat_id =
                        $row['category_id'];


                    $book_copies =
                        $row['book_copies'];


                    /* =============================================
                       BORROWED / PENDING
                    ============================================= */

                    $borrow_details = mysqli_query(
                        $conn,
                        "SELECT *
                         FROM borrowdetails
                         WHERE book_id='$id'
                         AND borrow_status='pending'"
                    );


                    $count =
                        mysqli_num_rows(
                            $borrow_details
                        );


                    $available =
                        $book_copies - $count;


                    /* =============================================
                       CATEGORY
                    ============================================= */

                    $cat_query = mysqli_query(
                        $conn,
                        "SELECT *
                         FROM category
                         WHERE category_id='$cat_id'"
                    )
                    or die(
                        mysqli_error($conn)
                    );


                    $cat_row =
                        mysqli_fetch_array(
                            $cat_query
                        );

                ?>


                    <tr
                        class="del<?php
                            echo $id;
                        ?>"
                    >


                        <!-- BOOK ID -->

                        <td class="book-cell">

                            <?php

                            echo htmlspecialchars(
                                $row['book_id']
                            );

                            ?>

                        </td>


                        <!-- TITLE -->

                        <td class="book-title-cell">

                            <a
                                href="edit_book.php?id=<?php
                                    echo $id;
                                ?>"
                                class="book-title"
                            >

                                <?php

                                echo htmlspecialchars(
                                    $row['book_title']
                                );

                                ?>

                            </a>

                        </td>


                        <!-- CATEGORY -->

                        <td class="book-cell">

                            <?php

                            echo htmlspecialchars(
                                $cat_row['classname']
                                ?? ''
                            );

                            ?>

                        </td>


                        <!-- AUTHOR -->

                        <td class="book-cell">

                            <?php

                            echo htmlspecialchars(
                                $row['author']
                            );

                            ?>

                        </td>


                        <!-- AVAILABLE -->

                        <td
                            class="book-cell"
                            style="text-align:center;"
                        >

                            <span
                                class="available-count"
                            >

                                <?php

                                echo $available;

                                ?>

                            </span>

                        </td>


                        <!-- PUBLICATION -->

                        <td class="book-cell">

                            <?php

                            echo htmlspecialchars(
                                $row['book_pub']
                            );

                            ?>

                        </td>


                        <!-- PUBLISHER -->

                        <td class="book-cell">

                            <?php

                            echo htmlspecialchars(
                                $row['publisher_name']
                            );

                            ?>

                        </td>


                        <!-- ISBN -->

                        <td class="book-cell">

                            <?php

                            echo htmlspecialchars(
                                $row['isbn']
                            );

                            ?>

                        </td>


                        <!-- COPYRIGHT -->

                        <td class="book-cell">

                            <?php

                            echo htmlspecialchars(
                                $row['copyright_year']
                            );

                            ?>

                        </td>


                        <!-- DATE ADDED -->

                        <td class="book-cell">

                            <?php

                            echo htmlspecialchars(
                                $row['date_added']
                            );

                            ?>

                        </td>


                        <!-- STATUS -->

                        <td>


                            <?php

                            if (
                                $row['status'] == "New"
                            ) {

                            ?>

                                <span
                                    class="
                                        book-status
                                        status-new
                                    "
                                >

                                    New

                                </span>


                            <?php

                            } elseif (
                                $row['status'] == "Old"
                            ) {

                            ?>

                                <span
                                    class="
                                        book-status
                                        status-old
                                    "
                                >

                                    Old

                                </span>


                            <?php

                            } elseif (
                                $row['status'] == "Lost"
                            ) {

                            ?>

                                <span
                                    class="
                                        book-status
                                        status-lost
                                    "
                                >

                                    Lost

                                </span>


                            <?php

                            } else {

                            ?>

                                <span
                                    class="
                                        book-status
                                        status-other
                                    "
                                >

                                    <?php

                                    echo htmlspecialchars(
                                        $row['status']
                                    );

                                    ?>

                                </span>


                            <?php

                            }

                            ?>


                        </td>


                        <!-- TOOLTIP INCLUDE -->

                        <?php

                        include(
                            'toolttip_edit_delete.php'
                        );

                        ?>


                        <!-- =================================================
                             ACTION
                        ================================================== -->

                        <td class="book-actions-cell">


                            <!-- EDIT -->

                            <a
                                rel="tooltip"
                                title="Edit"
                                href="edit_book.php?id=<?php
                                    echo $id;
                                ?>"
                                class="
                                    book-action-button
                                    edit-button
                                "
                            >

                                <i class="icon-pencil"></i>

                            </a>


                            <!-- DELETE -->

                            <a
                                rel="tooltip"
                                title="Delete"
                                href="#delete_book<?php
                                    echo $id;
                                ?>"
                                data-toggle="modal"
                                class="
                                    book-action-button
                                    delete-button
                                "
                            >

                                <i class="icon-trash"></i>

                            </a>


                            <!-- DELETE MODAL -->

                            <?php

                            include(
                                'delete_book_modal.php'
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


    </section>


</div>


<?php

include('footer.php');

?>