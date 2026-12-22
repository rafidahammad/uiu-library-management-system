<?php

include('header.php');
include('session.php');
include('navbar_books.php');


/* =========================================================
   ADVANCED SEARCH VALUES
========================================================= */

$title =
    isset($_POST['title'])
        ? trim($_POST['title'])
        : '';

$author =
    isset($_POST['author'])
        ? trim($_POST['author'])
        : '';

$isbn =
    isset($_POST['isbn'])
        ? trim($_POST['isbn'])
        : '';

$publisher =
    isset($_POST['publisher'])
        ? trim($_POST['publisher'])
        : '';

$category_id =
    isset($_POST['category_id'])
        ? trim($_POST['category_id'])
        : '';

?>

<style>

/* =========================================================
   UIU LIBRARY - ADVANCED BOOK SEARCH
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
   PAGE
========================================================= */

.advanced-books-page {

    width: calc(100% - 32px);

    max-width: 1500px;

    margin: 20px auto 45px;

}


/* =========================================================
   HEADER
========================================================= */

.advanced-books-header {

    position: relative;

    overflow: hidden;

    width: 100%;

    margin-bottom: 15px;

    padding: 21px 24px;

    background:
        linear-gradient(
            135deg,
            #101828 0%,
            #172033 65%,
            #1e293b 100%
        );

    border-radius: 14px;

    box-shadow:
        0 8px 25px
        rgba(15,23,42,.09);

}


.advanced-books-header::before {

    content: "";

    position: absolute;

    left: 0;

    top: 0;

    bottom: 0;

    width: 5px;

    background: #f97316;

}


.advanced-books-header::after {

    content: "";

    position: absolute;

    width: 210px;

    height: 210px;

    right: -80px;

    top: -95px;

    border-radius: 50%;

    background:
        rgba(249,115,22,.11);

    pointer-events: none;

}


.advanced-books-header-content {

    position: relative;

    z-index: 2;

}


.advanced-books-title {

    margin: 0 0 5px;

    color: #ffffff;

    font-size: 24px;

    font-weight: 750;

    line-height: 1.25;

}


.advanced-books-title i {

    margin-right: 7px;

    color: #f97316;

}


.advanced-books-subtitle {

    margin: 0;

    color: #cbd5e1;

    font-size: 11px;

    line-height: 1.6;

}


/* =========================================================
   CATEGORY NAVIGATION
========================================================= */

.books-category-nav {

    width: 100%;

    margin-bottom: 15px;

    padding: 6px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 10px;

    box-shadow:
        0 5px 18px
        rgba(15,23,42,.045);

}


.books-category-list {

    display: grid;

    grid-template-columns:
        repeat(6,minmax(0,1fr));

    gap: 5px;

    width: 100%;

    margin: 0;

    padding: 0;

    list-style: none;

}


.books-category-list li {

    margin: 0;

    padding: 0;

}


.books-category-list a {

    min-height: 36px;

    display: flex;

    align-items: center;

    justify-content: center;

    padding: 0 6px;

    color: #475569 !important;

    background: transparent;

    border-radius: 7px;

    font-size: 9px;

    font-weight: 700;

    line-height: 36px;

    text-align: center;

    text-decoration: none !important;

}


.books-category-list a:hover {

    color: #ea580c !important;

    background: #fff7ed;

}


.books-category-list li.active a {

    color: #ffffff !important;

    background: #f97316;

}


/* =========================================================
   SEARCH CARD
========================================================= */

.advanced-search-card {

    position: relative;

    width: 100%;

    margin-bottom: 15px;

    padding: 18px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 12px;

    box-shadow:
        0 6px 20px
        rgba(15,23,42,.05);

}


.advanced-search-heading {

    display: flex;

    align-items: center;

    gap: 8px;

    margin-bottom: 14px;

    color: #182230;

    font-size: 13px;

    font-weight: 700;

}


