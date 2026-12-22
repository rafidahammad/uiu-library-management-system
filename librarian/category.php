<?php

include('header.php');
include('session.php');
include('dbcon.php');
include('navbar_dashboard.php');


$message = '';
$error = '';


/* =========================================================
   ADD CATEGORY
========================================================= */

if (isset($_POST['add_category'])) {

    $classname = trim(
        $_POST['classname'] ?? ''
    );


    if ($classname === '') {

        $error =
            "Category name is required.";

    } else {

        $classname_safe =
            mysqli_real_escape_string(
                $conn,
                $classname
            );


        /* Check duplicate */

        $check = mysqli_query(
            $conn,
            "SELECT category_id
             FROM category
             WHERE classname = '$classname_safe'
             LIMIT 1"
        );


        if (!$check) {

            $error =
                "Unable to check category: " .
                mysqli_error($conn);

        } elseif (
            mysqli_num_rows($check) > 0
        ) {

            $error =
                "This category already exists.";

        } else {

            $insert = mysqli_query(
                $conn,
                "INSERT INTO category
                (classname)
                VALUES
                ('$classname_safe')"
            );


            if ($insert) {

                $message =
                    "Category added successfully.";

            } else {

                $error =
                    "Unable to add category: " .
                    mysqli_error($conn);

            }

        }

    }

}


/* =========================================================
   DELETE CATEGORY
========================================================= */

if (isset($_GET['delete'])) {

    $category_id =
        intval(
            $_GET['delete']
        );


    /* Check whether books are using this category */

    $book_check = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM book
         WHERE category_id = '$category_id'"
    );


    if (!$book_check) {

        $error =
            "Unable to check category usage: " .
            mysqli_error($conn);

    } else {

        $book_row =
            mysqli_fetch_assoc(
                $book_check
            );


        if (
            intval(
                $book_row['total']
            ) > 0
        ) {

            $error =
                "This category cannot be deleted because books are using it.";

        } else {

            $delete = mysqli_query(
                $conn,
                "DELETE FROM category
                 WHERE category_id = '$category_id'"
            );


            if ($delete) {

                $message =
                    "Category deleted successfully.";

            } else {

                $error =
                    "Unable to delete category.";

            }

        }

    }

}


/* =========================================================
   GET CATEGORIES
========================================================= */

$categories = mysqli_query(
    $conn,
    "SELECT *
     FROM category
     ORDER BY classname ASC"
);


if (!$categories) {

    die(
        "Database Error: " .
        mysqli_error($conn)
    );

}

$category_count =
    mysqli_num_rows(
        $categories
    );

?>

<style>

/* =========================================================
   UIU LIBRARY
   CATEGORY MANAGEMENT
   CLEAN • MODERN • PROFESSIONAL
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

.category-page {

    width: calc(100% - 36px);

    max-width: 1250px;

    margin: 24px auto 50px;

}


/* =========================================================
   TOP HEADER
========================================================= */

.category-top {

    position: relative;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    margin-bottom: 16px;

    padding: 20px 24px;

    background:
        linear-gradient(
            135deg,
            #101828 0%,
            #172033 70%,
            #1e293b 100%
        );

    border-radius: 13px;

    box-shadow:
        0 8px 24px
        rgba(15,23,42,.08);

    overflow: hidden;

}


.category-top::before {

    content: "";

    position: absolute;

    left: 0;

    top: 0;

    bottom: 0;

    width: 5px;

    background: #f97316;

}


.category-top::after {

    content: "";

    position: absolute;

    width: 190px;

    height: 190px;

    right: -75px;

    top: -85px;

    border-radius: 50%;

    background:
        rgba(249,115,22,.10);

    pointer-events: none;

}


.category-top-content {

    position: relative;

    z-index: 2;

    min-width: 0;

}


.category-title {

    margin: 0 0 5px;

    color: #ffffff;

    font-size: 24px;

    font-weight: 750;

    line-height: 1.25;

    letter-spacing: -.35px;

}


.category-title i {

    margin-right: 8px;

    color: #f97316;

}


.category-description {

    margin: 0;

    color: #cbd5e1;

    font-size: 11px;

    line-height: 1.55;

}


/* =========================================================
   COUNT
========================================================= */

.category-counter {

    position: relative;

    z-index: 2;

    flex: 0 0 auto;

    min-width: 92px;

    padding: 10px 14px;

    background:
        rgba(255,255,255,.06);

    border: 1px solid
        rgba(255,255,255,.10);

    border-radius: 8px;

    text-align: center;

}


