<?php

include('session.php');
include('../librarian/dbcon.php');
include('feature_bootstrap.php');


/* =========================================================
   BOOK
========================================================= */

$book_id = intval(
    $_GET['id'] ?? 0
);

if ($book_id <= 0) {

    header('Location: books.php');
    exit();

}


$bookq = mysqli_query(
    $conn,
    "SELECT *
     FROM book
     WHERE book_id='$book_id'
     LIMIT 1"
);


if (!$bookq) {

    die(
        'Book Query Error: ' .
        mysqli_error($conn)
    );

}


$book = mysqli_fetch_assoc(
    $bookq
);


if (!$book) {

    header('Location: books.php');
    exit();

}


/* =========================================================
   RATING SUMMARY
========================================================= */

$avgq = mysqli_query(
    $conn,
    "SELECT
        ROUND(AVG(rating),1) AS avg_rating,
        COUNT(*) AS total_reviews
     FROM library_reviews
     WHERE book_id='$book_id'"
);


if (!$avgq) {

    die(
        'Rating Query Error: ' .
        mysqli_error($conn)
    );

}


$avg = mysqli_fetch_assoc(
    $avgq
);


$average_rating = floatval(
    $avg['avg_rating'] ?? 0
);


$total_reviews = intval(
    $avg['total_reviews'] ?? 0
);


/* =========================================================
   REVIEWS
========================================================= */

$reviews = mysqli_query(
    $conn,
    "SELECT
        r.*,
        m.firstname,
        m.lastname
     FROM library_reviews r
     LEFT JOIN member m
        ON m.member_id=r.member_id
     WHERE r.book_id='$book_id'
     ORDER BY r.created_at DESC"
);


