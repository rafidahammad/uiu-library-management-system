<?php

include('session.php');
include('../librarian/dbcon.php');
include('feature_bootstrap.php');


/* =========================================================
   STUDENT MEMBER
========================================================= */

$member_id = intval(
    $_SESSION['student_member_id'] ?? 0
);


/* =========================================================
   GET FAVOURITE BOOKS
========================================================= */

$q = mysqli_query(
    $conn,
    "SELECT
        book.*,

        COALESCE(
            r.avg_rating,
            0
        ) AS avg_rating,

        COALESCE(
            r.total_reviews,
            0
        ) AS total_reviews

     FROM library_favorites f

     INNER JOIN book
        ON book.book_id = f.book_id

     LEFT JOIN (

        SELECT
            book_id,
            AVG(rating) AS avg_rating,
            COUNT(*) AS total_reviews

        FROM library_reviews

        GROUP BY book_id

     ) r

        ON r.book_id = book.book_id

     WHERE f.member_id = '$member_id'

     AND book.status <> 'Archive'

     ORDER BY f.created_at DESC"
);


if (!$q) {

    die(
        'Favourite Books Query Error: ' .
        mysqli_error($conn)
    );

}


$total_favourites =
    mysqli_num_rows($q);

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
        Favourite Books | UIU Library
    </title>


    <!-- =====================================================
         BOOTSTRAP
    ====================================================== -->

    <link
        href="../css/bootstrap.css"
        rel="stylesheet"
    >


    <link
        href="../css/bootstrap-responsive.css"
        rel="stylesheet"
    >


    <!-- =====================================================
         PROJECT CSS
    ====================================================== -->

    <link
        href="../css/style.css"
        rel="stylesheet"
    >


<style>

/* =========================================================
   UIU STUDENT LIBRARY
   FAVOURITE BOOKS
   PROFESSIONAL NAVY + ORANGE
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

    padding-top: 70px !important;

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

.favourites-page {

    width: 94%;

    max-width: 1400px;

    margin: 24px auto 50px;

}


/* =========================================================
   PAGE HEADER
========================================================= */

.favourites-header {

    position: relative;

    overflow: hidden;

    width: 100%;

    margin-bottom: 17px;

    padding: 25px 28px;

    background:
        linear-gradient(
            135deg,
            #101828 0%,
            #172033 65%,
            #1e293b 100%
        );

    border-radius: 16px;

    box-shadow:
        0 10px 30px
        rgba(15,23,42,.10);

}


.favourites-header::before {

    content: "";

    position: absolute;

    top: 0;

    left: 0;

    bottom: 0;

    width: 6px;

    background: #f97316;

}


.favourites-header::after {

    content: "";

    position: absolute;

    width: 240px;

    height: 240px;

    right: -95px;

    top: -110px;

    border-radius: 50%;

    background:
        rgba(249,115,22,.11);

    pointer-events: none;

}


/* =========================================================
   HEADER CONTENT
========================================================= */

.favourites-header-content {

    position: relative;

    z-index: 2;

}


.favourites-title {

    margin: 0 0 7px;

    color: #f97316;

    font-size: 30px;

    font-weight: 750;

    line-height: 1.3;

    letter-spacing: -.5px;

}


.favourites-title i {

    margin-right: 8px;

    color: #f97316;

}


.favourites-subtitle {

    margin: 0;

    color: #d1d9e5;

    font-size: 13px;

    line-height: 1.7;

}


/* =========================================================
   COUNT BADGE
========================================================= */

.favourites-count {

    position: absolute;

    top: 50%;

    right: 28px;

    transform: translateY(-50%);

    z-index: 3;

    min-width: 48px;

    min-height: 48px;

    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    padding: 5px 9px;

    color: #ffffff;

    background:
        rgba(249,115,22,.15);

    border: 1px solid
        rgba(249,115,22,.28);

    border-radius: 10px;

}


.favourites-count strong {

    font-size: 18px;

    line-height: 1.1;

}


.favourites-count span {

    margin-top: 2px;

    color: #fdba74;

    font-size: 7px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: .4px;

}


/* =========================================================
   CONTENT CARD
========================================================= */

