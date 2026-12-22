<?php

include('header.php');
include('session.php');
include('navbar_books.php');

?>

<style>

/* =========================================================
   UIU LIBRARY - OLD BOOKS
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
   PAGE
========================================================= */

.book-status-page {

    width: calc(100% - 40px);

    max-width: 1450px;

    margin: 25px auto 50px;
}


/* =========================================================
   HEADER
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

    background: #64748b;
}


.book-page-header::after {

    content: "";

    position: absolute;

    width: 170px;
    height: 170px;

    right: -65px;
    top: -80px;

    border-radius: 50%;

    background: #f1f5f9;
}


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

    color: #64748b;

    margin-right: 8px;
}


.book-page-subtitle {

    margin: 0;

    color: #667085;

    font-size: 13px;

    line-height: 1.6;
}


/* =========================================================
   TABS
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

    padding: 0 7px;

    color: #475569 !important;

    background: transparent !important;

    border-radius: 8px;

    font-size: 11px;

    font-weight: 650;

    text-align: center;

    text-decoration: none !important;

    transition:
        color .18s ease,
        background .18s ease;
}


.book-status-navigation a:hover {

    color: #ea580c !important;

    background: #fff7ed !important;
}


.book-status-navigation a.active {

    color: #ffffff !important;

    background: #f97316 !important;

    box-shadow:
        0 4px 10px
        rgba(249, 115, 22, .18);
}


/* =========================================================
   LIST HEADER
========================================================= */

.book-list-header {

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
}


.list-actions {

    display: flex;

    align-items: center;

    gap: 7px;
}