.advanced-search-heading i {

    color: #f97316;

    font-size: 14px;

}


/* =========================================================
   SEARCH GRID
========================================================= */

.advanced-search-grid {

    display: grid;

    grid-template-columns:
        repeat(5,minmax(0,1fr));

    gap: 10px;

    width: 100%;

}


/* =========================================================
   SEARCH FIELD
========================================================= */

.advanced-search-field {

    min-width: 0;

}


.advanced-search-field label {

    display: block;

    margin: 0 0 5px;

    color: #344054;

    font-size: 9px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: .4px;

}


.advanced-search-field input,
.advanced-search-field select {

    width: 100% !important;

    height: 36px !important;

    margin: 0 !important;

    padding: 0 9px !important;

    color: #344054 !important;

    background: #f8fafc !important;

    border: 1px solid #dbe2ea !important;

    border-radius: 7px !important;

    font-size: 10px !important;

    line-height: 36px !important;

    box-shadow: none !important;

}


.advanced-search-field input:focus,
.advanced-search-field select:focus {

    background: #ffffff !important;

    border-color: #f97316 !important;

    box-shadow:
        0 0 0 3px
        rgba(249,115,22,.08) !important;

    outline: none !important;

}


/* =========================================================
   SEARCH ACTIONS
========================================================= */

.advanced-search-actions {

    display: flex;

    align-items: flex-end;

    gap: 6px;

}


.advanced-search-button {

    height: 36px;

    min-width: 70px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 5px;

    padding: 0 9px;

    color: #ffffff !important;

    background: #f97316 !important;

    border: none !important;

    border-radius: 7px !important;

    font-size: 9px;

    font-weight: 700;

    line-height: 36px;

    text-decoration: none !important;

    text-shadow: none !important;

    box-shadow: none !important;

}


.advanced-search-button:hover {

    color: #ffffff !important;

    background: #ea580c !important;

}


.advanced-reset-button {

    height: 36px;

    min-width: 58px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    padding: 0 8px;

    color: #475569 !important;

    background: #f1f5f9 !important;

    border: 1px solid #e2e8f0 !important;

    border-radius: 7px !important;

    font-size: 9px;

    font-weight: 700;

    line-height: 34px;

    text-decoration: none !important;

}


.advanced-reset-button:hover {

    color: #334155 !important;

    background: #e2e8f0 !important;

}


/* =========================================================
   RESULT TOOLBAR
========================================================= */

.books-result-toolbar {

    width: 100%;

    min-height: 45px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 10px;

    margin-bottom: 15px;

    padding: 8px 12px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 9px;

    box-shadow:
        0 5px 16px
        rgba(15,23,42,.04);

}


.books-result-text {

    color: #667085;

    font-size: 10px;

}


.books-result-text strong {

    color: #182230;

}


.books-toolbar-actions {

    display: flex;

    align-items: center;

    gap: 6px;

}


.books-toolbar-button {

    min-height: 31px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 5px;

    padding: 0 10px;

    color: #ffffff !important;

    border: none !important;

    border-radius: 7px !important;

    font-size: 9px;

    font-weight: 700;

    line-height: 31px;

    text-decoration: none !important;

    text-shadow: none !important;

    box-shadow: none !important;

}


.books-add-button {

    background: #f97316 !important;

}


.books-add-button:hover {

    background: #ea580c !important;

}


.books-print-button {

    background: #475569 !important;

}


.books-print-button:hover {

    background: #334155 !important;

}


/* =========================================================
   TABLE CARD
========================================================= */

.books-table-card {

    width: 100%;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 13px;

    box-shadow:
        0 7px 22px
        rgba(15,23,42,.05);

    overflow: hidden;

}