.category-counter-number {

    display: block;

    color: #ffffff;

    font-size: 20px;

    font-weight: 750;

    line-height: 1;

}


.category-counter-label {

    display: block;

    margin-top: 4px;

    color: #cbd5e1;

    font-size: 8px;

    font-weight: 600;

    text-transform: uppercase;

    letter-spacing: .5px;

}


/* =========================================================
   ALERTS
========================================================= */

.category-alert {

    display: flex;

    align-items: center;

    gap: 8px;

    margin-bottom: 14px;

    padding: 10px 12px;

    border-radius: 7px;

    font-size: 10px;

    line-height: 1.5;

}


.category-alert-error {

    color: #991b1b;

    background: #fef2f2;

    border: 1px solid #fecaca;

}


.category-alert-success {

    color: #166534;

    background: #f0fdf4;

    border: 1px solid #bbf7d0;

}


/* =========================================================
   ADD TOOLBAR
========================================================= */

.category-toolbar {

    display: flex;

    align-items: center;

    gap: 10px;

    margin-bottom: 14px;

    padding: 11px 12px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 10px;

    box-shadow:
        0 5px 18px
        rgba(15,23,42,.04);

}


/* =========================================================
   TOOLBAR LABEL
========================================================= */

.category-toolbar-label {

    display: flex;

    align-items: center;

    gap: 7px;

    flex: 0 0 auto;

    padding-right: 9px;

    color: #344054;

    font-size: 10px;

    font-weight: 700;

    border-right: 1px solid #e5e7eb;

}


.category-toolbar-label i {

    color: #f97316;

    font-size: 12px;

}


/* =========================================================
   FORM
========================================================= */

.category-form {

    flex: 1 1 auto;

    min-width: 0;

    display: flex;

    align-items: center;

    gap: 7px;

    margin: 0;

}


.category-form input {

    flex: 1 1 auto;

    min-width: 0;

    width: auto !important;

    height: 36px !important;

    margin: 0 !important;

    padding: 0 11px !important;

    color: #182230 !important;

    background: #f8fafc !important;

    border: 1px solid #dbe2ea !important;

    border-radius: 7px !important;

    font-size: 10px !important;

    line-height: 36px !important;

    box-shadow: none !important;

    outline: none !important;

}


.category-form input:focus {

    background: #ffffff !important;

    border-color: #f97316 !important;

    box-shadow:
        0 0 0 3px
        rgba(249,115,22,.08) !important;

}


.category-form button {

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

    border-radius: 7px !important;

    font-size: 10px;

    font-weight: 700;

    line-height: 36px;

    text-shadow: none !important;

    box-shadow: none !important;

    cursor: pointer;

}


.category-form button:hover {

    background: #ea580c !important;

}


/* =========================================================
   LIST CONTAINER
========================================================= */

.category-list {

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 12px;

    box-shadow:
        0 7px 22px
        rgba(15,23,42,.05);

    overflow: hidden;

}


/* =========================================================
   LIST HEADER
========================================================= */

.category-list-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 13px 16px;

    background: #ffffff;

    border-bottom: 1px solid #e5e7eb;

}


.category-list-heading {

    display: flex;

    align-items: center;

    gap: 8px;

    margin: 0;

    color: #182230;

    font-size: 13px;

    font-weight: 700;

}


.category-list-heading i {

    color: #f97316;

}


/* =========================================================
   HEADER NOTE
========================================================= */

.category-list-note {

    color: #98a2b3;

    font-size: 9px;

}


/* =========================================================
   CATEGORY ROWS
========================================================= */

.category-rows {

    width: 100%;

}


/* =========================================================
   ROW
========================================================= */

.category-row {

    display: grid;

    grid-template-columns:
        65px
        minmax(0,1fr)
        90px;

    align-items: center;

    min-height: 55px;

    border-bottom: 1px solid #edf0f3;

    transition:
        background .15s ease;

}


.category-row:last-child {

    border-bottom: none;

}


.category-row:hover {

    background: #fffaf5;

}


/* =========================================================
   ROW NUMBER
========================================================= */

.category-row-id {

    padding: 0 14px;

    color: #98a2b3;

    font-size: 9px;

    font-weight: 700;

    text-align: center;

}


/* =========================================================
   CATEGORY DETAILS
========================================================= */

.category-row-name {

    min-width: 0;

    display: flex;

    align-items: center;

    gap: 9px;

    padding: 8px 10px;

}


.category-row-icon {

    width: 30px;

    height: 30px;

    flex: 0 0 30px;

    display: flex;

    align-items: center;

    justify-content: center;

    color: #f97316;

    background: #fff4e8;

    border-radius: 7px;

    font-size: 12px;

}


