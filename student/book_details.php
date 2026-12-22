<?php

include('session.php');
include('../librarian/dbcon.php');
include('feature_bootstrap.php');


/* =========================================================
   BOOK ID
========================================================= */

$book_id =
    intval(
        $_GET['id'] ?? 0
    );


if ($book_id <= 0) {

    header('Location: books.php');

    exit();

}


/* =========================================================
   BOOK INFORMATION
========================================================= */

$bookq = mysqli_query(
    $conn,
    "SELECT
        book.*,
        category.classname
     FROM book
     LEFT JOIN category
        ON book.category_id = category.category_id
     WHERE book.book_id='$book_id'
     LIMIT 1"
);


if (!$bookq) {

    die(
        'Book Query Error: ' .
        mysqli_error($conn)
    );

}


$book =
    mysqli_fetch_assoc(
        $bookq
    );


if (!$book) {

    header('Location: books.php');

    exit();

}


/* =========================================================
   STUDENT MEMBER
========================================================= */

$member_id =
    intval(
        $_SESSION['student_member_id'] ?? 0
    );


/* =========================================================
   WAITLIST FLASH MESSAGE
   (set by join_waitlist.php / leave_waitlist.php on redirect)
========================================================= */

$flash_message = '';

$flash_type = '';

if (isset($_GET['joined'])) {

    $flash_message = 'You have joined the waitlist for this book. We will notify you when a copy is free.';

    $flash_type = 'success';

} elseif (isset($_GET['joinerror'])) {

    $flash_message = $_GET['joinerror'];

    $flash_type = 'error';

} elseif (isset($_GET['left'])) {

    $flash_message = 'You have left the waitlist for this book.';

    $flash_type = 'success';

} elseif (isset($_GET['leaveerror'])) {

    $flash_message = 'Could not update your waitlist entry. Please try again.';

    $flash_type = 'error';

}


/* =========================================================
   FAVOURITE
========================================================= */

$fq = mysqli_query(
    $conn,
    "SELECT favorite_id
     FROM library_favorites
     WHERE member_id='$member_id'
     AND book_id='$book_id'
     LIMIT 1"
);


$favorite =
    (
        $fq &&
        mysqli_num_rows($fq) > 0
    );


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


$avg =
    mysqli_fetch_assoc(
        $avgq
    );


$average_rating =
    floatval(
        $avg['avg_rating'] ?? 0
    );


$total_reviews =
    intval(
        $avg['total_reviews'] ?? 0
    );


/* =========================================================
   RECENT REVIEWS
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
     ORDER BY r.created_at DESC
     LIMIT 5"
);


if (!$reviews) {

    die(
        'Review Query Error: ' .
        mysqli_error($conn)
    );

}


/* =========================================================
   AVAILABILITY
========================================================= */

$activeq = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS c
     FROM borrowdetails
     WHERE book_id='$book_id'
     AND LOWER(TRIM(borrow_status))
     IN (
        'pending',
        'borrowed',
        'return_requested'
     )"
);


if (!$activeq) {

    die(
        'Availability Query Error: ' .
        mysqli_error($conn)
    );

}


$active =
    intval(
        mysqli_fetch_assoc(
            $activeq
        )['c']
    );


/* =========================================================
   RESERVATION / WAITLIST QUEUE
   A copy currently being held for another student (a 'ready'
   reservation) is not free for anyone else to request, so it
   is excluded from availability the same way an active loan
   is. See includes/library_features.php.
========================================================= */

if (function_exists('library_reservation_process_expired')) {

    library_reservation_process_expired($conn);

}

$available = function_exists('library_reservation_available_copies')
    ? library_reservation_available_copies($conn, $book_id)
    : max(0, intval($book['book_copies']) - $active);

$my_reservation = function_exists('library_reservation_get_active')
    ? library_reservation_get_active($conn, $book_id, $member_id)
    : null;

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

        | UIU Library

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
   UIU LIBRARY
   BOOK DETAILS
   MODERN • MINIMAL • PROFESSIONAL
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

.book-details-page {

    width: 92%;

    max-width: 1120px;

    margin: 25px auto 50px;

}


/* =========================================================
   MAIN CARD
========================================================= */

.book-details-card {

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 14px;

    box-shadow:
        0 8px 28px
        rgba(15,23,42,.055);

    overflow: hidden;

}


/* =========================================================
   BOOK HEADER
========================================================= */

.book-details-header {

    position: relative;

    padding: 27px 30px;

    border-bottom: 1px solid #e5e7eb;

    background: #ffffff;

}


