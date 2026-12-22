<?php

include('dbcon.php');


/*
|--------------------------------------------------------------------------
| FINE SETTINGS
|--------------------------------------------------------------------------
*/

$fine_per_day = 5.00;


/*
|--------------------------------------------------------------------------
| GET ALL CURRENTLY BORROWED BOOKS
|--------------------------------------------------------------------------
|
| Your project uses:
| borrow_status = pending
|
*/

$query = mysqli_query(

    $conn,

    "SELECT

        borrow.borrow_id,
        borrow.member_id,
        borrow.date_borrow,
        borrow.due_date,

        borrowdetails.borrow_details_id,
        borrowdetails.book_id,
        borrowdetails.borrow_id,
        borrowdetails.borrow_status,
        borrowdetails.date_return

    FROM borrow

    INNER JOIN borrowdetails

        ON borrow.borrow_id =
           borrowdetails.borrow_id

    WHERE LOWER(TRIM(borrowdetails.borrow_status)) IN ('pending', 'borrowed', 'return_requested')"

);


/*
|--------------------------------------------------------------------------
| CHECK DATABASE QUERY
|--------------------------------------------------------------------------
*/

if (!$query) {

    die(

        "Database Error: " .
        mysqli_error($conn)

    );

}


/*
|--------------------------------------------------------------------------
| COUNTERS
|--------------------------------------------------------------------------
*/

$total_checked = 0;

$total_overdue = 0;

$total_created = 0;

$total_updated = 0;


/*
|--------------------------------------------------------------------------
| PROCESS EACH CURRENTLY BORROWED BOOK
|--------------------------------------------------------------------------
*/

while ($row = mysqli_fetch_assoc($query)) {


    $total_checked++;


    /*
    |--------------------------------------------------------------------------
    | GET DATA
    |--------------------------------------------------------------------------
    */

    $borrow_details_id =
        $row['borrow_details_id'];


    $member_id =
        $row['member_id'];


    $book_id =
        $row['book_id'];


    $due_date =
        trim($row['due_date']);


    /*
    |--------------------------------------------------------------------------
    | CURRENT DATE
    |--------------------------------------------------------------------------
    */

    $today = new DateTime(
        date("Y-m-d")
    );


    /*
    |--------------------------------------------------------------------------
    | CONVERT DUE DATE
    |--------------------------------------------------------------------------
    |
    | Database format:
    |
    | YYYY-MM-DD
    |
    | Example:
    |
    | 2026-08-20
    |--------------------------------------------------------------------------
    */

    $due = DateTime::createFromFormat(

        'Y-m-d',

        $due_date

    );


    /*
    |--------------------------------------------------------------------------
    | CHECK INVALID DATE
    |--------------------------------------------------------------------------
    */

    if (!$due) {

        continue;

    }


    /*
    |--------------------------------------------------------------------------
    | REMOVE TIME FROM DATE
    |--------------------------------------------------------------------------
    */

    $due->setTime(

        0,

        0,

        0

    );


    /*
    |--------------------------------------------------------------------------
    | CALCULATE OVERDUE DAYS
    |--------------------------------------------------------------------------
    */

    $overdue_days = 0;


    if ($today > $due) {


        $difference = $today->diff(
            $due
        );


        $overdue_days =
            $difference->days;


    }


    /*
    |--------------------------------------------------------------------------
    | CALCULATE TOTAL FINE
    |--------------------------------------------------------------------------
    */

    $total_fine =

        $overdue_days *

        $fine_per_day;


    /*
    |--------------------------------------------------------------------------
    | SKIP BOOK IF NOT OVERDUE
    |--------------------------------------------------------------------------
    */

    if ($overdue_days <= 0) {

        continue;

    }


    /*
    |--------------------------------------------------------------------------
    | COUNT OVERDUE BOOK
    |--------------------------------------------------------------------------
    */

    $total_overdue++;


    /*
    |--------------------------------------------------------------------------
    | CHECK IF FINE ALREADY EXISTS
    |--------------------------------------------------------------------------
    */

    $check_query = mysqli_query(

        $conn,

        "SELECT *

         FROM fines

         WHERE borrow_details_id =
         '$borrow_details_id'

         LIMIT 1"

    );


    /*
    |--------------------------------------------------------------------------
    | CHECK FINE QUERY ERROR
    |--------------------------------------------------------------------------
    */

    if (!$check_query) {

        die(

            "Fine Check Error: " .

            mysqli_error($conn)

        );

    }


    /*
    |--------------------------------------------------------------------------
    | IF FINE ALREADY EXISTS
    |--------------------------------------------------------------------------
    */

    if (

        mysqli_num_rows(
            $check_query
        ) > 0

    ) {


        $fine_row = mysqli_fetch_assoc(

            $check_query

        );


        /*
        |--------------------------------------------------------------------------
        | UPDATE ONLY IF FINE IS UNPAID
        |--------------------------------------------------------------------------
        */

        if (

            strtolower(
                $fine_row['payment_status']
            )

            == 'unpaid'

        ) {


            $update_query = mysqli_query(

                $conn,

                "UPDATE fines

                 SET

                    overdue_days =
                    '$overdue_days',

                    fine_per_day =
                    '$fine_per_day',

                    total_fine =
                    '$total_fine'

                 WHERE borrow_details_id =
                 '$borrow_details_id'

                 AND payment_status =
                 'Unpaid'"

            );


            if (!$update_query) {

                die(

                    "Fine Update Error: " .

                    mysqli_error($conn)

                );

            }


            $total_updated++;

        }


    }


    /*
    |--------------------------------------------------------------------------
    | CREATE NEW FINE
    |--------------------------------------------------------------------------
    */

    else {


        $insert_query = mysqli_query(

            $conn,

            "INSERT INTO fines

            (

                member_id,

                borrow_details_id,

                overdue_days,

                fine_per_day,

                total_fine,

                payment_status

            )

            VALUES

            (

                '$member_id',

                '$borrow_details_id',

                '$overdue_days',

                '$fine_per_day',

                '$total_fine',

                'Unpaid'

            )"

        );


        /*
        |--------------------------------------------------------------------------
        | CHECK INSERT ERROR
        |--------------------------------------------------------------------------
        */

        if (!$insert_query) {

            die(

                "Fine Insert Error: " .

                mysqli_error($conn)

            );

        }


        $total_created++;

    }


}


/*
|--------------------------------------------------------------------------
| DONE - SEND LIBRARIAN TO THE FINES PAGE WITH A SUMMARY
|--------------------------------------------------------------------------
*/

header(
    "Location: fines.php?recalculated=1"
    . "&checked=" . $total_checked
    . "&overdue=" . $total_overdue
    . "&created=" . $total_created
    . "&updated=" . $total_updated
);

exit();

?>