.action-button {

    height: 36px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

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


.action-button:hover {

    color: #ffffff !important;

    background: #ea580c !important;
}


.print-button {

    background: #475569 !important;
}


.print-button:hover {

    background: #334155 !important;
}


/* =========================================================
   TABLE
========================================================= */

.books-table-card {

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


.books-table-wrapper {

    width: 100%;

    max-width: 100%;

    overflow-x: auto;

    overflow-y: hidden;
}


.status-books-table {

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

.status-books-table thead th {

    height: 46px;

    padding: 0 6px !important;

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


/* =========================================================
   BODY
========================================================= */

.status-books-table tbody td {

    min-height: 55px;

    padding: 9px 6px !important;

    color: #334155;

    background: #ffffff;

    border-top: 1px solid #e5e7eb !important;

    border-right: 1px solid #e5e7eb !important;

    font-size: 9px !important;

    line-height: 1.35;

    vertical-align: middle;

    white-space: normal !important;

    word-break: break-word;

    overflow-wrap: anywhere;
}


.status-books-table tbody td:last-child {

    border-right: none !important;
}


.status-books-table tbody tr:hover td {

    background: #fffaf5 !important;
}


/* =========================================================
   TITLE
========================================================= */

.status-book-title {

    color: #ea580c;

    font-size: 10px;

    font-weight: 700;

    line-height: 1.3;
}


/* =========================================================
   TEXT
========================================================= */

.status-book-text {

    color: #475569;

    font-size: 9px;
}


/* =========================================================
   COPIES
========================================================= */

.status-copy-count {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-width: 24px;

    min-height: 23px;

    padding: 0 6px;

    color: #334155;

    background: #f1f5f9;

    border: 1px solid #e2e8f0;

    border-radius: 20px;

    font-size: 9px;

    font-weight: 700;
}


/* =========================================================
   ACTIONS
========================================================= */

.status-actions {

    width: 100% !important;

    text-align: center !important;

    white-space: normal !important;
}


.status-actions .span2,
.status-actions .span1 {

    display: inline !important;

    float: none !important;

    width: auto !important;

    margin: 0 !important;
}


.status-action-button {

    width: 27px !important;

    height: 27px !important;

    display: inline-flex !important;

    align-items: center !important;

    justify-content: center !important;

    margin: 2px !important;

    padding: 0 !important;

    border: none !important;

    border-radius: 6px !important;

    font-size: 10px !important;

    line-height: 27px !important;

    text-decoration: none !important;

    box-shadow: none !important;
}


.status-edit {

    color: #ffffff !important;

    background: #f97316 !important;
}


.status-edit:hover {

    background: #ea580c !important;
}


.status-delete {

    color: #ffffff !important;

    background: #dc2626 !important;
}


.status-delete:hover {

    background: #b91c1c !important;
}


/* =========================================================
   COLUMN WIDTHS
   TOTAL = 100%
========================================================= */

.status-books-table th:nth-child(1),
.status-books-table td:nth-child(1) {
    width: 5%;
}

.status-books-table th:nth-child(2),
.status-books-table td:nth-child(2) {
    width: 17%;
}

.status-books-table th:nth-child(3),
.status-books-table td:nth-child(3) {
    width: 9%;
}

.status-books-table th:nth-child(4),
.status-books-table td:nth-child(4) {
    width: 12%;
}

.status-books-table th:nth-child(5),
.status-books-table td:nth-child(5) {
    width: 6%;
}

.status-books-table th:nth-child(6),
.status-books-table td:nth-child(6) {
    width: 9%;
}

.status-books-table th:nth-child(7),
.status-books-table td:nth-child(7) {
    width: 11%;
}

.status-books-table th:nth-child(8),
.status-books-table td:nth-child(8) {
    width: 10%;
}

.status-books-table th:nth-child(9),
.status-books-table td:nth-child(9) {
    width: 7%;
}

.status-books-table th:nth-child(10),
.status-books-table td:nth-child(10) {
    width: 8%;
}

.status-books-table th:nth-child(11),
.status-books-table td:nth-child(11) {
    width: 6%;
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


    .book-status-page {

        width: calc(100% - 28px);
    }


    .book-page-title {

        font-size: 23px;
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


    .book-status-navigation {

        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }


    .book-list-header {

        display: block;

        padding: 13px;
    }


    .list-actions {

        margin-top: 11px;
    }


    .action-button {

        flex: 1;
    }


    .status-books-table {

        min-width: 950px !important;
    }

}


/* =========================================================
   PRINT
========================================================= */

@media print {

    .uiu-sidebar,
    .uiu-sidebar-toggle,
    .uiu-sidebar-overlay,
    .book-status-navigation,
    .book-list-header,
    .list-actions,
    .status-actions {

        display: none !important;
    }


    body {

        margin-left: 0 !important;

        width: 100% !important;

        max-width: 100% !important;

        padding: 0 !important;

        background: #ffffff !important;
    }


    .book-status-page {

        width: 100% !important;

        max-width: none !important;

        margin: 0 !important;
    }


    .status-books-table {

        min-width: 0 !important;
    }

}

</style>


<!-- =========================================================
     OLD BOOKS
========================================================= -->

<div class="book-status-page">


    <!-- HEADER -->

    <section class="book-page-header">


        <div class="book-header-content">


            <h1 class="book-page-title">

                <i class="icon-book"></i>

                Old Books

            </h1>


            <p class="book-page-subtitle">

                Books currently classified as old
                in the UIU Central Library collection.

            </p>


        </div>


    </section>



    <!-- NAVIGATION -->

    <nav class="book-status-navigation">


        <a href="books.php">
            All Books
        </a>


        <a href="new_books.php">
            New Books
        </a>


        <a href="old_books.php" class="active">
            Old Books
        </a>


        <a href="lost.php">
            Lost Books
        </a>


        <a href="damage.php">
            Damage Books
        </a>


        <a href="sub_rep.php">
            Replacement
        </a>


    </nav>



    <!-- LIST HEADER -->

    <section class="book-list-header">


        <div>


            <h2 class="book-list-title">
                Old Book Collection
            </h2>


            <p class="book-list-description">
                Books currently marked with old status.
            </p>


        </div>


        <div class="list-actions">


            <a
                href=""
                onclick="window.print(); return false;"
                class="action-button print-button"
            >

                <i class="icon-print"></i>

                Print

            </a>


            <a
                href="add_books.php"
                class="action-button"
            >

                <i class="icon-plus"></i>

                Add Books

            </a>


        </div>


    </section>



    <!-- TABLE -->

    <section class="books-table-card">


        <div class="books-table-wrapper">


            <table
                cellpadding="0"
                cellspacing="0"
                border="0"
                class="status-books-table"
                id="example"
            >


                <thead>

                    <tr>

                        <th>Acc No.</th>

                        <th>Book Title</th>

                        <th>Category</th>

                        <th>Author</th>

                        <th>Copies</th>

                        <th>Book Pub</th>

                        <th>Publisher Name</th>

                        <th>ISBN</th>

                        <th>Copyright Year</th>

                        <th>Date Added</th>

                        <th>Action</th>

                    </tr>

                </thead>


                <tbody>


                <?php

                $user_query = mysqli_query(
                    $conn,
                    "select * from book where status = 'old'"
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


                    $cat_query = mysqli_query(
                        $conn,
                        "select * from category
                         where category_id = '$cat_id'"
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


                        <td class="status-book-text">

                            <?php
                            echo $row['book_id'];
                            ?>

                        </td>


                        <td>

                            <strong class="status-book-title">

                                <?php
                                echo $row['book_title'];
                                ?>

                            </strong>

                        </td>


                        <td class="status-book-text">

                            <?php
                            echo $cat_row['classname'];
                            ?>

                        </td>


                        <td class="status-book-text">

                            <?php
                            echo $row['author'];
                            ?>

                        </td>


                        <td style="text-align:center;">

                            <span class="status-copy-count">

                                <?php
                                echo $row['book_copies'];
                                ?>

                            </span>

                        </td>


                        <td class="status-book-text">

                            <?php
                            echo $row['book_pub'];
                            ?>

                        </td>


                        <td class="status-book-text">

                            <?php
                            echo $row['publisher_name'];
                            ?>

                        </td>


                        <td class="status-book-text">

                            <?php
                            echo $row['isbn'];
                            ?>

                        </td>


                        <td class="status-book-text">

                            <?php
                            echo $row['copyright_year'];
                            ?>

                        </td>


                        <td class="status-book-text">

                            <?php
                            echo $row['date_added'];
                            ?>

                        </td>


                        <?php

                        include(
                            'toolttip_edit_delete.php'
                        );

                        ?>


                        <td class="status-actions">


                            <a
                                rel="tooltip"
                                title="Delete"
                                id="<?php
                                    echo $id;
                                ?>"
                                href="#delete_book<?php
                                    echo $id;
                                ?>"
                                data-toggle="modal"
                                class="
                                    status-action-button
                                    status-delete
                                "
                            >

                                <i class="icon-trash"></i>

                            </a>


                            <?php

                            include(
                                'delete_book_modal.php'
                            );

                            ?>


                            <a
                                rel="tooltip"
                                title="Edit"
                                id="e<?php
                                    echo $id;
                                ?>"
                                href="edit_book.php<?php
                                    echo '?id=' . $id;
                                ?>"
                                class="
                                    status-action-button
                                    status-edit
                                "
                            >

                                <i class="icon-pencil"></i>

                            </a>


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