.book-details-header::before {

    content: "";

    position: absolute;

    top: 0;

    left: 0;

    bottom: 0;

    width: 6px;

    background: #f97316;

}


.book-details-header h1 {

    margin: 0 0 7px;

    padding-left: 2px;

    color: #182230;

    font-size: 28px;

    font-weight: 750;

    line-height: 1.3;

    letter-spacing: -.4px;

}


.book-details-header h1 i {

    margin-right: 8px;

    color: #f97316;

}


.book-details-header p {

    margin: 0;

    padding-left: 2px;

    color: #667085;

    font-size: 13px;

    line-height: 1.6;

}


/* =========================================================
   CONTENT
========================================================= */

.book-details-content {

    padding: 25px 30px 30px;

}


/* =========================================================
   TOP CONTENT
========================================================= */

.book-main-information {

    display: grid;

    grid-template-columns:
        minmax(0, 1fr)
        205px;

    gap: 20px;

    margin-bottom: 25px;

    align-items: stretch;

}


/* =========================================================
   INFORMATION
========================================================= */

.book-information-section {

    min-width: 0;

}


.book-information-title {

    margin: 0 0 17px;

    color: #182230;

    font-size: 17px;

    font-weight: 700;

}


.book-information-title i {

    margin-right: 7px;

    color: #f97316;

}


/* =========================================================
   INFORMATION GRID
========================================================= */

.book-info-grid {

    display: grid;

    grid-template-columns:
        repeat(2,minmax(0,1fr));

    gap: 10px;

}


.book-info-item {

    min-width: 0;

    padding: 13px 14px;

    background: #f8fafc;

    border: 1px solid #e5e7eb;

    border-radius: 8px;

}


.book-info-label {

    margin-bottom: 5px;

    color: #7a8699;

    font-size: 9px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: .45px;

}


.book-info-value {

    color: #344054;

    font-size: 12px;

    font-weight: 600;

    line-height: 1.5;

    overflow-wrap: anywhere;

}


.book-info-value.book-name {

    color: #ea580c;

    font-size: 13px;

}


/* =========================================================
   AVAILABILITY PANEL
========================================================= */

.book-availability-panel {

    width: 205px;

    min-width: 205px;

    min-height: 175px;

    padding: 19px 15px;

    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    background: #fffaf5;

    border: 1px solid #fed7aa;

    border-radius: 11px;

    text-align: center;

}


.book-availability-title {

    margin: 0 0 11px;

    color: #182230;

    font-size: 14px;

    font-weight: 700;

    line-height: 1.3;

}


.book-availability-number {

    margin: 0;

    color: #182230;

    font-size: 34px;

    font-weight: 750;

    line-height: 1;

}


.book-availability-label {

    margin-top: 6px;

    color: #667085;

    font-size: 10px;

    line-height: 1.4;

}


.available-badge {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 5px;

    margin-top: 12px;

    padding: 5px 9px;

    color: #166534;

    background: #dcfce7;

    border: 1px solid #bbf7d0;

    border-radius: 14px;

    font-size: 9px;

    font-weight: 700;

    line-height: 1.3;

}


.unavailable-badge {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 5px;

    margin-top: 12px;

    padding: 5px 9px;

    color: #991b1b;

    background: #fee2e2;

    border: 1px solid #fecaca;

    border-radius: 14px;

    font-size: 9px;

    font-weight: 700;

    line-height: 1.3;

}


/* =========================================================
   RATING SUMMARY
========================================================= */

.book-rating-summary {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    margin-bottom: 24px;

    padding: 17px 19px;

    background: #f8fafc;

    border: 1px solid #e2e8f0;

    border-radius: 10px;

}


.book-rating-left {

    display: flex;

    align-items: center;

    gap: 13px;

}


.book-rating-number {

    color: #182230;

    font-size: 28px;

    font-weight: 750;

    line-height: 1;

}


.book-rating-stars {

    color: #f97316;

    font-size: 18px;

    letter-spacing: 1px;

    line-height: 1.2;

}


.book-rating-caption {

    margin-top: 4px;

    color: #7a8699;

    font-size: 10px;

}


.book-review-total {

    color: #667085;

    font-size: 11px;

}


/* =========================================================
   ACTIONS
========================================================= */

.book-details-actions {

    display: flex;

    align-items: center;

    gap: 8px;

    flex-wrap: wrap;

    margin-bottom: 25px;

}