.favourites-content-card {

    width: 100%;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 14px;

    box-shadow:
        0 8px 24px
        rgba(15,23,42,.055);

    overflow: hidden;

}


/* =========================================================
   CARD HEADING
========================================================= */

.favourites-card-heading {

    display: flex;

    align-items: center;

    gap: 9px;

    padding: 14px 17px;

    color: #182230;

    background: #f8fafc;

    border-bottom: 1px solid #e2e8f0;

    font-size: 14px;

    font-weight: 700;

}


.favourites-card-heading i {

    color: #f97316;

    font-size: 16px;

}


/* =========================================================
   BOOK GRID
========================================================= */

.favourites-grid {

    display: grid;

    grid-template-columns:
        repeat(3, minmax(0, 1fr));

    gap: 16px;

    width: 100%;

    padding: 18px;

}


/* =========================================================
   BOOK CARD
========================================================= */

.favorite-book-card {

    position: relative;

    overflow: hidden;

    min-width: 0;

    min-height: 245px;

    display: flex;

    flex-direction: column;

    padding: 19px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-top: 4px solid #f97316;

    border-radius: 12px;

    box-shadow:
        0 5px 17px
        rgba(15,23,42,.045);

    transition:
        transform .18s ease,
        box-shadow .18s ease,
        border-color .18s ease;

}


.favorite-book-card:hover {

    transform: translateY(-3px);

    border-color: #fed7aa;

    box-shadow:
        0 11px 25px
        rgba(15,23,42,.09);

}


/* =========================================================
   DECORATION
========================================================= */

.favorite-book-card::after {

    content: "";

    position: absolute;

    width: 95px;

    height: 95px;

    right: -35px;

    top: -35px;

    border-radius: 50%;

    background: #fff7ed;

    pointer-events: none;

}


/* =========================================================
   CARD TOP
========================================================= */

.favorite-book-top {

    position: relative;

    z-index: 2;

    display: flex;

    align-items: flex-start;

    justify-content: space-between;

    gap: 10px;

    margin-bottom: 12px;

}


/* =========================================================
   BOOK ICON
========================================================= */

.favorite-book-icon {

    width: 42px;

    height: 42px;

    flex: 0 0 42px;

    display: flex;

    align-items: center;

    justify-content: center;

    color: #f97316;

    background: #fff4e8;

    border-radius: 10px;

    font-size: 17px;

}


/* =========================================================
   STAR
========================================================= */

.favorite-star {

    position: relative;

    z-index: 3;

    color: #f97316;

    font-size: 20px;

    line-height: 1;

}


/* =========================================================
   BOOK TITLE
========================================================= */

.favorite-book-title {

    position: relative;

    z-index: 2;

    display: block;

    margin: 0 0 8px;

    color: #ea580c !important;

    font-size: 17px;

    font-weight: 700;

    line-height: 1.4;

    text-decoration: none !important;

}


.favorite-book-title:hover {

    color: #c2410c !important;

    text-decoration: underline !important;

}


/* =========================================================
   AUTHOR
========================================================= */

.favorite-author {

    position: relative;

    z-index: 2;

    margin: 0 0 12px;

    color: #475569;

    font-size: 12px;

    font-weight: 600;

    line-height: 1.5;

}


.favorite-author-label {

    color: #94a3b8;

    font-size: 9px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: .4px;

}


/* =========================================================
   RATING
========================================================= */

.favorite-rating {

    position: relative;

    z-index: 2;

    display: flex;

    align-items: center;

    flex-wrap: wrap;

    gap: 5px;

    margin-bottom: auto;

}


.favorite-rating-value {

    color: #f97316;

    font-size: 13px;

    font-weight: 700;

}


.favorite-rating-text {

    color: #f97316;

    font-size: 12px;

}


.favorite-review-count {

    color: #94a3b8;

    font-size: 9px;

}


/* =========================================================
   BOOK ACTIONS
========================================================= */

.favorite-actions {

    position: relative;

    z-index: 3;

    display: grid;

    grid-template-columns:
        1fr 1fr;

    gap: 7px;

    margin-top: 17px;

}


.favorite-action {

    min-height: 34px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 5px;

    padding: 0 8px;

    border-radius: 7px;

    font-size: 9px;

    font-weight: 700;

    line-height: 34px;

    text-decoration: none !important;

    text-shadow: none !important;

    box-shadow: none !important;

}


