<?php

include('session.php');

include('../librarian/dbcon.php');

include('feature_bootstrap.php');


/* =========================================================
   VALIDATE BOOK ID
========================================================= */

if (
    !isset($_GET['id']) ||
    empty($_GET['id'])
) {

    header("Location: books.php");

    exit();

}


$book_id =
    intval($_GET['id']);


/* =========================================================
   GET BOOK INFORMATION
========================================================= */

$book_query = mysqli_query(
    $conn,
    "SELECT *
     FROM book
     WHERE book_id = '$book_id'
     LIMIT 1"
);


if (!$book_query) {

    die(
        "Database Error: " .
        mysqli_error($conn)
    );

}


if (
    mysqli_num_rows($book_query) == 0
) {

    header("Location: books.php");

    exit();

}


$book =
    mysqli_fetch_assoc(
        $book_query
    );


/* =========================================================
   STUDENT MEMBER ID
========================================================= */

$member_id =
    intval(
        $_SESSION['student_member_id']
    );


$message = '';

$message_type = '';


/* =========================================================
   SUBMIT BOOK REQUEST
========================================================= */

if (
    isset($_POST['submit_request'])
) {


    /* =====================================================
       CHECK DUPLICATE REQUEST
    ====================================================== */

    $escaped_book_title =
        mysqli_real_escape_string(
            $conn,
            $book['book_title']
        );


    $check_query = mysqli_query(
        $conn,
        "SELECT *
         FROM book_requisition
         WHERE member_id = '$member_id'
         AND book_title = '$escaped_book_title'
         AND status = 'Pending'
         LIMIT 1"
    );


    if (
        mysqli_num_rows($check_query) > 0
    ) {

        $message =
            "You already have a pending request for this book.";

        $message_type =
            "error";

    }


    else {


        /* =================================================
           BOOK INFORMATION
        ================================================== */

        $book_title =
            mysqli_real_escape_string(
                $conn,
                $book['book_title']
            );


        $author =
            mysqli_real_escape_string(
                $conn,
                $book['author']
            );


        $isbn =
            mysqli_real_escape_string(
                $conn,
                $book['isbn']
            );


        $publisher_name =
            mysqli_real_escape_string(
                $conn,
                $book['publisher_name']
            );


        /* =================================================
           INSERT REQUEST
        ================================================== */

        $insert_query = mysqli_query(
            $conn,
            "INSERT INTO book_requisition
            (
                member_id,
                book_title,
                author,
                isbn,
                publisher_name,
                reason,
                request_date,
                status,
                librarian_note
            )
            VALUES
            (
                '$member_id',
                '$book_title',
                '$author',
                '$isbn',
                '$publisher_name',
                'Student Borrow Request',
                NOW(),
                'Pending',
                ''
            )"
        );


        if ($insert_query) {


            library_notify_librarians(
                $conn,
                'New Book Borrow Request',
                'A student has requested to borrow: ' .
                $book['book_title'] .
                '.',
                'book_requests.php'
            );


            $message =
                "Your book request has been submitted successfully.";

            $message_type =
                "success";


        }

        else {


            $message =
                "Request failed: " .
                mysqli_error($conn);

            $message_type =
                "error";

        }


    }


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
        Request Book | UIU Central Library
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
   UIU STUDENT - REQUEST BOOK
   MODERN NAVY + ORANGE
   LARGE / READABLE / 100% DESKTOP ZOOM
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


a {

    text-decoration: none;

}


/* =========================================================
   PAGE
========================================================= */

.request-page {

    width: 94%;

    max-width: 1050px;

    margin: 28px auto 55px;

}


/* =========================================================
   MAIN CARD
========================================================= */

.request-card {

    position: relative;

    overflow: hidden;

    width: 100%;

    background: #ffffff;

    border: 1px solid #e1e7ef;

    border-radius: 17px;

    box-shadow:
        0 12px 35px
        rgba(15,23,42,.075);

}


.request-card::before {

    content: "";

    position: absolute;

    top: 0;

    left: 0;

    bottom: 0;

    width: 7px;

    background: #f97316;

}


.request-card::after {

    content: "";

    position: absolute;

    width: 260px;

    height: 260px;

    right: -120px;

    top: -120px;

    border-radius: 50%;

    background: #fff7ed;

    pointer-events: none;

}


/* =========================================================
   CARD CONTENT
========================================================= */

.request-card-content {

    position: relative;

    z-index: 2;

    padding: 34px 38px 38px;

}


/* =========================================================
   PAGE HEADER
========================================================= */

.request-heading {

    margin: 0 0 8px;

    color: #182230;

    font-size: 31px;

    font-weight: 750;

    line-height: 1.3;

    letter-spacing: -.6px;

}


.request-heading i {

    margin-right: 9px;

    color: #f97316;

}


.request-description {

    margin: 0;

    color: #667085;

    font-size: 13px;

    line-height: 1.7;

}


.request-divider {

    height: 1px;

    margin: 22px 0;

    background: #e5e7eb;

    border: none;

}


/* =========================================================
   ALERT MESSAGE
========================================================= */

.request-alert {

    position: relative;

    margin-bottom: 20px;

    padding: 14px 17px;

    border-radius: 9px;

    font-size: 12px;

    line-height: 1.6;

}


.request-alert-success {

    color: #166534;

    background: #f0fdf4;

    border: 1px solid #bbf7d0;

}


.request-alert-error {

    color: #991b1b;

    background: #fef2f2;

    border: 1px solid #fecaca;

}


.request-alert strong {

    display: block;

    margin-bottom: 3px;

    font-size: 12px;

}


/* =========================================================
   BOOK INFORMATION
========================================================= */

.request-book-card {

    position: relative;

    overflow: hidden;

    margin-bottom: 24px;

    padding: 25px 27px;

    background:
        linear-gradient(
            135deg,
            #f8fafc 0%,
            #ffffff 100%
        );

    border: 1px solid #e2e8f0;

    border-left: 5px solid #f97316;

    border-radius: 12px;

}


.request-book-label {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    margin-bottom: 10px;

    padding: 5px 9px;

    color: #9a3412;

    background: #fff7ed;

    border: 1px solid #fed7aa;

    border-radius: 15px;

    font-size: 9px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: .5px;

}


.request-book-label i {

    color: #f97316;

}


.request-book-title {

    margin: 0 0 18px;

    color: #182230;

    font-size: 25px;

    font-weight: 750;

    line-height: 1.35;

}


.request-book-details {

    display: grid;

    grid-template-columns:
        repeat(2, minmax(0,1fr));

    gap: 12px;

}


.request-book-detail {

    min-width: 0;

    padding: 12px 13px;

    background: #ffffff;

    border: 1px solid #e5e7eb;

    border-radius: 8px;

}


.request-book-detail-label {

    margin-bottom: 5px;

    color: #7a8699;

    font-size: 9px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: .4px;

}


.request-book-detail-value {

    color: #344054;

    font-size: 13px;

    font-weight: 600;

    line-height: 1.5;

    overflow-wrap: anywhere;

}


/* =========================================================
   CONFIRMATION SECTION
========================================================= */

.request-confirmation {

    padding: 21px;

    background: #fffaf5;

    border: 1px solid #fed7aa;

    border-radius: 11px;

}


.request-confirmation-title {

    display: flex;

    align-items: center;

    gap: 8px;

    margin-bottom: 7px;

    color: #182230;

    font-size: 16px;

    font-weight: 700;

}


.request-confirmation-title i {

    color: #f97316;

}


.request-confirmation-text {

    margin: 0 0 18px;

    color: #667085;

    font-size: 12px;

    line-height: 1.7;

}


/* =========================================================
   BUTTON AREA
========================================================= */

.request-actions {

    display: flex;

    align-items: center;

    gap: 9px;

    flex-wrap: wrap;

}


/* =========================================================
   CONFIRM BUTTON
========================================================= */

.request-confirm-button {

    min-height: 44px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    padding: 0 18px;

    color: #ffffff !important;

    background: #f97316 !important;

    border: none !important;

    border-radius: 8px !important;

    font-size: 12px;

    font-weight: 700;

    line-height: 44px;

    text-decoration: none !important;

    text-shadow: none !important;

    box-shadow:
        0 5px 14px
        rgba(249,115,22,.18);

}


.request-confirm-button:hover {

    color: #ffffff !important;

    background: #ea580c !important;

    text-decoration: none !important;

}


/* =========================================================
   CANCEL BUTTON
========================================================= */

.request-cancel-button {

    min-height: 44px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    padding: 0 17px;

    color: #475569 !important;

    background: #ffffff !important;

    border: 1px solid #cbd5e1 !important;

    border-radius: 8px !important;

    font-size: 12px;

    font-weight: 600;

    line-height: 42px;

    text-decoration: none !important;

}


.request-cancel-button:hover {

    color: #182230 !important;

    background: #f8fafc !important;

    border-color: #94a3b8 !important;

}


/* =========================================================
   SUCCESS ACTIONS
========================================================= */

.request-success-panel {

    padding: 20px;

    background: #f0fdf4;

    border: 1px solid #bbf7d0;

    border-radius: 10px;

}


.request-success-title {

    margin: 0 0 7px;

    color: #166534;

    font-size: 17px;

    font-weight: 700;

}


.request-success-text {

    margin: 0 0 17px;

    color: #4b6354;

    font-size: 11px;

    line-height: 1.6;

}


.request-view-button {

    min-height: 42px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    padding: 0 15px;

    color: #ffffff !important;

    background: #2563eb !important;

    border-radius: 8px;

    font-size: 11px;

    font-weight: 700;

    line-height: 42px;

    text-decoration: none !important;

}


.request-view-button:hover {

    color: #ffffff !important;

    background: #1d4ed8 !important;

}


.request-browse-button {

    min-height: 42px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    margin-left: 6px;

    padding: 0 15px;

    color: #475569 !important;

    background: #ffffff !important;

    border: 1px solid #cbd5e1;

    border-radius: 8px;

    font-size: 11px;

    font-weight: 600;

    line-height: 40px;

    text-decoration: none !important;

}


.request-browse-button:hover {

    color: #182230 !important;

    background: #f8fafc !important;

}


/* =========================================================
   INFORMATION NOTE
========================================================= */

.request-note {

    margin-top: 21px;

    padding-top: 17px;

    border-top: 1px solid #e5e7eb;

    color: #98a2b3;

    font-size: 10px;

    line-height: 1.6;

}


.request-note i {

    margin-right: 5px;

    color: #f97316;

}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 800px) {

    .request-page {

        width: 94%;

    }


    .request-card-content {

        padding: 28px 25px 30px;

    }


    .request-heading {

        font-size: 27px;

    }


    .request-book-details {

        grid-template-columns: 1fr;

    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 767px) {

    body {

        padding-top: 60px !important;

    }


    .request-page {

        width: 92%;

        margin: 18px auto 40px;

    }


    .request-card {

        border-radius: 13px;

    }


    .request-card-content {

        padding: 23px 18px 25px;

    }


    .request-heading {

        font-size: 23px;

    }


    .request-description {

        font-size: 11px;

    }


    .request-book-card {

        padding: 20px 18px;

    }


    .request-book-title {

        font-size: 21px;

    }


    .request-book-detail-value {

        font-size: 12px;

    }


    .request-confirmation {

        padding: 17px;

    }


    .request-actions {

        flex-direction: column;

        align-items: stretch;

    }


    .request-confirm-button,
    .request-cancel-button {

        width: 100%;

    }


    .request-view-button,
    .request-browse-button {

        width: 100%;

        margin-left: 0;

        margin-top: 7px;

    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .request-page {

        width: 94%;

    }


    .request-heading {

        font-size: 21px;

    }


    .request-book-title {

        font-size: 19px;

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


    .request-page {

        width: 100% !important;

        max-width: none !important;

        margin: 0 !important;

    }


    .request-card {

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
     REQUEST PAGE
========================================================= -->

<div class="request-page">


    <section class="request-card">


        <div class="request-card-content">


            <!-- =================================================
                 PAGE HEADER
            ================================================== -->

            <h1 class="request-heading">

                <i class="icon-book"></i>

                Request to Borrow Book

            </h1>


            <p class="request-description">

                Review the book information below and confirm
                your borrowing request. The request will be sent
                to the librarian for approval.

            </p>


            <div class="request-divider"></div>


            <!-- =================================================
                 MESSAGE
            ================================================== -->

            <?php

            if (
                $message != ''
            ) {

            ?>


                <div
                    class="
                        request-alert
                        <?php

                        echo (
                            $message_type === 'success'
                        )

                            ? 'request-alert-success'

                            : 'request-alert-error';

                        ?>
                    "
                >

                    <?php

                    if (
                        $message_type === 'success'
                    ) {

                    ?>

                        <strong>
                            Request Submitted
                        </strong>

                    <?php

                    }

                    else {

                    ?>

                        <strong>
                            Request Could Not Be Submitted
                        </strong>

                    <?php

                    }

                    ?>


                    <?php

                    echo htmlspecialchars(
                        $message
                    );

                    ?>


                </div>


            <?php

            }

            ?>


            <!-- =================================================
                 BOOK INFORMATION
            ================================================== -->

            <div class="request-book-card">


                <div
                    class="
                        request-book-label
                    "
                >

                    <i class="icon-book"></i>

                    Selected Book

                </div>


                <h2
                    class="
                        request-book-title
                    "
                >

                    <?php

                    echo htmlspecialchars(
                        $book['book_title']
                    );

                    ?>

                </h2>


                <div
                    class="
                        request-book-details
                    "
                >


                    <!-- AUTHOR -->

                    <div
                        class="
                            request-book-detail
                        "
                    >

                        <div
                            class="
                                request-book-detail-label
                            "
                        >

                            Author

                        </div>


                        <div
                            class="
                                request-book-detail-value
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
                            request-book-detail
                        "
                    >

                        <div
                            class="
                                request-book-detail-label
                            "
                        >

                            ISBN

                        </div>


                        <div
                            class="
                                request-book-detail-value
                            "
                        >

                            <?php

                            echo htmlspecialchars(
                                $book['isbn']
                            );

                            ?>

                        </div>

                    </div>



                    <!-- PUBLISHER -->

                    <div
                        class="
                            request-book-detail
                        "
                    >

                        <div
                            class="
                                request-book-detail-label
                            "
                        >

                            Publisher

                        </div>


                        <div
                            class="
                                request-book-detail-value
                            "
                        >

                            <?php

                            echo htmlspecialchars(
                                $book['publisher_name']
                            );

                            ?>

                        </div>

                    </div>



                    <!-- BOOK ID -->

                    <div
                        class="
                            request-book-detail
                        "
                    >

                        <div
                            class="
                                request-book-detail-label
                            "
                        >

                            Book ID

                        </div>


                        <div
                            class="
                                request-book-detail-value
                            "
                        >

                            #

                            <?php

                            echo $book_id;

                            ?>

                        </div>

                    </div>


                </div>


            </div>


            <!-- =================================================
                 FORM / SUCCESS
            ================================================== -->

            <?php

            if (
                $message_type !== 'success'
            ) {

            ?>


                <div
                    class="
                        request-confirmation
                    "
                >


                    <div
                        class="
                            request-confirmation-title
                        "
                    >

                        <i class="icon-info-sign"></i>

                        Confirm Your Request

                    </div>


                    <p
                        class="
                            request-confirmation-text
                        "
                    >

                        By clicking
                        <strong>Confirm Book Request</strong>,
                        your request will be submitted to the
                        library librarian for review and approval.

                    </p>


                    <form
                        method="POST"
                    >


                        <div
                            class="
                                request-actions
                            "
                        >


                            <button
                                type="submit"
                                name="submit_request"
                                class="
                                    request-confirm-button
                                "
                            >

                                <i class="icon-check"></i>

                                Confirm Book Request

                            </button>


                            <a
                                href="books.php"
                                class="
                                    request-cancel-button
                                "
                            >

                                <i class="icon-arrow-left"></i>

                                Cancel

                            </a>


                        </div>


                    </form>


                </div>


                <div
                    class="
                        request-note
                    "
                >

                    <i class="icon-info-sign"></i>

                    Your request will remain pending until
                    the librarian reviews it.

                </div>


            <?php

            }

            else {

            ?>


                <div
                    class="
                        request-success-panel
                    "
                >


                    <h3
                        class="
                            request-success-title
                        "
                    >

                        <i class="icon-ok-sign"></i>

                        Request Sent Successfully

                    </h3>


                    <p
                        class="
                            request-success-text
                        "
                    >

                        Your borrowing request has been submitted.
                        You can track its status from your
                        <strong>My Requests</strong> page.

                    </p>


                    <a
                        href="my_requests.php"
                        class="
                            request-view-button
                        "
                    >

                        <i class="icon-list"></i>

                        View My Requests

                    </a>


                    <a
                        href="books.php"
                        class="
                            request-browse-button
                        "
                    >

                        <i class="icon-book"></i>

                        Browse More Books

                    </a>


                </div>


            <?php

            }


            ?>


        </div>


    </section>


</div>


<!-- =========================================================
     JAVASCRIPT
========================================================= -->

<script
    src="../js/jquery-1.7.2.min.js"
></script>


<script
    src="../js/bootstrap.js"
></script>


</body>


</html>