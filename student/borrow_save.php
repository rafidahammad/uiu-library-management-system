<?php

include('session.php');
include('../librarian/dbcon.php');


/* =========================================================
   LOGGED-IN STUDENT
========================================================= */

$member_id = intval(
    $_SESSION['student_member_id'] ?? 0
);


if ($member_id <= 0) {

    header(
        "Location: books.php?error=not_logged_in"
    );

    exit();

}


/* =========================================================
   CHECK BOOK SELECTION
========================================================= */

if (
    !isset($_POST['selector']) ||
    !is_array($_POST['selector']) ||
    count($_POST['selector']) === 0
) {

    header(
        "Location: books.php?error=no_book"
    );

    exit();

}


$selected_books = $_POST['selector'];


/* =========================================================
   MAXIMUM 3 BOOKS
========================================================= */

if (
    count($selected_books) > 3
) {

    header(
        "Location: books.php?error=max_books"
    );

    exit();

}


/* =========================================================
   DUE DATE
========================================================= */

if (
    !isset($_POST['due_date']) ||
    trim($_POST['due_date']) === ''
) {

    header(
        "Location: books.php?error=no_due_date"
    );

    exit();

}


$due_date_input =
    trim(
        $_POST['due_date']
    );


/*
|--------------------------------------------------------------------------
| Validate expected date format: dd/mm/YYYY
|--------------------------------------------------------------------------
*/

$due_obj =
    DateTime::createFromFormat(
        'd/m/Y',
        $due_date_input
    );


$date_errors =
    DateTime::getLastErrors();


if (
    !$due_obj ||
    (
        is_array($date_errors) &&
        (
            $date_errors['warning_count'] > 0 ||
            $date_errors['error_count'] > 0
        )
    )
) {

    header(
        "Location: books.php?error=invalid_due_date"
    );

    exit();

}


$due_date =
    $due_obj->format(
        'Y-m-d'
    );


/* =========================================================
   START TRANSACTION
========================================================= */

mysqli_begin_transaction(
    $conn
);


try {


    /* =====================================================
       CREATE BORROW RECORD
    ====================================================== */

    $insert_borrow =
        mysqli_query(
            $conn,
            "INSERT INTO borrow
            (
                member_id,
                date_borrow,
                due_date
            )
            VALUES
            (
                '$member_id',
                NOW(),
                '$due_date'
            )"
        );


    if (!$insert_borrow) {

        throw new Exception(
            "Borrow Error: " .
            mysqli_error($conn)
        );

    }


    /* =====================================================
       GET CURRENT BORROW ID
    ====================================================== */

    $borrow_id =
        mysqli_insert_id(
            $conn
        );


    if ($borrow_id <= 0) {

        throw new Exception(
            "Unable to create borrow record."
        );

    }


    /* =====================================================
       INSERT BOOK DETAILS
    ====================================================== */

    $inserted_books = 0;


    foreach (
        $selected_books
        as $book_id
    ) {


        $book_id =
            intval(
                $book_id
            );


        if ($book_id <= 0) {

            continue;

        }


        /* =================================================
           CHECK BOOK
        ================================================== */

        $check_book =
            mysqli_query(
                $conn,
                "SELECT
                    book_id
                 FROM book
                 WHERE book_id = '$book_id'
                 AND status != 'Archive'
                 LIMIT 1"
            );


        if (!$check_book) {

            throw new Exception(
                "Book validation failed: " .
                mysqli_error($conn)
            );

        }


        if (
            mysqli_num_rows(
                $check_book
            ) !== 1
        ) {

            continue;

        }


        /* =================================================
           CHECK CURRENT AVAILABILITY
        ================================================== */

        $availability_query =
            mysqli_query(
                $conn,
                "SELECT
                    book.book_copies,
                    (
                        SELECT COUNT(*)
                        FROM borrowdetails
                        WHERE borrowdetails.book_id = book.book_id
                        AND borrowdetails.borrow_status IN
                        (
                            'pending',
                            'borrowed',
                            'return_requested'
                        )
                    ) AS active_borrows

                 FROM book

                 WHERE book.book_id = '$book_id'
                 AND book.status != 'Archive'

                 LIMIT 1"
            );


        if (!$availability_query) {

            throw new Exception(
                "Availability check failed: " .
                mysqli_error($conn)
            );

        }


        $availability =
            mysqli_fetch_assoc(
                $availability_query
            );


        if (!$availability) {

            continue;

        }


        $total_copies =
            intval(
                $availability[
                    'book_copies'
                ]
            );


        $active_borrows =
            intval(
                $availability[
                    'active_borrows'
                ]
            );


        $available_copies =
            $total_copies -
            $active_borrows;


        /*
        |--------------------------------------------------------------------------
        | Do not create a pending borrow when no copy is available
        |--------------------------------------------------------------------------
        */

        if (
            $available_copies <= 0
        ) {

            continue;

        }


        /* =================================================
           INSERT BORROW DETAILS
        ================================================== */

        $insert_details =
            mysqli_query(
                $conn,
                "INSERT INTO borrowdetails
                (
                    book_id,
                    borrow_id,
                    borrow_status
                )
                VALUES
                (
                    '$book_id',
                    '$borrow_id',
                    'pending'
                )"
            );


        if (!$insert_details) {

            throw new Exception(
                "Borrow details error: " .
                mysqli_error($conn)
            );

        }


        $inserted_books++;

    }


    /* =====================================================
       NO VALID BOOKS
    ====================================================== */

    if (
        $inserted_books === 0
    ) {

        throw new Exception(
            "No selected books are currently available."
        );

    }


    /* =====================================================
       COMMIT
    ====================================================== */

    mysqli_commit(
        $conn
    );


    /* =====================================================
       SUCCESS
    ====================================================== */

    header(
        "Location: my_books.php?success=borrowed"
    );

    exit();


}
catch (
    Exception $e
) {


    /* =====================================================
       ROLLBACK
    ====================================================== */

    mysqli_rollback(
        $conn
    );


    /*
    |--------------------------------------------------------------------------
    | Redirect user-facing validation errors
    |--------------------------------------------------------------------------
    */

    $message =
        strtolower(
            $e->getMessage()
        );


    if (
        strpos(
            $message,
            'no selected books'
        ) !== false
    ) {

        header(
            "Location: books.php?error=unavailable"
        );

        exit();

    }


    /*
    |--------------------------------------------------------------------------
    | Database / unexpected error
    |--------------------------------------------------------------------------
    */

    die(
        htmlspecialchars(
            $e->getMessage()
        )
    );

}

?>