.books-table-heading {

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


.books-table-heading i {

    color: #f97316;

    font-size: 14px;

}


/* =========================================================
   TABLE WRAPPER
========================================================= */

.books-table-wrapper {

    width: 100%;

    max-width: 100%;

    overflow-x: auto !important;

    overflow-y: hidden;

}


/* =========================================================
   TABLE
========================================================= */

.books-table {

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

.books-table thead th {

    height: 45px;

    padding: 0 5px !important;

    color: #ffffff !important;

    background: #101828 !important;

    border: none !important;

    border-right: 1px solid #263449 !important;

    font-size: 8px !important;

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

    min-height: 52px;

    padding: 8px 5px !important;

    color: #475569;

    background: #ffffff;

    border-top: 1px solid #e5e7eb !important;

    border-right: 1px solid #e5e7eb !important;

    font-size: 8px !important;

    line-height: 1.35;

    text-align: center;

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

.book-id {

    color: #64748b;

    font-weight: 700;

}


.book-title {

    color: #ea580c;

    font-weight: 700;

}


/* =========================================================
   CATEGORY
========================================================= */

.book-category {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    max-width: 100%;

    padding: 4px 6px;

    color: #1d4ed8;

    background: #eff6ff;

    border: 1px solid #dbeafe;

    border-radius: 14px;

    font-size: 7px;

    font-weight: 700;

    line-height: 1.2;

    text-align: center;

}


/* =========================================================
   COPIES
========================================================= */

.book-copies {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-width: 25px;

    min-height: 23px;

    padding: 0 5px;

    color: #166534;

    background: #dcfce7;

    border: 1px solid #bbf7d0;

    border-radius: 16px;

    font-size: 8px;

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

    min-height: 22px;

    padding: 3px 6px;

    border-radius: 15px;

    font-size: 7px;

    font-weight: 700;

    line-height: 1.2;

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


.status-damaged {

    color: #9a3412;

    background: #ffedd5;

    border: 1px solid #fed7aa;

}


.status-other {

    color: #475569;

    background: #f1f5f9;

    border: 1px solid #e2e8f0;

}


/* =========================================================
   ACTION
========================================================= */

.books-action-cell {

    text-align: center !important;

    white-space: nowrap !important;

}


.books-action-button {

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


.books-delete-button {

    color: #ffffff !important;

    background: #dc2626 !important;

}


.books-delete-button:hover {

    color: #ffffff !important;

    background: #b91c1c !important;

}


.books-edit-button {

    color: #ffffff !important;

    background: #059669 !important;

}


.books-edit-button:hover {

    color: #ffffff !important;

    background: #047857 !important;

}


/* =========================================================
   COLUMN WIDTHS
========================================================= */

.books-table th:nth-child(1),
.books-table td:nth-child(1) {
    width: 5%;
}


.books-table th:nth-child(2),
.books-table td:nth-child(2) {
    width: 15%;
}


.books-table th:nth-child(3),
.books-table td:nth-child(3) {
    width: 9%;
}


.books-table th:nth-child(4),
.books-table td:nth-child(4) {
    width: 11%;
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
    width: 11%;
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
    width: 6%;
}


.books-table th:nth-child(12),
.books-table td:nth-child(12) {
    width: 5%;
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


    .advanced-books-page {

        width: calc(100% - 28px);

    }


    .advanced-search-grid {

        grid-template-columns:
            repeat(3,minmax(0,1fr));

    }


    .advanced-search-actions {

        grid-column: span 3;

    }


    .books-category-list {

        grid-template-columns:
            repeat(3,minmax(0,1fr));

    }


    .books-table thead th {

        font-size: 7px !important;

    }


    .books-table tbody td {

        font-size: 7px !important;

    }

}


/* =========================================================
   900px
========================================================= */

@media (max-width: 900px) {

    .advanced-search-grid {

        grid-template-columns:
            repeat(2,minmax(0,1fr));

    }


    .advanced-search-actions {

        grid-column: span 2;

    }


    .books-category-list {

        grid-template-columns:
            repeat(2,minmax(0,1fr));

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


    .advanced-books-page {

        width: 92% !important;

        margin: 16px auto 40px;

    }


    .advanced-books-header {

        padding: 20px 18px;

        border-radius: 12px;

    }


    .advanced-books-title {

        font-size: 20px;

    }


    .advanced-books-subtitle {

        font-size: 10px;

    }


    .advanced-search-card {

        padding: 13px;

    }


    .advanced-search-grid {

        grid-template-columns: 1fr;

    }


    .advanced-search-actions {

        grid-column: auto;

        display: grid;

        grid-template-columns:
            1fr 1fr;

    }


    .advanced-search-button,
    .advanced-reset-button {

        width: 100%;

    }


    .books-category-list {

        grid-template-columns:
            repeat(2,minmax(0,1fr));

    }


    .books-result-toolbar {

        display: block;

        padding: 11px;

    }


    .books-result-text {

        margin-bottom: 8px;

    }


    .books-toolbar-actions {

        width: 100%;

    }


    .books-toolbar-button {

        flex: 1;

    }


    .books-table {

        min-width: 1150px !important;

    }


    .books-table-wrapper {

        overflow-x: auto !important;

    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .advanced-books-page {

        width: 94% !important;

    }


    .books-category-list {

        grid-template-columns: 1fr;

    }


    .advanced-search-actions {

        grid-template-columns: 1fr;

    }


    .books-table {

        min-width: 1150px !important;

    }

}


/* =========================================================
   PRINT
========================================================= */

@media print {

    .uiu-sidebar,
    .uiu-sidebar-toggle,
    .uiu-sidebar-overlay,
    .books-category-nav,
    .advanced-search-card,
    .books-result-toolbar {

        display: none !important;

    }


    body {

        margin-left: 0 !important;

        width: 100% !important;

        max-width: 100% !important;

        padding: 0 !important;

        background: #ffffff !important;

    }


    .advanced-books-page {

        width: 100% !important;

        max-width: none !important;

        margin: 0 !important;

    }


    .books-table-card {

        border: none !important;

        box-shadow: none !important;

    }


    .books-table {

        min-width: 0 !important;

    }

}

</style>


<!-- =========================================================
     ADVANCED BOOK SEARCH PAGE
========================================================= -->

<div class="advanced-books-page">


    <!-- =====================================================
         PAGE HEADER
    ====================================================== -->

    <section class="advanced-books-header">


        <div class="advanced-books-header-content">


            <h1 class="advanced-books-title">

                <i class="icon-search"></i>

                Advanced Book Search

            </h1>


            <p class="advanced-books-subtitle">

                Search and filter the library collection by
                title, author, ISBN, publisher or category.

            </p>


        </div>


    </section>



    <!-- =====================================================
         BOOK CATEGORY NAVIGATION
    ====================================================== -->

    <section class="books-category-nav">


        <ul class="books-category-list">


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
         ADVANCED SEARCH
    ====================================================== -->

    <section class="advanced-search-card">


        <div class="advanced-search-heading">

            <i class="icon-search"></i>

            Search Library Collection

        </div>


        <form
            method="POST"
            action=""
            style="margin:0;"
        >


            <div class="advanced-search-grid">


                <!-- TITLE -->

                <div class="advanced-search-field">


                    <label>

                        Book Title

                    </label>


                    <input
                        type="text"
                        name="title"
                        value="<?php
                            echo htmlspecialchars($title);
                        ?>"
                        placeholder="Enter title"
                    >


                </div>



                <!-- AUTHOR -->

                <div class="advanced-search-field">


                    <label>

                        Author

                    </label>


                    <input
                        type="text"
                        name="author"
                        value="<?php
                            echo htmlspecialchars($author);
                        ?>"
                        placeholder="Enter author"
                    >


                </div>



                <!-- ISBN -->

                <div class="advanced-search-field">


                    <label>

                        ISBN

                    </label>


                    <input
                        type="text"
                        name="isbn"
                        value="<?php
                            echo htmlspecialchars($isbn);
                        ?>"
                        placeholder="Enter ISBN"
                    >


                </div>



                <!-- PUBLISHER -->

                <div class="advanced-search-field">


                    <label>

                        Publisher

                    </label>


                    <input
                        type="text"
                        name="publisher"
                        value="<?php
                            echo htmlspecialchars($publisher);
                        ?>"
                        placeholder="Enter publisher"
                    >


                </div>



                <!-- CATEGORY -->

                <div class="advanced-search-field">


                    <label>

                        Category

                    </label>


                    <select name="category_id">


                        <option value="">

                            All Categories

                        </option>


                        <?php

                        $category_query =
                            mysqli_query(
                                $conn,
                                "SELECT *
                                 FROM category
                                 ORDER BY classname ASC"
                            )
                            or die(
                                mysqli_error($conn)
                            );


                        while (
                            $category =
                            mysqli_fetch_assoc(
                                $category_query
                            )
                        ) {


                            $selected =
                                (
                                    (string)$category_id ===
                                    (string)$category['category_id']
                                )
                                    ? 'selected'
                                    : '';

                        ?>


                            <option
                                value="<?php
                                    echo
                                    (int)$category['category_id'];
                                ?>"
                                <?php echo $selected; ?>
                            >

                                <?php

                                echo htmlspecialchars(
                                    $category['classname']
                                );

                                ?>

                            </option>


                        <?php

                        }

                        ?>


                    </select>


                </div>


            </div>


            <!-- SEARCH BUTTONS -->

            <div
                class="advanced-search-actions"
                style="margin-top:10px;"
            >


                <button
                    type="submit"
                    class="advanced-search-button"
                >

                    <i class="icon-search"></i>

                    Search

                </button>


                <a
                    href="books.php"
                    class="advanced-reset-button"
                >

                    Reset

                </a>


            </div>


        </form>


    </section>



    <!-- =====================================================
         RESULT TOOLBAR
    ====================================================== -->

    <section class="books-result-toolbar">


        <div class="books-result-text">

            <strong>

                Search Results

            </strong>

            &nbsp;•&nbsp;

            Books matching the selected criteria.

        </div>


        <div class="books-toolbar-actions">


            <a
                href="add_books.php"
                class="
                    books-toolbar-button
                    books-add-button
                "
            >

                <i class="icon-plus"></i>

                Add Book

            </a>


            <a
                href="#"
                onclick="
                    window.print();
                    return false;
                "
                class="
                    books-toolbar-button
                    books-print-button
                "
            >

                <i class="icon-print"></i>

                Print

            </a>


        </div>


    </section>



    <!-- =====================================================
         RESULTS TABLE
    ====================================================== -->

    <section class="books-table-card">


        <div class="books-table-heading">

            <i class="icon-book"></i>

            Books List

        </div>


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
                            Copies
                        </th>


                        <th>
                            Book Pub
                        </th>


                        <th>
                            Publisher Name
                        </th>


                        <th>
                            ISBN
                        </th>


                        <th>
                            Copyright Year
                        </th>


                        <th>
                            Date Added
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

                $sql =
                    "SELECT *
                     FROM book
                     WHERE status != 'Archive'";


                /* TITLE */

                if (
                    $title != ''
                ) {

                    $title =
                        mysqli_real_escape_string(
                            $conn,
                            $title
                        );

                    $sql .=
                        " AND book_title
                          LIKE '%$title%'";

                }


                /* AUTHOR */

                if (
                    $author != ''
                ) {

                    $author =
                        mysqli_real_escape_string(
                            $conn,
                            $author
                        );

                    $sql .=
                        " AND author
                          LIKE '%$author%'";

                }


                /* ISBN */

                if (
                    $isbn != ''
                ) {

                    $isbn =
                        mysqli_real_escape_string(
                            $conn,
                            $isbn
                        );

                    $sql .=
                        " AND isbn
                          LIKE '%$isbn%'";

                }


                /* PUBLISHER */

                if (
                    $publisher != ''
                ) {

                    $publisher =
                        mysqli_real_escape_string(
                            $conn,
                            $publisher
                        );

                    $sql .=
                        " AND publisher_name
                          LIKE '%$publisher%'";

                }


                /* CATEGORY */

                if (
                    $category_id != ''
                ) {

                    $category_id =
                        (int)$category_id;

                    $sql .=
                        " AND category_id =
                          '$category_id'";

                }


                $sql .=
                    " ORDER BY
                      book_title ASC";


                $user_query =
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
                        $user_query
                    )
                ) {


                    $id =
                        $row['book_id'];


                    $cat_id =
                        $row['category_id'];


                    $book_copies =
                        $row['book_copies'];


                    /* =================================================
                       PENDING BORROWS
                    ================================================= */

                    $borrow_details =
                        mysqli_query(
                            $conn,
                            "select *
                             from borrowdetails
                             where book_id = '$id'
                             and borrow_status = 'pending'"
                        );


                    $count =
                        mysqli_num_rows(
                            $borrow_details
                        );


                    $total =
                        $book_copies - $count;


                    if (
                        $total < 0
                    ) {

                        $total = 0;

                    }


                    /* =================================================
                       CATEGORY
                    ================================================= */

                    $cat_query =
                        mysqli_query(
                            $conn,
                            "select *
                             from category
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


                        <!-- ACCESSION -->

                        <td class="book-id">

                            <?php

                            echo htmlspecialchars(
                                $row['book_id']
                            );

                            ?>

                        </td>



                        <!-- TITLE -->

                        <td class="book-title">

                            <?php

                            echo htmlspecialchars(
                                $row['book_title']
                            );

                            ?>

                        </td>



                        <!-- CATEGORY -->

                        <td>


                            <span class="book-category">

                                <?php

                                echo htmlspecialchars(
                                    $cat_row['classname']
                                    ?? ''
                                );

                                ?>

                            </span>


                        </td>



                        <!-- AUTHOR -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $row['author']
                            );

                            ?>

                        </td>



                        <!-- COPIES -->

                        <td>


                            <span class="book-copies">

                                <?php

                                echo $total;

                                ?>

                            </span>


                        </td>



                        <!-- BOOK PUBLICATION -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $row['book_pub']
                            );

                            ?>

                        </td>



                        <!-- PUBLISHER -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $row['publisher_name']
                            );

                            ?>

                        </td>



                        <!-- ISBN -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $row['isbn']
                            );

                            ?>

                        </td>



                        <!-- COPYRIGHT -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $row['copyright_year']
                            );

                            ?>

                        </td>



                        <!-- DATE ADDED -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $row['date_added']
                            );

                            ?>

                        </td>



                        <!-- STATUS -->

                        <td>


                            <?php

                            $status =
                                strtolower(
                                    trim(
                                        $row['status']
                                    )
                                );


                            if (
                                $status === 'new'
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

                            }

                            elseif (
                                $status === 'old'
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

                            }

                            elseif (
                                $status === 'lost'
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

                            }

                            elseif (
                                $status === 'damaged'
                            ) {

                            ?>

                                <span
                                    class="
                                        book-status
                                        status-damaged
                                    "
                                >

                                    Damaged

                                </span>


                            <?php

                            }

                            else {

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



                        <!-- TOOLTIP -->

                        <?php

                        include(
                            'toolttip_edit_delete.php'
                        );

                        ?>



                        <!-- ACTION -->

                        <td class="books-action-cell">


                            <!-- DELETE -->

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
                                    books-action-button
                                    books-delete-button
                                "
                            >

                                <i class="icon-trash"></i>

                            </a>


                            <?php

                            include(
                                'delete_book_modal.php'
                            );

                            ?>


                            <!-- EDIT -->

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
                                    books-action-button
                                    books-edit-button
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