/* View */

.favorite-view {

    color: #ffffff !important;

    background: #475569 !important;

    border: none !important;

}


.favorite-view:hover {

    color: #ffffff !important;

    background: #334155 !important;

}


/* Remove */

.favorite-remove {

    color: #ffffff !important;

    background: #dc2626 !important;

    border: none !important;

}


.favorite-remove:hover {

    color: #ffffff !important;

    background: #b91c1c !important;

}


/* =========================================================
   EMPTY STATE
========================================================= */

.favourites-empty {

    padding: 65px 20px;

    text-align: center;

}


.favourites-empty-icon {

    width: 64px;

    height: 64px;

    display: flex;

    align-items: center;

    justify-content: center;

    margin: 0 auto 16px;

    color: #f97316;

    background: #fff4e8;

    border-radius: 14px;

    font-size: 26px;

}


.favourites-empty h3 {

    margin: 0 0 7px;

    color: #182230;

    font-size: 20px;

    font-weight: 700;

}


.favourites-empty p {

    margin: 0 0 20px;

    color: #667085;

    font-size: 11px;

    line-height: 1.6;

}


.browse-books-button {

    min-height: 38px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    padding: 0 14px;

    color: #ffffff !important;

    background: #f97316 !important;

    border: none !important;

    border-radius: 8px;

    font-size: 10px;

    font-weight: 700;

    line-height: 38px;

    text-decoration: none !important;

}


.browse-books-button:hover {

    color: #ffffff !important;

    background: #ea580c !important;

}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 1000px) {

    .favourites-page {

        width: 95%;

    }


    .favourites-grid {

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

    }


    .favourites-title {

        font-size: 26px;

    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 767px) {

    body {

        padding-top: 60px !important;

    }


    .favourites-page {

        width: 92%;

        margin: 17px auto 40px;

    }


    .favourites-header {

        padding: 21px 18px;

        border-radius: 13px;

    }


    .favourites-title {

        font-size: 21px;

    }


    .favourites-subtitle {

        font-size: 10px;

    }


    .favourites-count {

        position: static;

        transform: none;

        width: fit-content;

        min-width: 50px;

        margin-top: 12px;

        display: flex;

    }


    .favourites-grid {

        grid-template-columns: 1fr;

        gap: 12px;

        padding: 12px;

    }


    .favorite-book-card {

        min-height: 220px;

        padding: 17px;

    }


    .favorite-book-title {

        font-size: 16px;

    }


}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .favourites-page {

        width: 94%;

    }


    .favourites-title {

        font-size: 19px;

    }


    .favorite-actions {

        grid-template-columns: 1fr;

    }


    .favorite-action {

        width: 100%;

    }

}


/* =========================================================
   PRINT
========================================================= */

@media print {

    .student-navbar {

        display: none !important;

    }


    body {

        padding: 0 !important;

        background: #ffffff !important;

    }


    .favourites-page {

        width: 100% !important;

        max-width: none !important;

        margin: 0 !important;

    }


    .favourites-header,
    .favourites-content-card,
    .favorite-book-card {

        box-shadow: none !important;

    }

}

</style>


</head>


<body>


<!-- =========================================================
     STUDENT NAVBAR
========================================================= -->

<?php

include('navbar.php');

?>


<!-- =========================================================
     FAVOURITES PAGE
========================================================= -->