.category-row-text {

    min-width: 0;

}


.category-row-title {

    margin: 0;

    color: #182230;

    font-size: 11px;

    font-weight: 650;

    line-height: 1.4;

    overflow-wrap: anywhere;

}


/* =========================================================
   ACTION
========================================================= */

.category-row-action {

    display: flex;

    align-items: center;

    justify-content: center;

    padding: 0 10px;

}


.category-delete {

    min-height: 28px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 5px;

    padding: 0 9px;

    color: #dc2626 !important;

    background: #fef2f2 !important;

    border: 1px solid #fecaca !important;

    border-radius: 6px !important;

    font-size: 9px;

    font-weight: 700;

    line-height: 26px;

    text-decoration: none !important;

}


.category-delete:hover {

    color: #ffffff !important;

    background: #dc2626 !important;

    border-color: #dc2626 !important;

}


/* =========================================================
   EMPTY
========================================================= */

.category-empty {

    padding: 48px 20px;

    text-align: center;

}


.category-empty-icon {

    width: 50px;

    height: 50px;

    display: flex;

    align-items: center;

    justify-content: center;

    margin: 0 auto 11px;

    color: #f97316;

    background: #fff4e8;

    border-radius: 11px;

    font-size: 21px;

}


.category-empty h3 {

    margin: 0 0 5px;

    color: #182230;

    font-size: 16px;

    font-weight: 700;

}


.category-empty p {

    margin: 0;

    color: #98a2b3;

    font-size: 10px;

}


/* =========================================================
   FOOTER
========================================================= */

.category-footer {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 10px;

    margin-top: 13px;

}


.category-footer-note {

    color: #98a2b3;

    font-size: 9px;

}


.category-back {

    min-height: 34px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 5px;

    padding: 0 11px;

    color: #475569 !important;

    background: #ffffff !important;

    border: 1px solid #cbd5e1 !important;

    border-radius: 7px !important;

    font-size: 9px;

    font-weight: 600;

    line-height: 32px;

    text-decoration: none !important;

}


.category-back:hover {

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


    .category-page {

        width: calc(100% - 28px);

    }


    .category-title {

        font-size: 22px;

    }

}


/* =========================================================
   760PX
========================================================= */