.book-action-button {

    min-height: 40px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    padding: 0 14px;

    border-radius: 7px !important;

    font-size: 11px;

    font-weight: 700;

    line-height: 40px;

    text-decoration: none !important;

    text-shadow: none !important;

    box-shadow: none !important;

}


/* =========================================================
   FAVOURITE
========================================================= */

.book-favourite-button {

    color: #ea580c !important;

    background: #fff7ed !important;

    border: 1px solid #fed7aa !important;

}


.book-favourite-button:hover {

    color: #c2410c !important;

    background: #ffedd5 !important;

}


/* =========================================================
   BORROW
========================================================= */

.book-borrow-button {

    color: #ffffff !important;

    background: #059669 !important;

    border: none !important;

}


.book-borrow-button:hover {

    color: #ffffff !important;

    background: #047857 !important;

}


/* =========================================================
   BACK
========================================================= */

.book-back-button {

    color: #475569 !important;

    background: #ffffff !important;

    border: 1px solid #cbd5e1 !important;

}


.book-back-button:hover {

    color: #182230 !important;

    background: #f8fafc !important;

}


/* =========================================================
   WAITLIST
========================================================= */

.book-waitlist-button {

    color: #ffffff !important;

    background: #f97316 !important;

    border: none !important;

}


.book-waitlist-button:hover {

    color: #ffffff !important;

    background: #ea580c !important;

}


.book-waitlist-leave-button {

    color: #7f1d1d !important;

    background: #fef2f2 !important;

    border: 1px solid #fecaca !important;

}


.book-waitlist-leave-button:hover {

    color: #7f1d1d !important;

    background: #fee2e2 !important;

}


.book-waitlist-status {

    margin-top: 12px;

    padding-top: 12px;

    border-top: 1px dashed #e2e8f0;

}


.book-waitlist-status p {

    margin: 0;

    display: flex;

    align-items: center;

    gap: 6px;

    font-size: 11px;

    font-weight: 600;

    line-height: 1.5;

}