<div class="favourites-page">


    <!-- =====================================================
         PAGE HEADER
    ====================================================== -->

    <section class="favourites-header">


        <div class="favourites-header-content">


            <h1 class="favourites-title">

                <i class="icon-star"></i>

                Favourite Books

            </h1>


            <p class="favourites-subtitle">

                Your saved books are collected here
                for quick access to details, ratings
                and reviews.

            </p>


            <div class="favourites-count">

                <strong>

                    <?php

                    echo $total_favourites;

                    ?>

                </strong>


                <span>

                    Saved Books

                </span>


            </div>


        </div>


    </section>



    <!-- =====================================================
         CONTENT
    ====================================================== -->

    <section class="favourites-content-card">


        <div class="favourites-card-heading">

            <i class="icon-star"></i>

            Your Favourite Collection

        </div>


        <?php

        if (
            $total_favourites > 0
        ) {

        ?>


            <!-- =================================================
                 BOOK GRID
            ================================================== -->

            <div class="favourites-grid">


            <?php


            while (
                $b =
                mysqli_fetch_assoc(
                    $q
                )
            ) {


                $book_id =
                    intval(
                        $b['book_id']
                    );


                $rating =
                    floatval(
                        $b['avg_rating']
                    );


                $reviews =
                    intval(
                        $b['total_reviews']
                    );

            ?>


                <!-- =============================================
                     BOOK CARD
                ============================================== -->

                <article
                    class="favorite-book-card"
                >


                    <!-- TOP -->

                    <div
                        class="
                            favorite-book-top
                        "
                    >


                        <div
                            class="
                                favorite-book-icon
                            "
                        >

                            <i
                                class="icon-book"
                            ></i>

                        </div>


                        <div
                            class="
                                favorite-star
                            "
                            title="Favourite"
                        >

                            ★

                        </div>


                    </div>



                    <!-- TITLE -->

                    <a
                        href="book_details.php?id=<?php
                            echo $book_id;
                        ?>"
                        class="
                            favorite-book-title
                        "
                    >

                        <?php

                        echo htmlspecialchars(
                            $b['book_title']
                        );

                        ?>

                    </a>



                    <!-- AUTHOR -->

                    <div
                        class="
                            favorite-author
                        "
                    >


                        <span
                            class="
                                favorite-author-label
                            "
                        >

                            Author

                        </span>


                        <br>


                        <?php

                        echo htmlspecialchars(
                            $b['author']
                        );

                        ?>


                    </div>



                    <!-- RATING -->

                    <div
                        class="
                            favorite-rating
                        "
                    >


                        <?php

                        if (
                            $rating > 0
                        ) {

                        ?>


                            <span
                                class="
                                    favorite-rating-value
                                "
                            >

                                <?php

                                echo number_format(
                                    $rating,
                                    1
                                );

                                ?>

                            </span>


                            <span
                                class="
                                    favorite-rating-text
                                "
                            >

                                ★

                            </span>


                        <?php

                        }

                        else {

                        ?>


                            <span
                                class="
                                    favorite-rating-value
                                "
                            >

                                No rating

                            </span>


                        <?php

                        }


                        ?>


                        <span
                            class="
                                favorite-review-count
                            "
                        >

                            <?php

                            echo $reviews;

                            ?>

                            review(s)

                        </span>


                    </div>



                    <!-- ACTIONS -->

                    <div
                        class="
                            favorite-actions
                        "
                    >


                        <!-- VIEW -->

                        <a
                            href="book_details.php?id=<?php
                                echo $book_id;
                            ?>"
                            class="
                                favorite-action
                                favorite-view
                            "
                        >

                            <i
                                class="icon-info-sign"
                            ></i>

                            View Details

                        </a>



                        <!-- REMOVE -->

                        <a
                            href="favorite.php?id=<?php
                                echo $book_id;
                            ?>&return=favourites.php"
                            class="
                                favorite-action
                                favorite-remove
                            "
                            onclick="
                                return confirm(
                                    'Remove this book from your favourites?'
                                );
                            "
                        >

                            <i
                                class="icon-star"
                            ></i>

                            Remove

                        </a>


                    </div>


                </article>


            <?php

            }


            ?>


            </div>


        <?php

        }

        else {

        ?>


            <!-- =================================================
                 EMPTY STATE
            ================================================== -->

            <div class="favourites-empty">


                <div
                    class="
                        favourites-empty-icon
                    "
                >

                    <i
                        class="icon-star"
                    ></i>

                </div>


                <h3>

                    No Favourite Books Yet

                </h3>


                <p>

                    You haven't saved any books
                    to your favourites.

                    Open the Available Books page
                    and click the ☆ icon to save a book.

                </p>


                <a
                    href="books.php"
                    class="browse-books-button"
                >

                    <i
                        class="icon-book"
                    ></i>

                    Browse Books

                </a>


            </div>


        <?php

        }


        ?>


    </section>


</div>


</body>

</html>