if (!$reviews) {

    die(
        'Review Query Error: ' .
        mysqli_error($conn)
    );

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>

        <?php
        echo htmlspecialchars(
            $book['book_title']
        );
        ?>

        | Reviews | UIU Library

    </title>


    <!-- Bootstrap -->

    <link
        href="../css/bootstrap.css"
        rel="stylesheet"
    >

    <link
        href="../css/bootstrap-responsive.css"
        rel="stylesheet"
    >

    <link
        href="../css/style.css"
        rel="stylesheet"
    >


<style>

/* =========================================================
   UIU LIBRARY
   BOOK REVIEWS
   MINIMAL + MODERN + PROFESSIONAL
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

    padding-top: 68px !important;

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

.review-page {

    width: 92%;

    max-width: 1050px;

    margin: 25px auto 50px;

}


/* =========================================================
   MAIN CARD
========================================================= */

.review-card {

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 14px;

    box-shadow:
        0 7px 24px
        rgba(15,23,42,.055);

    overflow: hidden;

}


/* =========================================================
   HEADER
========================================================= */

.review-header {

    position: relative;

    padding: 25px 28px;

    border-bottom: 1px solid #e5e7eb;

    background: #ffffff;

}


.review-header::before {

    content: "";

    position: absolute;

    left: 0;

    top: 0;

    bottom: 0;

    width: 5px;

    background: #f97316;

}


.review-title {

    margin: 0 0 7px;

    padding-left: 3px;

    color: #182230;

    font-size: 27px;

    font-weight: 750;

    line-height: 1.3;

    letter-spacing: -.4px;

}


.review-title i {

    margin-right: 8px;

    color: #f97316;

}


.review-author {

    margin: 0;

    padding-left: 3px;

    color: #667085;

    font-size: 13px;

    line-height: 1.6;

}


.review-author strong {

    color: #344054;

}


/* =========================================================
   CONTENT
========================================================= */

.review-content {

    padding: 24px 28px 27px;

}


/* =========================================================
   RATING SUMMARY
========================================================= */

.rating-summary {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    margin-bottom: 25px;

    padding: 18px 20px;

    background: #fffaf5;

    border: 1px solid #fed7aa;

    border-radius: 11px;

}


.rating-main {

    display: flex;

    align-items: center;

    gap: 14px;

}


.rating-number {

    color: #182230;

    font-size: 30px;

    font-weight: 750;

    line-height: 1;

}


.rating-stars {

    color: #f97316;

    font-size: 19px;

    letter-spacing: 1px;

    line-height: 1.2;

}


.rating-label {

    margin-top: 4px;

    color: #667085;

    font-size: 11px;

}


.rating-count {

    color: #7a8699;

    font-size: 12px;

    white-space: nowrap;

}


/* =========================================================
   SECTION TITLE
========================================================= */

.reviews-heading {

    display: flex;

    align-items: center;

    gap: 8px;

    margin: 0 0 14px;

    padding-bottom: 11px;

    color: #182230;

    border-bottom: 1px solid #e5e7eb;

    font-size: 17px;

    font-weight: 700;

}


.reviews-heading i {

    color: #f97316;

}


/* =========================================================
   REVIEW ITEM
========================================================= */

.review-item {

    padding: 18px 0;

    border-bottom: 1px solid #e5e7eb;

}


.review-item:last-child {

    border-bottom: none;

}


/* =========================================================
   REVIEW TOP
========================================================= */

.review-top {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    margin-bottom: 8px;

}


.review-user {

    color: #182230;

    font-size: 13px;

    font-weight: 700;

}


.review-date {

    color: #98a2b3;

    font-size: 10px;

    white-space: nowrap;

}


.review-stars {

    margin-bottom: 8px;

    color: #f97316;

    font-size: 15px;

    letter-spacing: 1px;

}


.review-text {

    margin: 0;

    color: #596579;

    font-size: 12px;

    line-height: 1.75;

    word-break: break-word;

}


/* =========================================================
   EMPTY REVIEWS
========================================================= */

.no-reviews {

    padding: 38px 20px;

    text-align: center;

    background: #f8fafc;

    border: 1px solid #e5e7eb;

    border-radius: 10px;

}


.no-reviews-icon {

    width: 48px;

    height: 48px;

    display: flex;

    align-items: center;

    justify-content: center;

    margin: 0 auto 11px;

    color: #f97316;

    background: #fff4e8;

    border-radius: 10px;

    font-size: 20px;

}


.no-reviews h3 {

    margin: 0 0 5px;

    color: #182230;

    font-size: 16px;

    font-weight: 700;

}


.no-reviews p {

    margin: 0;

    color: #7a8699;

    font-size: 11px;

}


/* =========================================================
   FOOTER ACTION
========================================================= */

.review-footer {

    margin-top: 21px;

    padding-top: 18px;

    border-top: 1px solid #e5e7eb;

}


.back-button {

    min-height: 39px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    padding: 0 14px;

    color: #475569 !important;

    background: #ffffff !important;

    border: 1px solid #cbd5e1 !important;

    border-radius: 7px !important;

    font-size: 11px;

    font-weight: 600;

    line-height: 37px;

    text-decoration: none !important;

}


.back-button:hover {

    color: #182230 !important;

    background: #f8fafc !important;

    border-color: #94a3b8 !important;

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 767px) {

    body {

        padding-top: 60px !important;

    }


    .review-page {

        width: 92%;

        margin: 18px auto 40px;

    }


    .review-header {

        padding: 21px 19px;

    }


    .review-title {

        font-size: 22px;

    }


    .review-author {

        font-size: 11px;

    }


    .review-content {

        padding: 19px;

    }


    .rating-summary {

        display: block;

        padding: 16px;

    }


    .rating-main {

        align-items: flex-start;

        margin-bottom: 8px;

    }


    .rating-number {

        font-size: 27px;

    }


    .rating-count {

        font-size: 10px;

    }


    .reviews-heading {

        font-size: 15px;

    }


    .review-top {

        align-items: flex-start;

        flex-direction: column;

        gap: 3px;

    }


    .review-user {

        font-size: 12px;

    }


    .review-text {

        font-size: 11px;

    }


    .back-button {

        width: 100%;

    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .review-page {

        width: 94%;

    }


    .review-title {

        font-size: 20px;

    }


    .rating-stars {

        font-size: 17px;

    }

}


/* =========================================================
   PRINT
========================================================= */

@media print {

    .student-navbar,
    .review-footer {

        display: none !important;

    }


    body {

        padding: 0 !important;

        background: #ffffff !important;

    }


    .review-page {

        width: 100% !important;

        max-width: none !important;

        margin: 0 !important;

    }


    .review-card {

        border: 1px solid #dddddd !important;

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
     REVIEW PAGE
========================================================= -->

<div class="review-page">


    <section class="review-card">


        <!-- =================================================
             HEADER
        ================================================== -->

        <header class="review-header">


            <h1 class="review-title">

                <i class="icon-book"></i>

                <?php

                echo htmlspecialchars(
                    $book['book_title']
                );

                ?>

            </h1>


            <p class="review-author">

                <strong>
                    Author:
                </strong>

                <?php

                echo htmlspecialchars(
                    $book['author']
                );

                ?>

            </p>


        </header>



        <!-- =================================================
             CONTENT
        ================================================== -->

        <div class="review-content">


            <!-- =================================================
                 RATING SUMMARY
            ================================================== -->

            <div class="rating-summary">


                <div class="rating-main">


                    <div>

                        <div class="rating-number">

                            <?php

                            echo number_format(
                                $average_rating,
                                1
                            );

                            ?>

                        </div>


                        <div class="rating-label">

                            Average Rating

                        </div>

                    </div>


                    <div>

                        <div class="rating-stars">

                            <?php

                            $rounded_rating =
                                intval(
                                    round(
                                        $average_rating
                                    )
                                );


                            echo str_repeat(
                                '★',
                                $rounded_rating
                            );


                            echo str_repeat(
                                '☆',
                                5 - $rounded_rating
                            );

                            ?>

                        </div>


                        <div class="rating-count">

                            Based on
                            <?php

                            echo $total_reviews;

                            ?>
                            review(s)

                        </div>

                    </div>


                </div>


                <div class="rating-count">

                    Student Reviews

                </div>


            </div>



            <!-- =================================================
                 REVIEWS
            ================================================== -->

            <h2 class="reviews-heading">

                <i class="icon-comments"></i>

                Student Reviews

            </h2>


            <?php

            if (
                mysqli_num_rows($reviews) > 0
            ) {

            ?>


                <div class="reviews-list">


                    <?php

                    while (
                        $r =
                        mysqli_fetch_assoc(
                            $reviews
                        )
                    ) {


                        $review_name =
                            trim(
                                ($r['firstname'] ?? '') .
                                ' ' .
                                ($r['lastname'] ?? '')
                            );


                        if (
                            $review_name === ''
                        ) {

                            $review_name =
                                'Student';

                        }


                        $review_rating =
                            max(
                                0,
                                min(
                                    5,
                                    intval(
                                        $r['rating']
                                    )
                                )
                            );

                    ?>


                        <article class="review-item">


                            <div class="review-top">


                                <div class="review-user">

                                    <i class="icon-user"></i>

                                    &nbsp;

                                    <?php

                                    echo htmlspecialchars(
                                        $review_name
                                    );

                                    ?>

                                </div>


                                <div class="review-date">

                                    <?php

                                    echo htmlspecialchars(
                                        $r['created_at']
                                    );

                                    ?>

                                </div>


                            </div>


                            <div class="review-stars">

                                <?php

                                echo str_repeat(
                                    '★',
                                    $review_rating
                                );


                                echo str_repeat(
                                    '☆',
                                    5 - $review_rating
                                );

                                ?>

                            </div>


                            <p class="review-text">

                                <?php

                                echo nl2br(
                                    htmlspecialchars(
                                        $r['review']
                                    )
                                );

                                ?>

                            </p>


                        </article>


                    <?php

                    }

                    ?>


                </div>


            <?php

            }

            else {

            ?>


                <div class="no-reviews">


                    <div
                        class="
                            no-reviews-icon
                        "
                    >

                        <i class="icon-comments"></i>

                    </div>


                    <h3>

                        No Reviews Yet

                    </h3>


                    <p>

                        This book has not received
                        any student reviews yet.

                    </p>


                </div>


            <?php

            }

            ?>


            <!-- =================================================
                 BACK
            ================================================== -->

            <div class="review-footer">


                <a
                    href="book_details.php?id=<?php
                        echo $book_id;
                    ?>"
                    class="back-button"
                >

                    <i class="icon-arrow-left"></i>

                    Back to Book Details

                </a>


            </div>


        </div>


    </section>


</div>


</body>

</html>