.book-waitlist-ready { color: #166534; }

.book-waitlist-waiting { color: #9a3412; }

.book-waitlist-hint { color: #667085; font-weight: 500 !important; }


/* =========================================================
   FLASH MESSAGE
========================================================= */

.book-flash-message {

    margin-bottom: 16px;

    padding: 13px 16px;

    border-radius: 10px;

    font-size: 13px;

    font-weight: 600;

    line-height: 1.5;

}


.book-flash-success {

    color: #14532d;

    background: #f0fdf4;

    border: 1px solid #bbf7d0;

}


.book-flash-error {

    color: #7f1d1d;

    background: #fef2f2;

    border: 1px solid #fecaca;

}


/* =========================================================
   REVIEWS SECTION
========================================================= */

.book-reviews-section {

    padding-top: 22px;

    border-top: 1px solid #e5e7eb;

}


.book-reviews-heading {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 12px;

    margin-bottom: 14px;

}


.book-reviews-heading h2 {

    margin: 0;

    color: #182230;

    font-size: 17px;

    font-weight: 700;

}


.book-reviews-heading h2 i {

    margin-right: 7px;

    color: #f97316;

}


.view-all-reviews {

    color: #2563eb !important;

    font-size: 10px;

    font-weight: 700;

    text-decoration: none !important;

}


.view-all-reviews:hover {

    color: #1d4ed8 !important;

    text-decoration: underline !important;

}


/* =========================================================
   REVIEW
========================================================= */

.book-review-item {

    padding: 16px 0;

    border-bottom: 1px solid #e5e7eb;

}


.book-review-item:last-child {

    border-bottom: none;

}


.book-review-top {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 12px;

    margin-bottom: 7px;

}


.book-review-user {

    color: #344054;

    font-size: 12px;

    font-weight: 700;

}


.book-review-date {

    color: #98a2b3;

    font-size: 9px;

    white-space: nowrap;

}


.book-review-stars {

    margin-bottom: 7px;

    color: #f97316;

    font-size: 13px;

    letter-spacing: 1px;

}


.book-review-text {

    margin: 0;

    color: #596579;

    font-size: 11px;

    line-height: 1.7;

}


/* =========================================================
   EMPTY REVIEW
========================================================= */

.book-no-reviews {

    padding: 30px 18px;

    text-align: center;

    background: #f8fafc;

    border: 1px solid #e5e7eb;

    border-radius: 9px;

}


.book-no-reviews i {

    display: block;

    margin-bottom: 8px;

    color: #f97316;

    font-size: 24px;

}


.book-no-reviews p {

    margin: 0;

    color: #7a8699;

    font-size: 11px;

}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 850px) {

    .book-details-page {

        width: 94%;

    }


    .book-main-information {

        grid-template-columns: 1fr;

    }


    .book-availability-panel {

        width: 100%;

        min-width: 0;

        min-height: 150px;

    }


    .book-availability-number {

        display: inline-block;

        margin-right: 7px;

    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 767px) {

    body {

        padding-top: 60px !important;

    }


    .book-details-page {

        width: 92%;

        margin: 18px auto 40px;

    }


    .book-details-header {

        padding: 21px 18px;

    }


    .book-details-header h1 {

        font-size: 22px;

    }


    .book-details-header p {

        font-size: 11px;

    }


    .book-details-content {

        padding: 19px;

    }


    .book-info-grid {

        grid-template-columns: 1fr;

    }


    .book-rating-summary {

        display: block;

    }


    .book-rating-left {

        margin-bottom: 7px;

    }


    .book-details-actions {

        flex-direction: column;

        align-items: stretch;

    }


    .book-action-button {

        width: 100%;

    }


    .book-reviews-heading {

        align-items: flex-start;

        flex-direction: column;

    }


    .view-all-reviews {

        align-self: flex-start;

    }


    .book-review-top {

        align-items: flex-start;

        flex-direction: column;

        gap: 3px;

    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .book-details-page {

        width: 94%;

    }


    .book-details-header h1 {

        font-size: 20px;

    }


    .book-rating-number {

        font-size: 25px;

    }


    .book-rating-stars {

        font-size: 16px;

    }

}


/* =========================================================
   PRINT
========================================================= */

@media print {

    .student-navbar,
    .book-details-actions,
    .view-all-reviews {

        display: none !important;

    }


    body {

        padding: 0 !important;

        background: #ffffff !important;

    }


    .book-details-page {

        width: 100% !important;

        max-width: none !important;

        margin: 0 !important;

    }


    .book-details-card {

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
     BOOK DETAILS
========================================================= -->

<div class="book-details-page">


    <?php if ($flash_message !== ''): ?>

        <div class="book-flash-message book-flash-<?php echo htmlspecialchars($flash_type); ?>">

            <?php echo htmlspecialchars($flash_message); ?>

        </div>

    <?php endif; ?>


    <section class="book-details-card">


        <!-- =================================================
             HEADER
        ================================================== -->

        <header class="book-details-header">


            <h1>

                <i class="icon-book"></i>

                <?php

                echo htmlspecialchars(
                    $book['book_title']
                );

                ?>

            </h1>


            <p>

                View book information,
                availability and student reviews.

            </p>


        </header>



        <div class="book-details-content">


            <!-- =================================================
                 MAIN INFORMATION
            ================================================== -->

            <div class="book-main-information">


                <!-- BOOK INFORMATION -->

                <section
                    class="
                        book-information-section
                    "
                >


                    <h2
                        class="
                            book-information-title
                        "
                    >

                        <i class="icon-info-sign"></i>

                        Book Information

                    </h2>


                    <div
                        class="
                            book-info-grid
                        "
                    >


                        <!-- TITLE -->

                        <div
                            class="
                                book-info-item
                            "
                        >

                            <div
                                class="
                                    book-info-label
                                "
                            >

                                Book Title

                            </div>


                            <div
                                class="
                                    book-info-value
                                    book-name
                                "
                            >

                                <?php

                                echo htmlspecialchars(
                                    $book['book_title']
                                );

                                ?>

                            </div>

                        </div>



                        <!-- AUTHOR -->

                        <div
                            class="
                                book-info-item
                            "
                        >

                            <div
                                class="
                                    book-info-label
                                "
                            >

                                Author

                            </div>


                            <div
                                class="
                                    book-info-value
                                "
                            >

                                <?php

                                echo htmlspecialchars(
                                    $book['author']
                                );

                                ?>

                            </div>

                        </div>



                        <!-- ISBN -->

                        <div
                            class="
                                book-info-item
                            "
                        >

                            <div
                                class="
                                    book-info-label
                                "
                            >

                                ISBN

                            </div>


                            <div
                                class="
                                    book-info-value
                                "
                            >

                                <?php

                                echo htmlspecialchars(
                                    $book['isbn']
                                );

                                ?>

                            </div>

                        </div>



                        <!-- CATEGORY -->

                        <div
                            class="
                                book-info-item
                            "
                        >

                            <div
                                class="
                                    book-info-label
                                "
                            >

                                Category

                            </div>


                            <div
                                class="
                                    book-info-value
                                "
                            >

                                <?php

                                echo htmlspecialchars(
                                    $book['classname']
                                    ?? 'Not specified'
                                );

                                ?>

                            </div>

                        </div>



                        <!-- PUBLISHER -->

                        <div
                            class="
                                book-info-item
                            "
                        >

                            <div
                                class="
                                    book-info-label
                                "
                            >

                                Publisher

                            </div>


                            <div
                                class="
                                    book-info-value
                                "
                            >

                                <?php

                                echo htmlspecialchars(
                                    $book['publisher_name']
                                );

                                ?>

                            </div>

                        </div>



                        <!-- PUBLICATION -->

                        <div
                            class="
                                book-info-item
                            "
                        >

                            <div
                                class="
                                    book-info-label
                                "
                            >

                                Publication

                            </div>


                            <div
                                class="
                                    book-info-value
                                "
                            >

                                <?php

                                echo htmlspecialchars(
                                    $book['book_pub']
                                    ?? 'Not specified'
                                );

                                ?>

                            </div>

                        </div>


                    </div>


                </section>



                <!-- =================================================
                     AVAILABILITY
                ================================================== -->

                <aside
                    class="
                        book-availability-panel
                    "
                >


                    <h2
                        class="
                            book-availability-title
                        "
                    >

                        Availability

                    </h2>


                    <div
                        class="
                            book-availability-number
                        "
                    >

                        <?php

                        echo $available;

                        ?>

                    </div>


                    <div
                        class="
                            book-availability-label
                        "
                    >

                        Copies Available

                    </div>


                    <?php

                    if ($available > 0) {

                    ?>


                        <span
                            class="
                                available-badge
                            "
                        >

                            <i class="icon-ok"></i>

                            Available

                        </span>


                    <?php

                    }
                    else {

                    ?>


                        <span
                            class="
                                unavailable-badge
                            "
                        >

                            <i class="icon-remove"></i>

                            Not Available

                        </span>


                    <?php

                    }

                    ?>


                    <?php if ($available <= 0): ?>

                        <div class="book-waitlist-status">

                            <?php if ($my_reservation && $my_reservation['status'] === 'ready'): ?>

                                <p class="book-waitlist-ready">
                                    <i class="icon-ok"></i>
                                    A copy is held for you. Request it by
                                    <?php echo date('j M, g:i A', strtotime($my_reservation['expires_at'])); ?>.
                                </p>

                            <?php elseif ($my_reservation && $my_reservation['status'] === 'waiting'): ?>

                                <p class="book-waitlist-waiting">
                                    <i class="icon-time"></i>
                                    You are #<?php echo intval($my_reservation['queue_position']); ?> on the waitlist.
                                </p>

                            <?php else: ?>

                                <p class="book-waitlist-hint">
                                    <i class="icon-time"></i>
                                    All copies are out. Join the waitlist to be notified when one is returned.
                                </p>

                            <?php endif; ?>

                        </div>

                    <?php endif; ?>


                </aside>


            </div>



            <!-- =================================================
                 RATING
            ================================================== -->

            <div
                class="
                    book-rating-summary
                "
            >


                <div
                    class="
                        book-rating-left
                    "
                >


                    <div
                        class="
                            book-rating-number
                        "
                    >

                        <?php

                        echo number_format(
                            $average_rating,
                            1
                        );

                        ?>

                    </div>


                    <div>


                        <div
                            class="
                                book-rating-stars
                            "
                        >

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


                        <div
                            class="
                                book-rating-caption
                            "
                        >

                            Average Student Rating

                        </div>


                    </div>


                </div>


                <div
                    class="
                        book-review-total
                    "
                >

                    <?php

                    echo $total_reviews;

                    ?>

                    review(s)

                </div>


            </div>



            <!-- =================================================
                 ACTIONS
            ================================================== -->

            <div
                class="
                    book-details-actions
                "
            >


                <!-- FAVOURITE -->

                <a
                    class="
                        book-action-button
                        book-favourite-button
                    "
                    href="favorite.php?id=<?php
                        echo $book_id;
                    ?>&return=<?php
                        echo urlencode(
                            'book_details.php?id=' .
                            $book_id
                        );
                    ?>"
                >

                    <i class="icon-star"></i>


                    <?php

                    echo $favorite

                        ? 'Remove from Favourites'

                        : 'Add to Favourites';

                    ?>

                </a>



                <!-- REQUEST / WAITLIST -->

                <?php

                if ($available > 0) {

                ?>


                    <a
                        class="
                            book-action-button
                            book-borrow-button
                        "
                        href="request_book.php?id=<?php
                            echo $book_id;
                        ?>"
                    >

                        <i class="icon-plus"></i>

                        Request to Borrow

                    </a>


                <?php

                }
                elseif ($my_reservation && $my_reservation['status'] === 'ready') {

                ?>


                    <a
                        class="
                            book-action-button
                            book-borrow-button
                        "
                        href="request_book.php?id=<?php
                            echo $book_id;
                        ?>"
                    >

                        <i class="icon-plus"></i>

                        Request to Borrow (Held for You)

                    </a>


                    <a
                        class="
                            book-action-button
                            book-waitlist-leave-button
                        "
                        href="leave_waitlist.php?id=<?php
                            echo intval($my_reservation['reservation_id']);
                        ?>&return=<?php
                            echo urlencode(
                                'book_details.php?id=' .
                                $book_id
                            );
                        ?>"
                        onclick="return confirm('Give up your held copy of this book?');"
                    >

                        <i class="icon-remove"></i>

                        Give Up Hold

                    </a>


                <?php

                }
                elseif ($my_reservation && $my_reservation['status'] === 'waiting') {

                ?>


                    <a
                        class="
                            book-action-button
                            book-waitlist-leave-button
                        "
                        href="leave_waitlist.php?id=<?php
                            echo intval($my_reservation['reservation_id']);
                        ?>&return=<?php
                            echo urlencode(
                                'book_details.php?id=' .
                                $book_id
                            );
                        ?>"
                        onclick="return confirm('Leave the waitlist for this book?');"
                    >

                        <i class="icon-remove"></i>

                        Leave Waitlist (#<?php
                            echo intval($my_reservation['queue_position']);
                        ?>)

                    </a>


                <?php

                }
                else {

                ?>


                    <a
                        class="
                            book-action-button
                            book-waitlist-button
                        "
                        href="join_waitlist.php?id=<?php
                            echo $book_id;
                        ?>&return=<?php
                            echo urlencode(
                                'book_details.php?id=' .
                                $book_id
                            );
                        ?>"
                        onclick="return confirm('Join the waitlist for this book? You will be notified when a copy is free.');"
                    >

                        <i class="icon-time"></i>

                        Join Waitlist

                    </a>


                <?php

                }

                ?>



                <!-- BACK -->

                <a
                    href="books.php"
                    class="
                        book-action-button
                        book-back-button
                    "
                >

                    <i class="icon-arrow-left"></i>

                    Back to Books

                </a>


            </div>



            <!-- =================================================
                 REVIEWS
            ================================================== -->

            <section
                class="
                    book-reviews-section
                "
            >


                <div
                    class="
                        book-reviews-heading
                    "
                >


                    <h2>

                        <i class="icon-comments"></i>

                        Recent Reviews

                    </h2>


                    <a
                        href="reviews.php?id=<?php
                            echo $book_id;
                        ?>"
                        class="
                            view-all-reviews
                        "
                    >

                        View All Reviews

                    </a>


                </div>



                <?php

                if (
                    mysqli_num_rows($reviews) > 0
                ) {

                ?>


                    <div
                        class="
                            book-review-list
                        "
                    >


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


                            <article
                                class="
                                    book-review-item
                                "
                            >


                                <div
                                    class="
                                        book-review-top
                                    "
                                >


                                    <div
                                        class="
                                            book-review-user
                                        "
                                    >

                                        <i class="icon-user"></i>

                                        &nbsp;

                                        <?php

                                        echo htmlspecialchars(
                                            $review_name
                                        );

                                        ?>

                                    </div>


                                    <div
                                        class="
                                            book-review-date
                                        "
                                    >

                                        <?php

                                        echo htmlspecialchars(
                                            $r['created_at']
                                        );

                                        ?>

                                    </div>


                                </div>


                                <div
                                    class="
                                        book-review-stars
                                    "
                                >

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


                                <p
                                    class="
                                        book-review-text
                                    "
                                >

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


                    <div
                        class="
                            book-no-reviews
                        "
                    >

                        <i class="icon-comments"></i>

                        <p>

                            No reviews yet.
                            Be the first student to
                            review this book after
                            returning it.

                        </p>

                    </div>


                <?php

                }

                ?>


            </section>


        </div>


    </section>


</div>


</body>

</html>