@media (max-width: 760px) {

    .category-toolbar {

        display: block;

    }


    .category-toolbar-label {

        padding: 0 0 9px;

        margin-bottom: 9px;

        border-right: none;

        border-bottom: 1px solid #e5e7eb;

    }


    .category-form {

        width: 100%;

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


    .category-page {

        width: 92%;

        margin: 18px auto 40px;

    }


    .category-top {

        display: block;

        padding: 20px 18px;

    }


    .category-counter {

        width: 90px;

        margin-top: 13px;

    }


    .category-title {

        font-size: 20px;

    }


    .category-description {

        font-size: 10px;

    }


    .category-form {

        display: grid;

        grid-template-columns: 1fr;

        gap: 7px;

    }


    .category-form input {

        width: 100% !important;

    }


    .category-form button {

        width: 100%;

    }


    .category-row {

        grid-template-columns:
            48px
            minmax(0,1fr)
            75px;

    }


    .category-row-id {

        padding: 0 6px;

    }


    .category-row-name {

        padding-left: 5px;

    }


    .category-row-action {

        padding: 0 5px;

    }


    .category-delete {

        font-size: 8px;

        padding: 0 7px;

    }


    .category-footer {

        display: block;

        text-align: center;

    }


    .category-footer-note {

        margin-bottom: 9px;

    }


    .category-back {

        width: 100%;

    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .category-page {

        width: 94%;

    }


    .category-title {

        font-size: 18px;

    }


    .category-row-title {

        font-size: 10px;

    }


    .category-row-icon {

        width: 27px;

        height: 27px;

        flex-basis: 27px;

    }


    .category-list-note {

        display: none;

    }

}


/* =========================================================
   PRINT
========================================================= */

@media print {

    .uiu-sidebar,
    .uiu-sidebar-toggle,
    .uiu-sidebar-overlay,
    .category-toolbar,
    .category-footer {

        display: none !important;

    }


    body {

        margin-left: 0 !important;

        width: 100% !important;

        max-width: none !important;

        padding: 0 !important;

        background: #ffffff !important;

    }


    .category-page {

        width: 100% !important;

        max-width: none !important;

        margin: 0 !important;

    }


    .category-top,
    .category-list {

        box-shadow: none !important;

    }

}

</style>


<!-- =========================================================
     CATEGORY MANAGEMENT
========================================================= -->

<div class="category-page">


    <!-- =====================================================
         PAGE HEADER
    ====================================================== -->

    <section class="category-top">


        <div class="category-top-content">


            <h1 class="category-title">

                <i class="icon-folder-open"></i>

                Book Categories

            </h1>


            <p class="category-description">

                Organize and maintain the categories used
                throughout the UIU Central Library collection.

            </p>


        </div>


        <div class="category-counter">


            <span class="category-counter-number">

                <?php

                echo $category_count;

                ?>

            </span>


            <span class="category-counter-label">

                Categories

            </span>


        </div>


    </section>



    <!-- =====================================================
         ALERTS
    ====================================================== -->

    <?php

    if ($error !== '') {

    ?>


        <div
            class="
                category-alert
                category-alert-error
            "
        >

            <i class="icon-warning-sign"></i>

            <span>

                <?php

                echo htmlspecialchars(
                    $error
                );

                ?>

            </span>

        </div>


    <?php

    }


    if ($message !== '') {

    ?>


        <div
            class="
                category-alert
                category-alert-success
            "
        >

            <i class="icon-ok-sign"></i>

            <span>

                <?php

                echo htmlspecialchars(
                    $message
                );

                ?>

            </span>

        </div>


    <?php

    }

    ?>



    <!-- =====================================================
         ADD CATEGORY TOOLBAR
    ====================================================== -->

    <section class="category-toolbar">


        <div class="category-toolbar-label">

            <i class="icon-plus"></i>

            Add Category

        </div>


        <form
            method="POST"
            action=""
            class="category-form"
        >


            <input
                type="text"
                name="classname"
                placeholder="Enter a new category name"
                required
                autocomplete="off"
            >


            <button
                type="submit"
                name="add_category"
            >

                <i class="icon-plus"></i>

                Add Category

            </button>


        </form>


    </section>



    <!-- =====================================================
         CATEGORY LIST
    ====================================================== -->

    <section class="category-list">


        <div class="category-list-header">


            <h2 class="category-list-heading">

                <i class="icon-list"></i>

                Existing Categories

            </h2>


            <span class="category-list-note">

                Categories are sorted alphabetically

            </span>


        </div>



        <div class="category-rows">


            <?php

            if (
                mysqli_num_rows(
                    $categories
                ) > 0
            ) {


                $row_number = 1;


                while (
                    $row =
                    mysqli_fetch_assoc(
                        $categories
                    )
                ) {

            ?>


                <div class="category-row">


                    <!-- ID -->

                    <div
                        class="
                            category-row-id
                        "
                    >

                        <?php

                        echo $row_number++;

                        ?>

                    </div>



                    <!-- CATEGORY -->

                    <div
                        class="
                            category-row-name
                        "
                    >


                        <span
                            class="
                                category-row-icon
                            "
                        >

                            <i
                                class="
                                    icon-folder-open
                                "
                            ></i>

                        </span>


                        <div
                            class="
                                category-row-text
                            "
                        >

                            <div
                                class="
                                    category-row-title
                                "
                            >

                                <?php

                                echo htmlspecialchars(
                                    $row['classname']
                                );

                                ?>

                            </div>

                        </div>


                    </div>



                    <!-- DELETE -->

                    <div
                        class="
                            category-row-action
                        "
                    >


                        <a
                            href="
                                category.php?delete=<?php
                                    echo intval(
                                        $row['category_id']
                                    );
                                ?>
                            "
                            class="
                                category-delete
                            "
                            title="Delete category"
                            onclick="
                                return confirm(
                                    'Are you sure you want to delete this category?'
                                );
                            "
                        >

                            <i class="icon-trash"></i>

                            Delete

                        </a>


                    </div>


                </div>


            <?php

                }

            }


            else {

            ?>


                <div class="category-empty">


                    <div
                        class="
                            category-empty-icon
                        "
                    >

                        <i
                            class="
                                icon-folder-open
                            "
                        ></i>

                    </div>


                    <h3>

                        No Categories Found

                    </h3>


                    <p>

                        Use the Add Category field above
                        to create your first category.

                    </p>


                </div>


            <?php

            }

            ?>


        </div>


    </section>



    <!-- =====================================================
         FOOTER
    ====================================================== -->

    <div class="category-footer">


        <div class="category-footer-note">

            <i class="icon-info-sign"></i>

            Categories assigned to books cannot be deleted.

        </div>


        <a
            href="dashboard.php"
            class="category-back"
        >

            <i class="icon-arrow-left"></i>

            Back to Dashboard

        </a>


    </div>


</div>


<?php

include('footer.php');

?>