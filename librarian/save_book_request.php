<?php

include('dbcon.php');
include('session.php');


if (isset($_POST['submit'])) {

    $member_id = mysqli_real_escape_string(
        $conn,
        $_POST['member_id']
    );

    $book_title = mysqli_real_escape_string(
        $conn,
        $_POST['book_title']
    );

    $author = mysqli_real_escape_string(
        $conn,
        $_POST['author']
    );

    $isbn = mysqli_real_escape_string(
        $conn,
        $_POST['isbn']
    );

    $publisher_name = mysqli_real_escape_string(
        $conn,
        $_POST['publisher_name']
    );

    $reason = mysqli_real_escape_string(
        $conn,
        $_POST['reason']
    );


    mysqli_query(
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
            status
        )
        VALUES
        (
            '$member_id',
            '$book_title',
            '$author',
            '$isbn',
            '$publisher_name',
            '$reason',
            NOW(),
            'Pending'
        )"
    ) or die(mysqli_error($conn));


    header(
        "Location: book_requests.php"
    );

    exit();

}

?>